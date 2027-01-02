<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\MidtransService;
use App\Services\WhatsappOrderStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class CustomerOrderController extends Controller
{
    public function __construct(
        public WhatsappOrderStore $orderStore,
        public MidtransService $midtrans,
    ) {}

    /**
     * Display the authenticated customer's order history grouped by payment/fulfillment status.
     */
    public function index(Request $request): View
    {
        $customer = $this->resolveCustomer($request);
        $orders = self::enrichOrderItemsWithImages(
            $this->orderStore->forCustomer($customer['id'], $customer['email']),
        );

        return view('pages.customer-orders', [
            'customer' => $customer,
            'orders' => $orders,
            'midtransClientKey' => $this->midtrans->clientKey(),
            'midtransSnapUrl' => $this->midtrans->snapScriptUrl(),
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
        ]);
    }

    /**
     * Display the dedicated customer account customization page.
     */
    public function editProfile(Request $request): View
    {
        $customer = $this->resolveCustomer($request);
        $emailVerified = true;

        if (isset($customer['id']) && is_numeric($customer['id']) && Schema::hasTable('users')) {
            $user = User::query()->find((int) $customer['id']);
            if ($user !== null) {
                $emailVerified = $user->hasVerifiedEmail();
            }
        }

        return view('pages.customer-account', [
            'customer' => $customer,
            'emailVerified' => $emailVerified,
        ]);
    }

    /**
     * Allow the authenticated customer to customize their profile (name, email, phone, and optional password).
     */
    public function updateProfile(Request $request): JsonResponse|RedirectResponse
    {
        $customer = $this->resolveCustomer($request);
        $userId = $customer['id'];

        $emailRules = ['required', 'email', 'max:150'];
        $canUseUsersTable = false;

        try {
            $canUseUsersTable = Schema::hasTable('users');
        } catch (Throwable) {
            $canUseUsersTable = false;
        }

        if ($canUseUsersTable) {
            $uniqueRule = Rule::unique('users', 'email');
            if ($userId !== null) {
                $uniqueRule = $uniqueRule->ignore($userId);
            }
            $emailRules[] = $uniqueRule;
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => $emailRules,
            'phone' => ['nullable', 'string', 'max:32'],
            'address' => ['nullable', 'string', 'max:300'],
            'province' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:16'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'current_password' => ['required_with:password', 'nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:6', 'max:100', 'confirmed'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_banner' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email tersebut sudah digunakan akun lain.',
            'current_password.required_with' => 'Masukkan kata sandi saat ini terlebih dahulu untuk mengubah kata sandi. Jika lupa, klik "Lupa password saat ini?".',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'avatar.image' => 'File foto profil harus berupa gambar.',
            'avatar.mimes' => 'Format foto profil harus JPG, PNG, atau WebP.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
            'banner.image' => 'File banner profil harus berupa gambar.',
            'banner.mimes' => 'Format banner harus JPG, PNG, atau WebP.',
            'banner.max' => 'Ukuran banner maksimal 4 MB.',
        ]);

        $newName = trim((string) $validated['name']);
        $newEmail = strtolower(trim((string) $validated['email']));
        $newPhone = trim((string) ($validated['phone'] ?? ''));

        $existingAddress = is_array($customer['shipping_address'] ?? null) ? $customer['shipping_address'] : [];
        $shippingAddress = [
            'address' => $request->has('address') ? trim((string) ($validated['address'] ?? '')) : (string) ($existingAddress['address'] ?? ''),
            'province' => $request->has('province') ? trim((string) ($validated['province'] ?? '')) : (string) ($existingAddress['province'] ?? 'Bali'),
            'city' => $request->has('city') ? trim((string) ($validated['city'] ?? '')) : (string) ($existingAddress['city'] ?? 'Kota Denpasar'),
            'postal_code' => $request->has('postal_code') ? trim((string) ($validated['postal_code'] ?? '')) : (string) ($existingAddress['postal_code'] ?? ''),
            'lat' => $request->has('lat')
                ? ($validated['lat'] !== null && $validated['lat'] !== '' ? (float) $validated['lat'] : null)
                : (isset($existingAddress['lat']) && is_numeric($existingAddress['lat']) ? (float) $existingAddress['lat'] : null),
            'lng' => $request->has('lng')
                ? ($validated['lng'] !== null && $validated['lng'] !== '' ? (float) $validated['lng'] : null)
                : (isset($existingAddress['lng']) && is_numeric($existingAddress['lng']) ? (float) $existingAddress['lng'] : null),
        ];

        $sessionCustomer = (array) $request->session()->get('yudindo.customer', []);
        $currentAvatarUrl = $customer['avatar'];
        $newAvatarPath = null;
        $avatarChanged = false;
        $currentBannerUrl = $customer['banner'] ?? $currentAvatarUrl;
        $newBannerPath = null;
        $bannerChanged = false;

        if ($request->hasFile('avatar')) {
            $storedPath = Storage::disk('public')->putFile('uploads/avatars', $request->file('avatar'));
            $newAvatarPath = 'storage/'.$storedPath;
            $currentAvatarUrl = asset($newAvatarPath);
            $avatarChanged = true;
            $newBannerPath = $newAvatarPath;
            $currentBannerUrl = $currentAvatarUrl;
            $bannerChanged = true;
        } elseif ($request->boolean('remove_avatar')) {
            $newAvatarPath = null;
            $currentAvatarUrl = null;
            $avatarChanged = true;
            $newBannerPath = null;
            $currentBannerUrl = null;
            $bannerChanged = true;
        }

        if ($request->hasFile('banner')) {
            $storedBannerPath = Storage::disk('public')->putFile('uploads/banners', $request->file('banner'));
            $newBannerPath = 'storage/'.$storedBannerPath;
            $currentBannerUrl = asset($newBannerPath);
            $bannerChanged = true;
        } elseif ($request->boolean('remove_banner')) {
            $newBannerPath = null;
            $currentBannerUrl = null;
            $bannerChanged = true;
        }

        if ($canUseUsersTable) {
            $user = null;

            try {
                $user = $userId !== null
                    ? User::query()->find($userId)
                    : ($customer['email'] !== '' ? User::query()->where('email', $customer['email'])->first() : null);
            } catch (Throwable) {
                $user = null;
            }

            if (! empty($validated['password'])) {
                $currentPassword = (string) ($validated['current_password'] ?? '');

                if ($user === null || ! Hash::check($currentPassword, (string) $user->password)) {
                    throw ValidationException::withMessages([
                        'current_password' => 'Kata sandi saat ini tidak sesuai. Jika lupa, klik "Lupa password saat ini?" untuk mengatur ulang.',
                    ]);
                }
            }

            if ($user !== null) {
                try {
                    $oldAvatarPath = (string) ($user->avatar_path ?? '');
                    $oldBannerPath = (string) ($user->banner_path ?? '');
                    $user->name = $newName;
                    $user->email = $newEmail;
                    if (Schema::hasColumn('users', 'phone')) {
                        $user->phone = $newPhone !== '' ? $newPhone : null;
                    }
                    if (Schema::hasColumn('users', 'shipping_address')) {
                        $user->shipping_address = $shippingAddress;
                    }
                    if ($avatarChanged && Schema::hasColumn('users', 'avatar_path')) {
                        if (str_starts_with($oldAvatarPath, 'storage/uploads/avatars/')) {
                            Storage::disk('public')->delete(substr($oldAvatarPath, strlen('storage/')));
                        }
                        $user->avatar_path = $newAvatarPath;
                    }
                    if ($bannerChanged && Schema::hasColumn('users', 'banner_path')) {
                        if (str_starts_with($oldBannerPath, 'storage/uploads/banners/')) {
                            Storage::disk('public')->delete(substr($oldBannerPath, strlen('storage/')));
                        }
                        $user->banner_path = $newBannerPath;
                    }
                    if (! empty($validated['password'])) {
                        $user->password = Hash::make((string) $validated['password']);
                    }
                    $user->save();
                    $userId = $user->id;
                } catch (Throwable) {
                    // Keep session profile updated even if database is temporarily unavailable.
                }
            }
        }

        $updatedCustomer = array_merge($sessionCustomer, [
            'id' => $userId,
            'name' => $newName,
            'email' => $newEmail,
            'phone' => $newPhone !== '' ? $newPhone : null,
            'avatar' => $currentAvatarUrl,
            'banner' => $currentBannerUrl,
            'shipping_address' => $shippingAddress,
        ]);

        $request->session()->put('yudindo.customer', $updatedCustomer);

        if (is_array($request->session()->get('yudindo.admin'))) {
            $adminSession = (array) $request->session()->get('yudindo.admin');
            if (($adminSession['email'] ?? '') === $customer['email']) {
                $adminSession['name'] = $newName;
                $adminSession['email'] = $newEmail;
                $request->session()->put('yudindo.admin', $adminSession);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Profil akun berhasil diperbarui.',
                'customer' => [
                    'id' => $userId,
                    'name' => $newName,
                    'email' => $newEmail,
                    'phone' => $newPhone !== '' ? $newPhone : null,
                    'avatar' => $currentAvatarUrl,
                    'banner' => $currentBannerUrl,
                    'shipping_address' => $shippingAddress,
                ],
            ]);
        }

        return redirect()
            ->route('customer.account.edit')
            ->with('status', 'Profil akun berhasil diperbarui.');
    }

    /**
     * Cancel an unpaid order owned by the authenticated customer.
     */
    public function cancel(Request $request, string $orderId): JsonResponse|RedirectResponse
    {
        $customer = $this->resolveCustomer($request);
        $order = $this->orderStore->findByMidtransOrderId($orderId);

        if ($order === null) {
            return $this->respondError($request, 'Pesanan tidak ditemukan.', 404);
        }

        if (! $this->orderStore->orderBelongsToCustomer($order, $customer['id'], $customer['email'])) {
            return $this->respondError($request, 'Anda tidak memiliki akses untuk membatalkan pesanan ini.', 403);
        }

        $paymentStatus = (string) ($order['payment_status'] ?? 'unpaid');
        $orderStatus = (string) ($order['status'] ?? '');

        $isCancellable = in_array($paymentStatus, ['pending', 'unpaid'], true)
            && ! in_array($orderStatus, ['Lunas (Midtrans)', 'Diterima', 'Proses Instalasi', 'Terkirim', 'Dibatalkan', 'Ditolak'], true);

        if (! $isCancellable) {
            return $this->respondError(
                $request,
                'Pesanan yang sudah dibayar, diproses, atau sudah dibatalkan tidak dapat dibatalkan lagi.',
                422,
            );
        }

        $midtransOrderId = (string) ($order['midtrans_order_id'] ?? '');
        if ($midtransOrderId !== '' && $this->midtrans->isConfigured()) {
            $this->midtrans->cancelTransaction($midtransOrderId);
        }

        $lookupId = $midtransOrderId !== '' ? $midtransOrderId : (string) ($order['id'] ?? $orderId);
        $updated = $this->orderStore->updateMidtransPayment($lookupId, [
            'payment_status' => 'cancelled',
            'status' => 'Dibatalkan',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesanan berhasil dibatalkan.',
                'order' => $updated,
            ]);
        }

        return redirect()
            ->route('customer.orders.index')
            ->with('status', 'Pesanan berhasil dibatalkan.');
    }

    /**
     * @return array{id: ?int, name: string, email: string, phone: ?string, avatar: ?string, banner: ?string}
     */
    private function resolveCustomer(Request $request): array
    {
        $session = (array) $request->session()->get('yudindo.customer', []);
        $user = $request->user();

        $rawId = $session['id'] ?? $user?->id;
        $rawAvatar = $session['avatar'] ?? $user?->avatar_path ?? null;
        $rawBanner = $session['banner'] ?? $user?->banner_path ?? null;

        $resolveMedia = static function (mixed $raw): ?string {
            if (! is_string($raw) || trim($raw) === '') {
                return null;
            }
            $trimmed = trim($raw);

            return preg_match('#^https?://#i', $trimmed) === 1 || str_starts_with($trimmed, '/')
                ? $trimmed
                : asset(ltrim($trimmed, '/'));
        };

        $rawAddress = $session['shipping_address'] ?? $user?->shipping_address ?? null;
        if (! is_array($rawAddress) && is_numeric($rawId)) {
            try {
                if (Schema::hasTable('users') && Schema::hasColumn('users', 'shipping_address')) {
                    $dbUser = User::query()->find((int) $rawId);
                    $rawAddress = is_array($dbUser?->shipping_address) ? $dbUser->shipping_address : null;
                }
            } catch (Throwable) {
                $rawAddress = null;
            }
        }

        return [
            'id' => is_numeric($rawId) ? (int) $rawId : null,
            'name' => (string) ($session['name'] ?? $user?->name ?? 'Pelanggan'),
            'email' => (string) ($session['email'] ?? $user?->email ?? ''),
            'phone' => isset($session['phone']) ? (string) $session['phone'] : ($user?->phone ? (string) $user->phone : null),
            'avatar' => $resolveMedia($rawAvatar),
            'banner' => $resolveMedia($rawBanner),
            'shipping_address' => [
                'address' => (string) ($rawAddress['address'] ?? ''),
                'province' => (string) ($rawAddress['province'] ?? 'Bali'),
                'city' => (string) ($rawAddress['city'] ?? 'Kota Denpasar'),
                'postal_code' => (string) ($rawAddress['postal_code'] ?? ''),
                'lat' => isset($rawAddress['lat']) && is_numeric($rawAddress['lat']) ? (float) $rawAddress['lat'] : null,
                'lng' => isset($rawAddress['lng']) && is_numeric($rawAddress['lng']) ? (float) $rawAddress['lng'] : null,
            ],
        ];
    }

    /**
     * Attach catalog product images & detail links to a single order.
     *
     * @param  array<string, mixed>  $order
     * @return array<string, mixed>
     */
    public static function enrichSingleOrder(array $order): array
    {
        return self::enrichOrderItemsWithImages([$order])[0] ?? $order;
    }

    /**
     * Attach catalog product images & detail links to every order item for the order history & receipt UI.
     * Merges shop catalog items, homepage database products, and config fallback products.
     *
     * @param  list<array<string, mixed>>  $orders
     * @return list<array<string, mixed>>
     */
    public static function enrichOrderItemsWithImages(array $orders): array
    {
        $bySku = [];
        $catalogEntries = [];

        $allProducts = array_merge(
            ShopController::catalogItems(),
            ShopController::homeProductsFromDatabase(),
            (array) config('yudindo.products', []),
        );

        $normalizeName = static function (?string $raw): string {
            $cleaned = preg_replace('/\s*\([^)]*\)\s*/', ' ', (string) $raw) ?? (string) $raw;
            $cleaned = preg_replace('/\s*x\d+\b.*$/i', '', $cleaned) ?? $cleaned;
            $cleaned = preg_replace('/\s+/', ' ', trim($cleaned)) ?? trim($cleaned);

            return Str::lower($cleaned);
        };

        foreach ($allProducts as $product) {
            if (! is_array($product)) {
                continue;
            }

            $rawImage = trim((string) ($product['image'] ?? ($product['card_image'] ?? '')));
            if ($rawImage === '') {
                continue;
            }

            $imageUrl = preg_match('#^https?://#i', $rawImage) === 1 || str_starts_with($rawImage, '/')
                ? $rawImage
                : asset(ltrim($rawImage, '/'));

            $name = trim((string) ($product['name'] ?? ''));
            $slug = trim((string) ($product['slug'] ?? Str::slug($name)));
            $detailUrl = $slug !== '' ? route('products.show', ['slug' => $slug]) : null;
            $normalized = $normalizeName($name);
            $meta = [
                'image' => $imageUrl,
                'detail_url' => $detailUrl,
                'normalized_name' => $normalized,
            ];

            $sku = Str::upper(trim((string) ($product['sku'] ?? '')));
            if ($sku !== '' && ! isset($bySku[$sku])) {
                $bySku[$sku] = $meta;
            }

            if ($normalized !== '') {
                $catalogEntries[] = $meta;
            }
        }

        $resolveMeta = static function (?string $sku, ?string $name) use ($bySku, $catalogEntries, $normalizeName): ?array {
            $normalizedSku = Str::upper(trim((string) $sku));
            if ($normalizedSku !== '' && isset($bySku[$normalizedSku])) {
                return $bySku[$normalizedSku];
            }

            $normalizedName = $normalizeName($name);
            if ($normalizedName === '') {
                return null;
            }

            foreach ($catalogEntries as $entry) {
                if ($entry['normalized_name'] === $normalizedName) {
                    return $entry;
                }
            }

            foreach ($catalogEntries as $entry) {
                if (
                    str_starts_with($normalizedName, $entry['normalized_name'])
                    || str_starts_with($entry['normalized_name'], $normalizedName)
                    || str_contains($normalizedName, $entry['normalized_name'])
                    || str_contains($entry['normalized_name'], $normalizedName)
                ) {
                    return $entry;
                }
            }

            return null;
        };

        return array_map(function (array $order) use ($resolveMeta): array {
            $items = is_array($order['items'] ?? null) ? $order['items'] : [];

            foreach ($items as $idx => $item) {
                if (! is_array($item)) {
                    continue;
                }

                if (! empty($item['image'])) {
                    continue;
                }

                $meta = $resolveMeta(
                    isset($item['sku']) ? (string) $item['sku'] : null,
                    isset($item['name']) ? (string) $item['name'] : null,
                );

                $items[$idx]['image'] = $meta['image'] ?? null;
                $items[$idx]['detail_url'] = $meta['detail_url'] ?? null;
            }

            $order['items'] = $items;

            if (empty($order['thumbnail'])) {
                $firstItemImage = $items[0]['image'] ?? null;
                if ($firstItemImage) {
                    $order['thumbnail'] = $firstItemImage;
                } else {
                    $fallbackMeta = $resolveMeta(null, isset($order['product']) ? (string) $order['product'] : null);
                    $order['thumbnail'] = $fallbackMeta['image'] ?? null;
                }
            }

            return $order;
        }, $orders);
    }

    private function respondError(Request $request, string $message, int $status): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return redirect()
            ->route('customer.orders.index')
            ->withErrors(['order' => $message]);
    }
}
