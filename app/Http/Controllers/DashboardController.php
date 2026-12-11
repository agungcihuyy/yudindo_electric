<?php

namespace App\Http\Controllers;

use App\Services\ProductReviewStore;
use App\Services\WhatsappOrderStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        public WhatsappOrderStore $orderStore,
        public ProductReviewStore $reviewStore,
    ) {}

    /**
     * Display the database-free dashboard with recorded WhatsApp orders and product reviews.
     */
    public function index(Request $request): View
    {
        $sessionUser = (array) $request->session()->get('yudindo.admin', []);
        $role = ($sessionUser['role'] ?? 'admin') === 'pegawai' ? 'pegawai' : 'admin';

        return view('admin.dashboard', [
            'whatsappOrders' => $this->orderStore->all(),
            'serverReviews' => $this->reviewStore->all(),
            'dashboardUser' => [
                'name' => (string) ($sessionUser['name'] ?? config('yudindo.admin.name')),
                'email' => (string) ($sessionUser['email'] ?? config('yudindo.admin.email')),
                'role' => $role,
                'is_admin' => $role === 'admin',
            ],
        ]);
    }
}
