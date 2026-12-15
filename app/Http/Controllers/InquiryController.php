<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;

class InquiryController extends Controller
{
    /**
     * Validate and persist a B2B or partnership inquiry.
     */
    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if (Schema::hasTable('inquiries')) {
            Inquiry::query()->create($validated);
        }

        return back()->with('inquiry_status', 'Terima kasih. Tim B2B Yudindo Elektrik akan menghubungi Anda dalam 1×24 jam kerja.');
    }
}
