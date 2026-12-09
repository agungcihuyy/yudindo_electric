<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Display the database-free admin dashboard.
     */
    public function index(): View
    {
        return view('admin.dashboard');
    }
}
