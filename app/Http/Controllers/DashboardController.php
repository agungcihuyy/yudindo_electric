<?php

namespace App\Http\Controllers;

use App\Services\WhatsappOrderStore;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __construct(public WhatsappOrderStore $orderStore) {}

    /**
     * Display the database-free admin dashboard with recorded WhatsApp orders.
     */
    public function index(): View
    {
        return view('admin.dashboard', [
            'whatsappOrders' => $this->orderStore->all(),
        ]);
    }
}
