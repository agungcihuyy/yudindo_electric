<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use Illuminate\Http\RedirectResponse;

class InquiryController extends Controller
{
    /**
     * Validate a B2B or partnership inquiry.
     *
     * Persistence is intentionally deferred until the database layer is added.
     */
    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        $request->validated();

        return back()->with('inquiry_status', 'Terima kasih. Tim B2B Yudindo Elektrik akan menghubungi Anda dalam 1×24 jam kerja.');
    }
}
