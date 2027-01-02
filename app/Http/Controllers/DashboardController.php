<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Image;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use App\Models\Voucher;
use App\Models\WhatsappOrder;
use App\Services\ProductReviewStore;
use App\Services\WhatsappOrderStore;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function __construct(
        public WhatsappOrderStore $orderStore,
        public ProductReviewStore $reviewStore,
    ) {}

    /**
     * Display the dashboard synced with database catalog, accounts, images, orders, reviews, and inquiries.
     */
    public function index(Request $request): View
    {
        $sessionUser = (array) $request->session()->get('yudindo.admin', []);
        $role = ($sessionUser['role'] ?? 'admin') === 'pegawai' ? 'pegawai' : 'admin';

        $catalogData = $this->buildSyncedCatalogData();

        $dbAccounts = (Schema::hasTable('users') && Schema::hasColumn('users', 'role'))
            ? User::query()
                ->orderBy('id')
                ->get(['id', 'name', 'email', 'role', 'phone', 'is_active', 'last_login_at'])
                ->map(fn (User $user): array => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'phone' => $user->phone,
                    'is_active' => $user->is_active,
                    'last_login_at' => $user->last_login_at?->toIso8601String(),
                ])
                ->all()
            : [];

        $dbImages = Schema::hasTable('images')
            ? Image::query()
                ->latest()
                ->limit(100)
                ->get()
                ->map(fn (Image $image): array => [
                    'id' => $image->id,
                    'title' => $image->title,
                    'alt_text' => $image->alt_text,
                    'collection' => $image->collection,
                    'disk' => $image->disk,
                    'path' => $image->path,
                    'url' => $image->url,
                    'mime_type' => $image->mime_type,
                    'size_bytes' => $image->size_bytes,
                ])
                ->all()
            : [];

        $dbInquiries = Schema::hasTable('inquiries')
            ? Inquiry::query()
                ->latest()
                ->limit(50)
                ->get()
                ->map(fn (Inquiry $inquiry): array => [
                    'id' => $inquiry->id,
                    'name' => $inquiry->name,
                    'company' => $inquiry->company,
                    'email' => $inquiry->email,
                    'phone' => $inquiry->phone,
                    'message' => $inquiry->message,
                    'status' => $inquiry->status,
                    'created_at' => $inquiry->created_at?->toIso8601String(),
                ])
                ->all()
            : [];

        $dbVouchers = Schema::hasTable('vouchers')
            ? Voucher::query()
                ->latest()
                ->get()
                ->map(fn (Voucher $voucher): array => $voucher->toSummaryArray())
                ->all()
            : [];

        $dbAuditLogs = ($role === 'admin' && Schema::hasTable('audit_logs'))
            ? AuditLog::query()
                ->latest('created_at')
                ->latest('id')
                ->limit(150)
                ->get()
                ->map(fn (AuditLog $log): array => $log->toDashboardArray())
                ->all()
            : [];

        $whatsappOrders = $this->orderStore->all();
        $serverReviews = $this->reviewStore->all();
        $dashboardAnalytics = $this->buildDashboardAnalytics($catalogData, $whatsappOrders);
        $realCustomers = $this->buildRealCustomers($whatsappOrders);
        $realEmployees = $this->buildRealEmployees($dbAccounts);
        $realActivities = $this->buildRealActivities($whatsappOrders, $serverReviews, $catalogData['products'], $dbInquiries);

        $storeSettings = [
            'storeName' => 'Yudindo Elektrik — Gerai Pedungan',
            'hours' => '16.00–23.00 WITA, Kamis Tutup',
            'address' => 'Jl. Pulau Belitung No.10X, Pedungan, Denpasar Selatan',
            'whatsapp' => (string) config('yudindo.brand.whatsapp_display', '082115668611'),
            'email' => (string) config('yudindo.brand.email', 'hello@yudindoelektrik.co.id'),
            'maxNego' => 20,
        ];

        if (Schema::hasTable('store_settings')) {
            $savedSettings = StoreSetting::query()
                ->where('group', 'store')
                ->pluck('value', 'key');

            $storeSettings['storeName'] = (string) ($savedSettings->get('store.name') ?: $storeSettings['storeName']);
            $storeSettings['hours'] = (string) ($savedSettings->get('store.hours') ?: $storeSettings['hours']);
            $storeSettings['address'] = (string) ($savedSettings->get('store.address') ?: $storeSettings['address']);
            $storeSettings['whatsapp'] = (string) ($savedSettings->get('store.whatsapp') ?: $storeSettings['whatsapp']);
            $storeSettings['email'] = (string) ($savedSettings->get('store.email') ?: $storeSettings['email']);
        }

        return view('admin.dashboard', [
            'whatsappOrders' => $whatsappOrders,
            'serverReviews' => $serverReviews,
            'catalogProducts' => $catalogData['products'],
            'catalogCategories' => $catalogData['categories'],
            'catalogBrands' => $catalogData['brands'],
            'storeSettings' => $storeSettings,
            'dbAccounts' => $dbAccounts,
            'realCustomers' => $realCustomers,
            'realEmployees' => $realEmployees,
            'realActivities' => $realActivities,
            'dbImages' => $dbImages,
            'dbInquiries' => $dbInquiries,
            'dbVouchers' => $dbVouchers,
            'dbAuditLogs' => $dbAuditLogs,
            'dashboardAnalytics' => $dashboardAnalytics,
            'mailStatus' => [
                'mailer' => (string) config('mail.default', 'log'),
                'host' => (string) config('mail.mailers.smtp.host', '127.0.0.1'),
                'port' => (int) config('mail.mailers.smtp.port', 587),
                'from_address' => (string) config('mail.from.address', 'hello@yudindoelektrik.co.id'),
                'is_live_smtp' => in_array((string) config('mail.default', 'log'), ['smtp', 'resend', 'postmark', 'ses', 'failover'], true)
                    && ! in_array((string) config('mail.mailers.smtp.host', ''), ['', '127.0.0.1', 'localhost'], true),
            ],
            'dashboardUser' => [
                'name' => (string) ($sessionUser['name'] ?? config('yudindo.admin.name')),
                'email' => (string) ($sessionUser['email'] ?? config('yudindo.admin.email')),
                'role' => $role,
                'is_admin' => $role === 'admin',
            ],
        ]);
    }

    /**
     * Return latest admin & staff activity audit logs as JSON.
     */
    public function auditLogs(Request $request): JsonResponse
    {
        if (! Schema::hasTable('audit_logs')) {
            return response()->json(['logs' => []]);
        }

        $logs = AuditLog::query()
            ->latest('created_at')
            ->latest('id')
            ->limit(150)
            ->get()
            ->map(fn (AuditLog $log): array => $log->toDashboardArray())
            ->all();

        return response()->json(['logs' => $logs]);
    }

    /**
     * Send a verification test email to confirm SMTP delivery configuration.
     */
    public function sendTestMail(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160'],
        ]);

        $mailer = (string) config('mail.default', 'log');
        $recipient = (string) $validated['email'];

        try {
            Mail::raw(
                "Halo,\n\nIni adalah email uji coba dari Dashboard Admin Yudindo Elektrik.\nMailer aktif: {$mailer}\nWaktu kirim: ".now('Asia/Makassar')->format('d M Y H:i:s')." WITA\n\nJika Anda menerima pesan ini, konfigurasi email (konfirmasi pesanan, update status, & reset password) sudah berjalan dengan baik.",
                static function ($message) use ($recipient): void {
                    $message->to($recipient)
                        ->subject('Uji Koneksi Email — Yudindo Elektrik');
                },
            );
        } catch (\Throwable $exception) {
            return response()->json([
                'ok' => false,
                'mailer' => $mailer,
                'message' => 'Gagal mengirim email uji: '.$exception->getMessage(),
            ], 422);
        }

        $modeNote = $mailer === 'log'
            ? 'Mailer masih mode "log" (tersimpan di storage/logs/laravel.log). Ubah MAIL_MAILER=smtp di .env untuk kirim ke inbox nyata.'
            : "Email uji berhasil dikirim ke {$recipient} via mailer \"{$mailer}\".";

        return response()->json([
            'ok' => true,
            'mailer' => $mailer,
            'message' => $modeNote,
        ]);
    }

    /**
     * Return fresh real-time analytics JSON for dashboard mutations (ACC, reject, delete).
     */
    public function analytics(): JsonResponse
    {
        $catalogData = $this->buildSyncedCatalogData();
        $whatsappOrders = $this->orderStore->all();

        return response()->json($this->buildDashboardAnalytics($catalogData, $whatsappOrders));
    }

    /**
     * Build real database-backed analytics for dashboard charts, KPIs, and category revenue.
     *
     * @param  array{
     *     products: array<int, array<string, mixed>>,
     *     categories: array<int, array{id: int, name: string, description: string}>,
     *     brands: array<int, array{id: int, name: string, warranty: string}>
     * }  $catalogData
     * @param  list<array<string, mixed>>  $fallbackOrders
     * @return array<string, mixed>
     */
    private function buildDashboardAnalytics(array $catalogData, array $fallbackOrders): array
    {
        $tz = 'Asia/Makassar';
        $now = now($tz);

        $orders = $this->loadNormalizedOrders($fallbackOrders, $tz);
        $validOrders = array_values(array_filter($orders, fn (array $order): bool => $order['is_valid']));

        $skuToCategory = [];
        $nameToCategory = [];
        foreach ($catalogData['products'] as $product) {
            $categoryName = (string) ($product['category'] ?? 'Lainnya');
            $sku = strtoupper(trim((string) ($product['sku'] ?? '')));
            $name = strtolower(trim((string) ($product['name'] ?? '')));
            if ($sku !== '') {
                $skuToCategory[$sku] = $categoryName;
            }
            if ($name !== '') {
                $nameToCategory[$name] = $categoryName;
            }
        }

        $catalogCategoryNames = array_values(array_unique(array_map(
            fn (array $cat): string => (string) ($cat['name'] ?? 'Lainnya'),
            $catalogData['categories'],
        )));

        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();
        $yesterdayStart = $now->copy()->subDay()->startOfDay();
        $yesterdayEnd = $now->copy()->subDay()->endOfDay();

        $weekStart = $now->copy()->subDays(6)->startOfDay();
        $weekEnd = $todayEnd->copy();
        $prevWeekStart = $now->copy()->subDays(13)->startOfDay();
        $prevWeekEnd = $now->copy()->subDays(7)->endOfDay();

        $monthStart = $now->copy()->subDays(29)->startOfDay();
        $monthEnd = $todayEnd->copy();
        $prevMonthStart = $now->copy()->subDays(59)->startOfDay();
        $prevMonthEnd = $now->copy()->subDays(30)->endOfDay();

        $todayBuckets = [];
        for ($hour = 0; $hour < 24; $hour += 2) {
            $key = sprintf('%02d:00', $hour);
            $todayBuckets[$key] = [
                'date' => $key,
                'fullLabel' => sprintf('%02d:00–%02d:59 WITA', $hour, $hour + 1),
                'units' => 0,
                'revenue' => 0,
                'orders' => 0,
            ];
        }

        $weekBuckets = [];
        for ($offset = 6; $offset >= 0; $offset--) {
            $day = $now->copy()->subDays($offset);
            $key = $day->format('Y-m-d');
            $weekBuckets[$key] = [
                'date' => $this->formatShortDateId($day),
                'fullLabel' => $this->formatShortDateId($day).' '.$day->format('Y'),
                'units' => 0,
                'revenue' => 0,
                'orders' => 0,
            ];
        }

        $monthBuckets = [];
        for ($offset = 29; $offset >= 0; $offset--) {
            $day = $now->copy()->subDays($offset);
            $key = $day->format('Y-m-d');
            $monthBuckets[$key] = [
                'date' => $this->formatShortDateId($day),
                'fullLabel' => $this->formatShortDateId($day).' '.$day->format('Y'),
                'units' => 0,
                'revenue' => 0,
                'orders' => 0,
            ];
        }

        $stats = [
            'today' => ['orders' => 0, 'units' => 0, 'revenue' => 0],
            'yesterday' => ['orders' => 0, 'units' => 0, 'revenue' => 0],
            'week' => ['orders' => 0, 'units' => 0, 'revenue' => 0],
            'prevWeek' => ['orders' => 0, 'units' => 0, 'revenue' => 0],
            'month' => ['orders' => 0, 'units' => 0, 'revenue' => 0],
            'prevMonth' => ['orders' => 0, 'units' => 0, 'revenue' => 0],
        ];

        $monthOrderCustomers = [];
        $prevMonthOrderCustomers = [];
        $allOrderCustomers = [];
        $dailyCustomerSets = [];
        foreach (array_keys($weekBuckets) as $dayKey) {
            $dailyCustomerSets[$dayKey] = [];
        }

        $periodOrders = [
            'Hari ini' => [],
            'Minggu ini' => [],
            'Bulan ini' => [],
            'all' => $validOrders,
        ];

        foreach ($validOrders as $order) {
            /** @var Carbon $created */
            $created = $order['created_at'];
            $units = (int) $order['total_qty'];
            $revenue = (int) $order['total_amount'];
            $customerKey = $order['customer_key'];
            $dayKey = $created->format('Y-m-d');

            if ($customerKey !== null) {
                $allOrderCustomers[$customerKey] = true;
            }

            if ($created->betweenIncluded($todayStart, $todayEnd)) {
                $stats['today']['orders']++;
                $stats['today']['units'] += $units;
                $stats['today']['revenue'] += $revenue;
                $periodOrders['Hari ini'][] = $order;

                $slotHour = intdiv((int) $created->format('G'), 2) * 2;
                $slotKey = sprintf('%02d:00', $slotHour);
                if (isset($todayBuckets[$slotKey])) {
                    $todayBuckets[$slotKey]['units'] += $units;
                    $todayBuckets[$slotKey]['revenue'] += $revenue;
                    $todayBuckets[$slotKey]['orders']++;
                }
            } elseif ($created->betweenIncluded($yesterdayStart, $yesterdayEnd)) {
                $stats['yesterday']['orders']++;
                $stats['yesterday']['units'] += $units;
                $stats['yesterday']['revenue'] += $revenue;
            }

            if ($created->betweenIncluded($weekStart, $weekEnd)) {
                $stats['week']['orders']++;
                $stats['week']['units'] += $units;
                $stats['week']['revenue'] += $revenue;
                $periodOrders['Minggu ini'][] = $order;

                if (isset($weekBuckets[$dayKey])) {
                    $weekBuckets[$dayKey]['units'] += $units;
                    $weekBuckets[$dayKey]['revenue'] += $revenue;
                    $weekBuckets[$dayKey]['orders']++;
                }
                if ($customerKey !== null && isset($dailyCustomerSets[$dayKey])) {
                    $dailyCustomerSets[$dayKey][$customerKey] = true;
                }
            } elseif ($created->betweenIncluded($prevWeekStart, $prevWeekEnd)) {
                $stats['prevWeek']['orders']++;
                $stats['prevWeek']['units'] += $units;
                $stats['prevWeek']['revenue'] += $revenue;
            }

            if ($created->betweenIncluded($monthStart, $monthEnd)) {
                $stats['month']['orders']++;
                $stats['month']['units'] += $units;
                $stats['month']['revenue'] += $revenue;
                $periodOrders['Bulan ini'][] = $order;

                if (isset($monthBuckets[$dayKey])) {
                    $monthBuckets[$dayKey]['units'] += $units;
                    $monthBuckets[$dayKey]['revenue'] += $revenue;
                    $monthBuckets[$dayKey]['orders']++;
                }
                if ($customerKey !== null) {
                    $monthOrderCustomers[$customerKey] = true;
                }
            } elseif ($created->betweenIncluded($prevMonthStart, $prevMonthEnd)) {
                $stats['prevMonth']['orders']++;
                $stats['prevMonth']['units'] += $units;
                $stats['prevMonth']['revenue'] += $revenue;

                if ($customerKey !== null) {
                    $prevMonthOrderCustomers[$customerKey] = true;
                }
            }
        }

        // Merge registered customer accounts into monthly and all-time customer metrics.
        $monthCustomers = $monthOrderCustomers;
        $prevMonthCustomers = $prevMonthOrderCustomers;
        $allCustomers = $allOrderCustomers;

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            $registeredCustomers = User::query()
                ->where('role', 'customer')
                ->get(['id', 'email', 'created_at']);

            foreach ($registeredCustomers as $customerUser) {
                $identityKey = ! empty($customerUser->email)
                    ? 'email:'.strtolower(trim((string) $customerUser->email))
                    : 'user:'.$customerUser->id;

                $allCustomers[$identityKey] = true;

                if ($customerUser->created_at !== null) {
                    $created = $customerUser->created_at->copy()->timezone($tz);
                    if ($created->betweenIncluded($monthStart, $monthEnd)) {
                        $monthCustomers[$identityKey] = true;
                    } elseif ($created->betweenIncluded($prevMonthStart, $prevMonthEnd)) {
                        $prevMonthCustomers[$identityKey] = true;
                    }

                    $dayKey = $created->format('Y-m-d');
                    if (isset($dailyCustomerSets[$dayKey])) {
                        $dailyCustomerSets[$dayKey][$identityKey] = true;
                    }
                }
            }
        }

        $monthlyCustomersCount = count($monthCustomers);
        $prevMonthlyCustomersCount = count($prevMonthCustomers);
        $customerDelta = $this->formatDeltaMeta(
            $monthlyCustomersCount,
            $prevMonthlyCustomersCount,
            'vs bulan lalu',
            'vs last month',
        );

        $todayChart = array_values($todayBuckets);
        $weekChart = array_values($weekBuckets);
        $monthChart = array_values($monthBuckets);

        $defaultTodaySlot = sprintf('%02d:00', intdiv((int) $now->format('G'), 2) * 2);
        $defaultTodayDate = $this->pickDefaultChartDate($todayChart, $defaultTodaySlot);
        $defaultWeekDate = $this->pickDefaultChartDate($weekChart, $this->formatShortDateId($now));
        $defaultMonthDate = $this->pickDefaultChartDate($monthChart, $this->formatShortDateId($now));

        $periods = [
            'Hari ini' => $this->buildPeriodPayload(
                $stats['today'],
                $stats['yesterday'],
                $todayChart,
                $defaultTodayDate,
                'vs kemarin',
                'vs yesterday',
            ),
            'Minggu ini' => $this->buildPeriodPayload(
                $stats['week'],
                $stats['prevWeek'],
                $weekChart,
                $defaultWeekDate,
                'vs minggu lalu',
                'vs last week',
            ),
            'Bulan ini' => $this->buildPeriodPayload(
                $stats['month'],
                $stats['prevMonth'],
                $monthChart,
                $defaultMonthDate,
                'vs bulan lalu',
                'vs last month',
            ),
        ];

        $categoryRevenue = [];
        foreach ($periodOrders as $periodKey => $subset) {
            $categoryRevenue[$periodKey] = $this->buildCategoryRevenueBreakdown(
                $subset,
                $catalogCategoryNames,
                $skuToCategory,
                $nameToCategory,
            );
        }

        return [
            'generatedAt' => $now->toIso8601String(),
            'periods' => $periods,
            'customers' => [
                'monthlyCount' => $monthlyCustomersCount,
                'totalCount' => count($allCustomers),
                'deltaId' => $customerDelta['id'],
                'deltaEn' => $customerDelta['en'],
                'deltaTone' => $customerDelta['tone'],
                'sparkline' => array_values(array_map(
                    fn (array $set): int => count($set),
                    $dailyCustomerSets,
                )),
            ],
            'categoryRevenue' => $categoryRevenue,
        ];
    }

    /**
     * Load orders from database (or fallback array) normalized into analytics records.
     *
     * @param  list<array<string, mixed>>  $fallbackOrders
     * @return list<array<string, mixed>>
     */
    private function loadNormalizedOrders(array $fallbackOrders, string $tz): array
    {
        $excludedStatuses = ['Dibatalkan', 'Ditolak'];
        $excludedPaymentStatuses = ['failed', 'expired', 'cancelled'];

        if (Schema::hasTable('whatsapp_orders') && Schema::hasTable('whatsapp_order_items')) {
            return WhatsappOrder::query()
                ->with(['items.product.category'])
                ->get()
                ->map(function (WhatsappOrder $order) use ($tz, $excludedStatuses, $excludedPaymentStatuses): array {
                    $status = (string) ($order->status ?? '');
                    $paymentStatus = strtolower((string) ($order->payment_status ?? ''));
                    $isValid = ! in_array($status, $excludedStatuses, true)
                        && ! in_array($paymentStatus, $excludedPaymentStatuses, true);

                    $email = strtolower(trim((string) ($order->customer_email ?? '')));
                    $name = strtolower(trim((string) ($order->customer_name ?? '')));
                    $customerKey = $email !== ''
                        ? 'email:'.$email
                        : ($order->user_id !== null
                            ? 'user:'.$order->user_id
                            : ($name !== '' ? 'name:'.$name : null));

                    $items = $order->items->map(fn ($item): array => [
                        'sku' => strtoupper(trim((string) ($item->sku ?? ''))),
                        'name' => (string) ($item->product_name ?? ''),
                        'category' => $item->product?->category?->name,
                        'price' => max(0, (int) ($item->price ?? 0)),
                        'qty' => max(1, (int) ($item->qty ?? 1)),
                    ])->values()->all();

                    return [
                        'id' => $order->order_code,
                        'created_at' => ($order->created_at ?? now())->copy()->timezone($tz),
                        'total_qty' => max(0, (int) ($order->total_qty ?? 0)),
                        'total_amount' => max(0, (int) ($order->total_amount ?? 0)),
                        'product_summary' => (string) ($order->product_summary ?? ''),
                        'status' => $status,
                        'payment_status' => $paymentStatus,
                        'is_valid' => $isValid,
                        'customer_key' => $customerKey,
                        'items' => $items,
                    ];
                })
                ->values()
                ->all();
        }

        $normalized = [];
        foreach ($fallbackOrders as $order) {
            $status = (string) ($order['status'] ?? '');
            $paymentStatus = strtolower((string) ($order['payment_status'] ?? ''));
            $isValid = ! in_array($status, $excludedStatuses, true)
                && ! in_array($paymentStatus, $excludedPaymentStatuses, true);

            $createdRaw = $order['created_at'] ?? null;
            try {
                $createdAt = $createdRaw ? Carbon::parse((string) $createdRaw)->timezone($tz) : now($tz);
            } catch (\Throwable) {
                $createdAt = now($tz);
            }

            $email = strtolower(trim((string) ($order['customer_email'] ?? '')));
            $name = strtolower(trim((string) ($order['customer'] ?? '')));
            $customerKey = $email !== '' ? 'email:'.$email : ($name !== '' ? 'name:'.$name : null);

            $items = [];
            foreach ((array) ($order['items'] ?? []) as $item) {
                $items[] = [
                    'sku' => strtoupper(trim((string) ($item['sku'] ?? ''))),
                    'name' => (string) ($item['name'] ?? ''),
                    'category' => null,
                    'price' => max(0, (int) ($item['price'] ?? 0)),
                    'qty' => max(1, (int) ($item['qty'] ?? 1)),
                ];
            }

            $normalized[] = [
                'id' => (string) ($order['id'] ?? ''),
                'created_at' => $createdAt,
                'total_qty' => max(0, (int) ($order['total_qty'] ?? 1)),
                'total_amount' => max(0, (int) ($order['total'] ?? 0)),
                'product_summary' => (string) ($order['product'] ?? ''),
                'status' => $status,
                'payment_status' => $paymentStatus,
                'is_valid' => $isValid,
                'customer_key' => $customerKey,
                'items' => $items,
            ];
        }

        return $normalized;
    }

    /**
     * Build a single period's metrics and chart payload.
     *
     * @param  array{orders: int, units: int, revenue: int}  $current
     * @param  array{orders: int, units: int, revenue: int}  $previous
     * @param  list<array{date: string, fullLabel: string, units: int, revenue: int, orders: int}>  $chart
     * @return array<string, mixed>
     */
    private function buildPeriodPayload(
        array $current,
        array $previous,
        array $chart,
        string $defaultDate,
        string $compareId,
        string $compareEn,
    ): array {
        $revenueDelta = $this->formatDeltaMeta($current['revenue'], $previous['revenue'], $compareId, $compareEn);
        $unitsDelta = $this->formatDeltaMeta($current['units'], $previous['units'], $compareId, $compareEn);
        $ordersDelta = $this->formatDeltaMeta($current['orders'], $previous['orders'], $compareId, $compareEn);

        return [
            'activeOrders' => $current['orders'],
            'activeOrdersDeltaId' => $ordersDelta['id'],
            'activeOrdersDeltaEn' => $ordersDelta['en'],
            'revenueRaw' => $current['revenue'],
            'revenue' => $this->formatCompactRupiah($current['revenue']),
            'revenueDeltaId' => $revenueDelta['id'],
            'revenueDeltaEn' => $revenueDelta['en'],
            'revenueDeltaTone' => $revenueDelta['tone'],
            'totalUnits' => $current['units'],
            'unitsDeltaId' => $unitsDelta['id'],
            'unitsDeltaEn' => $unitsDelta['en'],
            'unitsDeltaTone' => $unitsDelta['tone'],
            'defaultDate' => $defaultDate,
            'chart' => $chart,
        ];
    }

    /**
     * Compute real revenue & units per product category from valid orders.
     *
     * @param  list<array<string, mixed>>  $orders
     * @param  list<string>  $catalogCategories
     * @param  array<string, string>  $skuToCategory
     * @param  array<string, string>  $nameToCategory
     * @return list<array{category: string, revenue: int, units: int, share: int, percent: int}>
     */
    private function buildCategoryRevenueBreakdown(
        array $orders,
        array $catalogCategories,
        array $skuToCategory,
        array $nameToCategory,
    ): array {
        $totals = [];
        foreach ($catalogCategories as $catName) {
            $totals[$catName] = ['revenue' => 0, 'units' => 0];
        }

        foreach ($orders as $order) {
            $items = (array) ($order['items'] ?? []);

            if ($items === []) {
                $matched = $this->matchCategoryByName((string) ($order['product_summary'] ?? ''), $nameToCategory);
                if (! isset($totals[$matched])) {
                    $totals[$matched] = ['revenue' => 0, 'units' => 0];
                }
                $totals[$matched]['revenue'] += (int) ($order['total_amount'] ?? 0);
                $totals[$matched]['units'] += (int) ($order['total_qty'] ?? 0);

                continue;
            }

            foreach ($items as $item) {
                $category = $item['category'] ?? null;
                if (! is_string($category) || $category === '') {
                    $sku = (string) ($item['sku'] ?? '');
                    if ($sku !== '' && isset($skuToCategory[$sku])) {
                        $category = $skuToCategory[$sku];
                    } else {
                        $category = $this->matchCategoryByName((string) ($item['name'] ?? ''), $nameToCategory);
                    }
                }

                if (! isset($totals[$category])) {
                    $totals[$category] = ['revenue' => 0, 'units' => 0];
                }

                $qty = max(1, (int) ($item['qty'] ?? 1));
                $price = max(0, (int) ($item['price'] ?? 0));
                $totals[$category]['revenue'] += $price * $qty;
                $totals[$category]['units'] += $qty;
            }
        }

        $rows = [];
        foreach ($totals as $categoryName => $data) {
            $rows[] = [
                'category' => $categoryName,
                'revenue' => $data['revenue'],
                'units' => $data['units'],
            ];
        }

        usort($rows, function (array $a, array $b): int {
            if ($b['revenue'] !== $a['revenue']) {
                return $b['revenue'] <=> $a['revenue'];
            }
            if ($b['units'] !== $a['units']) {
                return $b['units'] <=> $a['units'];
            }

            return strcmp($a['category'], $b['category']);
        });

        $sumAll = array_sum(array_column($rows, 'revenue'));
        $maxRevenue = max(array_merge([0], array_column($rows, 'revenue')));

        return array_map(function (array $row) use ($sumAll, $maxRevenue): array {
            $share = $sumAll > 0 ? (int) round(($row['revenue'] / $sumAll) * 100) : 0;
            $percent = ($maxRevenue > 0 && $row['revenue'] > 0)
                ? max(6, (int) round(($row['revenue'] / $maxRevenue) * 100))
                : 0;

            return [
                'category' => $row['category'],
                'revenue' => $row['revenue'],
                'units' => $row['units'],
                'share' => $share,
                'percent' => $percent,
            ];
        }, $rows);
    }

    /**
     * Match a product name string to a catalog category name.
     *
     * @param  array<string, string>  $nameToCategory
     */
    private function matchCategoryByName(string $productName, array $nameToCategory): string
    {
        $normalized = strtolower(trim($productName));
        if ($normalized === '') {
            return 'Lainnya';
        }

        if (isset($nameToCategory[$normalized])) {
            return $nameToCategory[$normalized];
        }

        foreach ($nameToCategory as $catalogName => $category) {
            if (str_contains($normalized, $catalogName) || str_contains($catalogName, $normalized)) {
                return $category;
            }
        }

        return 'Lainnya';
    }

    /**
     * Pick the latest bar with units > 0, otherwise fall back to the provided default date.
     *
     * @param  list<array{date: string, fullLabel: string, units: int, revenue: int, orders: int}>  $bars
     */
    private function pickDefaultChartDate(array $bars, string $fallbackDate): string
    {
        for ($i = count($bars) - 1; $i >= 0; $i--) {
            if ($bars[$i]['units'] > 0) {
                return $bars[$i]['date'];
            }
        }

        foreach ($bars as $bar) {
            if ($bar['date'] === $fallbackDate) {
                return $fallbackDate;
            }
        }

        return $bars !== [] ? $bars[count($bars) - 1]['date'] : $fallbackDate;
    }

    /**
     * Format percentage comparison metadata against a previous period.
     *
     * @return array{id: string, en: string, tone: string}
     */
    private function formatDeltaMeta(int $current, int $previous, string $compareId, string $compareEn): array
    {
        if ($previous <= 0) {
            if ($current <= 0) {
                return [
                    'id' => '0% '.$compareId,
                    'en' => '0% '.$compareEn,
                    'tone' => 'neutral',
                ];
            }

            return [
                'id' => '+100% '.$compareId,
                'en' => '+100% '.$compareEn,
                'tone' => 'positive',
            ];
        }

        $pct = (int) round((($current - $previous) / $previous) * 100);
        $prefix = $pct > 0 ? '+' : '';
        $tone = $pct > 0 ? 'positive' : ($pct < 0 ? 'negative' : 'neutral');

        return [
            'id' => $prefix.$pct.'% '.$compareId,
            'en' => $prefix.$pct.'% '.$compareEn,
            'tone' => $tone,
        ];
    }

    /**
     * Format Rupiah amount compactly for KPI cards.
     */
    private function formatCompactRupiah(int $amount): string
    {
        if ($amount >= 1_000_000_000) {
            $value = rtrim(rtrim(number_format($amount / 1_000_000_000, 2, ',', '.'), '0'), ',');

            return 'Rp '.$value.' M';
        }

        if ($amount >= 1_000_000) {
            $value = rtrim(rtrim(number_format($amount / 1_000_000, 2, ',', '.'), '0'), ',');

            return 'Rp '.$value.' Jt';
        }

        return 'Rp '.number_format(max(0, $amount), 0, ',', '.');
    }

    /**
     * Format date as Indonesian short label (e.g. "27 Des").
     */
    private function formatShortDateId(Carbon $date): string
    {
        $months = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        return $date->format('d').' '.($months[(int) $date->month] ?? $date->format('M'));
    }

    /**
     * Build dashboard products, categories, and brands from database (with static fallback).
     *
     * @return array{
     *     products: array<int, array<string, mixed>>,
     *     categories: array<int, array{id: int, name: string, description: string}>,
     *     brands: array<int, array{id: int, name: string, warranty: string}>
     * }
     */
    private function buildSyncedCatalogData(): array
    {
        if (Schema::hasTable('products') && Product::query()->exists()) {
            $products = Product::query()
                ->with(['category', 'brand', 'primaryImage'])
                ->orderBy('placement')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (Product $product): array => [
                    'id' => $product->id,
                    'sku' => $product->sku,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'category' => $product->category?->name ?? 'Produk',
                    'brand' => $product->brand?->name ?? 'Generic',
                    'placement' => $product->placement,
                    'price' => $product->price,
                    'original_price' => $product->original_price,
                    'stock' => $product->stock,
                    'stock_status' => $product->stock_status,
                    'negotiable' => $product->negotiable,
                    'is_active' => $product->is_active,
                    'highlight' => $product->highlight ?? '',
                    'description' => $product->description ?? '',
                    'image_url' => $product->primaryImage?->url,
                ])
                ->all();

            $categories = Category::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description ?? 'Koleksi perangkat elektronik pilihan Yudindo Elektrik.',
                ])
                ->all();

            $brands = Brand::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (Brand $brand): array => [
                    'id' => $brand->id,
                    'name' => $brand->name,
                    'warranty' => $brand->warranty_info ?? 'Garansi Resmi & Layanan Yudindo',
                ])
                ->all();

            return [
                'products' => $products,
                'categories' => $categories,
                'brands' => $brands,
            ];
        }

        $stockPattern = [14, 9, 4, 12, 16, 3, 11, 18, 22, 5, 6, 8, 15, 7, 10, 4, 19, 25, 13, 8, 24, 17, 11, 9];
        $categoryMap = [
            'peralatan-dapur' => ['name' => 'Peralatan Dapur', 'description' => 'Rice cooker, blender, panci listrik, dan teko elektrik harian.'],
            'lampu-pencahayaan' => ['name' => 'Lampu & Pencahayaan', 'description' => 'Bohlam LED MEGAMAN, downlight plafon, dan lampu jalan tenaga surya Philips.'],
            'home-audio' => ['name' => 'Home Audio', 'description' => 'Speaker Bluetooth JBL, subwoofer 2.1 Kisonli, mic wireless Kimiso, dan kabel audio Lumment.'],
            'tv-digital' => ['name' => 'TV Digital & Antena', 'description' => 'Set Top Box Matrix DVB-T2 Full HD dan antena digital Finito.'],
            'aksesoris-listrik' => ['name' => 'Kelistrikan & Perkakas', 'description' => 'Bor cordless Blackfoot, kabel NYM SNI, soft start Vextra, tespen ANENG, dan stop kontak.'],
            'pendingin' => ['name' => 'Kipas & Pendingin', 'description' => 'Kipas angin Krisbow dan kipas rumah tangga hemat daya.'],
            'energy' => ['name' => 'Energy & Baterai', 'description' => 'Baterai harian Teknox dan perlengkapan daya elektronik.'],
            'pencahayaan' => ['name' => 'Lampu & Pencahayaan', 'description' => 'Bohlam LED, downlight plafon, dan lampu tenaga surya.'],
        ];

        $products = [];
        $id = 1;

        foreach (ShopController::staticCatalogItems() as $item) {
            $catSlug = (string) ($item['category'] ?? 'aksesoris-listrik');
            $catName = $categoryMap[$catSlug]['name'] ?? ucwords(str_replace('-', ' ', $catSlug));

            $products[] = [
                'id' => $id,
                'sku' => (string) ($item['sku'] ?? ('YUD-'.$id)),
                'name' => (string) ($item['name'] ?? ''),
                'category' => $catName,
                'brand' => (string) ($item['brand'] ?? 'Generic'),
                'price' => (int) ($item['price'] ?? 0),
                'stock' => $stockPattern[($id - 1) % count($stockPattern)],
                'negotiable' => (bool) ($item['negotiable'] ?? false),
            ];
            $id++;
        }

        foreach (config('yudindo.products', []) as $item) {
            $catSlug = (string) ($item['category'] ?? 'pendingin');
            $catName = $categoryMap[$catSlug]['name'] ?? (string) ($item['category_label'] ?? 'Produk Unggulan');

            $products[] = [
                'id' => $id,
                'sku' => (string) ($item['sku'] ?? ('HOME-'.$id)),
                'name' => (string) ($item['name'] ?? ''),
                'category' => $catName,
                'brand' => (string) ($item['brand'] ?? 'Generic'),
                'price' => (int) ($item['price'] ?? 0),
                'stock' => $stockPattern[($id - 1) % count($stockPattern)],
                'negotiable' => false,
            ];
            $id++;
        }

        $categories = [];
        $seenCategories = [];
        $catId = 1;

        foreach ($products as $product) {
            $name = $product['category'];
            if (isset($seenCategories[$name])) {
                continue;
            }
            $seenCategories[$name] = true;
            $desc = collect($categoryMap)->firstWhere('name', $name)['description']
                ?? 'Koleksi perangkat elektronik pilihan Yudindo Elektrik.';

            $categories[] = [
                'id' => $catId++,
                'name' => $name,
                'description' => $desc,
            ];
        }

        $warrantyMap = [
            'Miyako' => 'Garansi Resmi Miyako 1 Tahun',
            'Philips' => 'Garansi Resmi Philips 1 Tahun',
            'MEGAMAN' => 'Garansi Resmi MEGAMAN 1 Tahun',
            'Blackfoot' => 'Garansi Resmi Blackfoot 6 Bulan',
            'Matrix' => 'Garansi Resmi Matrix 1 Tahun',
            'Krisbow' => 'Garansi Resmi Krisbow 1 Tahun',
            'Master Cable' => 'Jaminan Produk Asli SNI & LMK',
            'JBL' => 'Garansi Toko Yudindo 30 Hari',
            'Kisonli' => 'Garansi Toko Yudindo 30 Hari',
            'Kimiso' => 'Garansi Toko Yudindo 30 Hari Tukar Baru',
            'Lumment' => 'Jaminan Kualitas Produk Baru',
            'Finito' => 'Garansi Toko Yudindo 30 Hari',
            'Vextra' => 'Garansi Toko Yudindo 3 Bulan',
            'ANENG' => 'Garansi Fungsi Cek di Gerai',
            'Teknox' => 'Garansi Resmi Pabrikan',
            'Generic' => 'Garansi Toko Yudindo 30 Hari',
        ];

        $brands = [];
        $seenBrands = [];
        $brandId = 1;

        foreach ($products as $product) {
            $brandName = $product['brand'];
            if (isset($seenBrands[$brandName])) {
                continue;
            }
            $seenBrands[$brandName] = true;

            $brands[] = [
                'id' => $brandId++,
                'name' => $brandName,
                'warranty' => $warrantyMap[$brandName] ?? 'Garansi Resmi & Layanan Yudindo',
            ];
        }

        return [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
        ];
    }

    /**
     * Aggregate real buyers strictly from recorded orders (no dummy customers).
     *
     * @param  list<array<string, mixed>>  $orders
     * @return list<array<string, mixed>>
     */
    private function buildRealCustomers(array $orders): array
    {
        $grouped = [];

        foreach ($orders as $order) {
            $name = trim((string) ($order['customer'] ?? ''));
            $email = strtolower(trim((string) ($order['customer_email'] ?? '')));
            $phone = trim((string) ($order['customer_phone'] ?? ''));
            $normalizedPhone = preg_replace('/\D+/', '', $phone) ?? '';

            if ($name === '' && $email === '' && $normalizedPhone === '') {
                continue;
            }

            $key = $email !== ''
                ? 'email:'.$email
                : ($normalizedPhone !== '' ? 'phone:'.$normalizedPhone : 'name:'.strtolower($name));

            $status = (string) ($order['status'] ?? '');
            $paymentStatus = strtolower((string) ($order['payment_status'] ?? ''));
            $isRejected = in_array($status, ['Ditolak', 'Dibatalkan'], true)
                || in_array($paymentStatus, ['cancelled', 'expired', 'failed', 'refunded'], true);

            $address = trim((string) ($order['shipping_address'] ?? ''));
            $area = $address !== '' ? $address : 'Gerai Pedungan, Denpasar Selatan';
            $productSummary = trim((string) ($order['product'] ?? '-'));
            $total = max(0, (int) ($order['total'] ?? 0));

            if (! isset($grouped[$key])) {
                $grouped[$key] = [
                    'id' => count($grouped) + 1,
                    'name' => $name !== '' ? $name : ($email !== '' ? $email : 'Pelanggan Yudindo'),
                    'email' => $email,
                    'phone' => $phone !== '' ? $phone : '-',
                    'area' => $area,
                    'ordersCount' => 0,
                    'totalSpent' => 0,
                    'lastProduct' => $productSummary !== '' ? $productSummary : '-',
                    'lastOrderDate' => (string) ($order['date'] ?? '-'),
                ];
            }

            $grouped[$key]['ordersCount'] += 1;
            if (! $isRejected) {
                $grouped[$key]['totalSpent'] += $total;
            }
            if ($grouped[$key]['phone'] === '-' && $phone !== '') {
                $grouped[$key]['phone'] = $phone;
            }
            if ($grouped[$key]['email'] === '' && $email !== '') {
                $grouped[$key]['email'] = $email;
            }
            if ($grouped[$key]['area'] === 'Gerai Pedungan, Denpasar Selatan' && $address !== '') {
                $grouped[$key]['area'] = $address;
            }
        }

        $customers = array_values($grouped);
        usort($customers, static fn (array $a, array $b): int => $b['totalSpent'] <=> $a['totalSpent'] ?: $b['ordersCount'] <=> $a['ordersCount']);

        return $customers;
    }

    /**
     * Build real staff & admin roster strictly from database user accounts.
     *
     * @param  list<array<string, mixed>>  $dbAccounts
     * @return list<array<string, mixed>>
     */
    private function buildRealEmployees(array $dbAccounts): array
    {
        $employees = [];

        foreach ($dbAccounts as $account) {
            $accountRole = (string) ($account['role'] ?? User::ROLE_CUSTOMER);
            if (! in_array($accountRole, [User::ROLE_ADMIN, User::ROLE_STAFF], true)) {
                continue;
            }

            $lastLogin = ! empty($account['last_login_at'])
                ? Carbon::parse((string) $account['last_login_at'])->timezone('Asia/Makassar')->format('d M Y, H:i').' WITA'
                : 'Belum pernah login';

            $employees[] = [
                'id' => (int) $account['id'],
                'name' => (string) ($account['name'] ?? 'Pegawai Yudindo'),
                'email' => (string) ($account['email'] ?? ''),
                'account_role' => $accountRole,
                'role' => $accountRole === User::ROLE_ADMIN ? 'Administrator' : 'Pegawai Operasional',
                'phone' => trim((string) ($account['phone'] ?? '')) !== '' ? (string) $account['phone'] : '-',
                'shift' => $lastLogin,
                'active' => (bool) ($account['is_active'] ?? true),
                'is_server_account' => true,
            ];
        }

        return $employees;
    }

    /**
     * Build live dashboard activities strictly from real orders, reviews, low-stock items, and inquiries.
     *
     * @param  list<array<string, mixed>>  $orders
     * @param  list<array<string, mixed>>  $reviews
     * @param  list<array<string, mixed>>  $products
     * @param  list<array<string, mixed>>  $inquiries
     * @return list<array<string, mixed>>
     */
    private function buildRealActivities(array $orders, array $reviews, array $products, array $inquiries): array
    {
        $tz = 'Asia/Makassar';
        $today = now($tz)->startOfDay();
        $yesterday = $today->copy()->subDay();
        $activities = [];
        $nextId = 1;

        $resolvePeriod = static function (?string $iso) use ($tz, $today, $yesterday): string {
            if (! is_string($iso) || trim($iso) === '') {
                return 'Minggu Ini';
            }
            try {
                $dt = Carbon::parse($iso)->timezone($tz);
                if ($dt->greaterThanOrEqualTo($today)) {
                    return 'Hari Ini';
                }
                if ($dt->greaterThanOrEqualTo($yesterday)) {
                    return 'Kemarin';
                }
            } catch (\Throwable) {
                return 'Minggu Ini';
            }

            return 'Minggu Ini';
        };

        foreach (array_slice($orders, 0, 12) as $order) {
            $status = (string) ($order['status'] ?? 'Menunggu ACC');
            $tone = in_array($status, ['Ditolak', 'Dibatalkan'], true)
                ? 'rose'
                : (in_array($status, ['Lunas (Midtrans)', 'Diterima', 'Terkirim'], true) ? 'teal' : 'dark');
            $badge = ($order['payment_method'] ?? '') === 'midtrans' ? 'MT' : 'WA';

            $activities[] = [
                'id' => $nextId++,
                'period' => $resolvePeriod($order['created_at'] ?? null),
                'badge' => $badge,
                'tone' => $tone,
                'title' => sprintf('Pesanan %s (%s)', (string) ($order['id'] ?? ''), $status),
                'time' => trim((string) (($order['time'] ?? '') !== '' ? $order['time'] : ($order['date'] ?? ''))),
                'detail' => sprintf('%s oleh %s — Rp %s', (string) ($order['product'] ?? 'Produk'), (string) ($order['customer'] ?? 'Pelanggan'), number_format((int) ($order['total'] ?? 0), 0, ',', '.')),
            ];
        }

        foreach (array_slice($reviews, 0, 6) as $review) {
            $activities[] = [
                'id' => $nextId++,
                'period' => $resolvePeriod($review['created_at'] ?? null),
                'badge' => 'UL',
                'tone' => 'dark',
                'title' => sprintf('Ulasan ★%d — %s', (int) ($review['rating'] ?? 5), (string) ($review['customer'] ?? 'Pelanggan')),
                'time' => (string) ($review['date'] ?? 'Terbaru'),
                'detail' => sprintf('%s: "%s"', (string) ($review['product'] ?? 'Produk'), (string) ($review['comment'] ?? '')),
            ];
        }

        foreach ($products as $product) {
            $stock = (int) ($product['stock'] ?? 0);
            if ($stock <= 5) {
                $activities[] = [
                    'id' => $nextId++,
                    'period' => 'Hari Ini',
                    'badge' => 'ST',
                    'tone' => 'rose',
                    'title' => $stock === 0 ? 'Stok Habis' : 'Stok Menipis',
                    'time' => 'Real-time',
                    'detail' => sprintf('%s (%s) tersisa %d unit.', (string) ($product['name'] ?? 'Produk'), (string) ($product['sku'] ?? '-'), $stock),
                ];
            }
        }

        foreach (array_slice($inquiries, 0, 5) as $inquiry) {
            $activities[] = [
                'id' => $nextId++,
                'period' => $resolvePeriod($inquiry['created_at'] ?? null),
                'badge' => 'IN',
                'tone' => 'teal',
                'title' => 'Pesan / Inquiry Masuk',
                'time' => ! empty($inquiry['created_at']) ? Carbon::parse((string) $inquiry['created_at'])->timezone($tz)->format('H:i').' WITA' : '-',
                'detail' => sprintf('%s: %s', (string) ($inquiry['name'] ?? 'Tamu'), (string) ($inquiry['message'] ?? '')),
            ];
        }

        return $activities;
    }

    /**
     * Stream a UTF-8 CSV report of recorded orders for admin bookkeeping.
     */
    public function exportOrders(Request $request): StreamedResponse
    {
        $statusFilter = trim((string) $request->query('status', 'all'));
        $orders = $this->orderStore->all();

        if ($statusFilter !== '' && strtolower($statusFilter) !== 'all') {
            $orders = array_values(array_filter(
                $orders,
                static fn (array $order): bool => (string) ($order['status'] ?? '') === $statusFilter,
            ));
        }

        $filename = 'yudindo-laporan-pesanan-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($orders): void {
            $handle = fopen('php://output', 'wb');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Pesanan',
                'Order ID Midtrans',
                'Tanggal',
                'Waktu',
                'Pelanggan',
                'Email',
                'Telepon',
                'Produk',
                'Qty',
                'Metode Pembayaran',
                'Status Pembayaran',
                'Status Pesanan',
                'Kode Voucher',
                'Diskon (Rp)',
                'Ongkir (Rp)',
                'Total (Rp)',
                'Kurir',
                'Nomor Resi',
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $this->sanitizeCsvCell((string) ($order['id'] ?? '')),
                    $this->sanitizeCsvCell((string) ($order['midtrans_order_id'] ?? '')),
                    $this->sanitizeCsvCell((string) ($order['date'] ?? '')),
                    $this->sanitizeCsvCell((string) ($order['time'] ?? '')),
                    $this->sanitizeCsvCell((string) ($order['customer'] ?? '')),
                    $this->sanitizeCsvCell((string) ($order['customer_email'] ?? '')),
                    $this->sanitizeCsvCell((string) ($order['customer_phone'] ?? '')),
                    $this->sanitizeCsvCell((string) ($order['product'] ?? '')),
                    (int) ($order['qty'] ?? 1),
                    $this->sanitizeCsvCell((string) ($order['payment_method'] ?? 'whatsapp')),
                    $this->sanitizeCsvCell((string) ($order['payment_status'] ?? '')),
                    $this->sanitizeCsvCell((string) ($order['status'] ?? '')),
                    $this->sanitizeCsvCell((string) ($order['voucher_code'] ?? '')),
                    (int) ($order['discount_amount'] ?? 0),
                    (int) ($order['shipping_cost'] ?? 0),
                    (int) ($order['total'] ?? 0),
                    $this->sanitizeCsvCell((string) ($order['shipping_courier'] ?? '')),
                    $this->sanitizeCsvCell((string) ($order['tracking_number'] ?? '')),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    /**
     * Prevent CSV formula injection when opening exported files in Excel or Sheets.
     */
    private function sanitizeCsvCell(string $value): string
    {
        $trimmed = ltrim($value);
        if ($trimmed !== '' && in_array($trimmed[0], ['=', '+', '-', '@'], true)) {
            return "'".$value;
        }

        return $value;
    }
}
