<?php

namespace App\Http\Controllers;

use App\Services\ProductReviewStore;
use App\Services\WhatsappOrderStore;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __construct(
        public WhatsappOrderStore $orderStore,
        public ProductReviewStore $reviewStore,
    ) {}

    /**
     * Display the database-free admin dashboard with recorded WhatsApp orders and product reviews.
     */
    public function index(): View
    {
        return view('admin.dashboard', [
            'whatsappOrders' => $this->orderStore->all(),
            'serverReviews' => $this->reviewStore->all(),
        ]);
    }
}
