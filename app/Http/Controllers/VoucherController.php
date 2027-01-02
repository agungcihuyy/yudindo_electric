<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    /**
     * Validate a promotional voucher code against a checkout subtotal.
     */
    public function validateCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40'],
            'subtotal' => ['required', 'integer', 'min:0'],
        ], [
            'code.required' => 'Masukkan kode voucher terlebih dahulu.',
        ]);

        $code = strtoupper(trim($validated['code']));
        $subtotal = (int) $validated['subtotal'];

        $voucher = Voucher::query()->where('code', $code)->first();

        if ($voucher === null) {
            return response()->json([
                'valid' => false,
                'discount' => 0,
                'message' => 'Kode voucher "'.$code.'" tidak ditemukan.',
            ], 404);
        }

        $evaluation = $voucher->evaluateForSubtotal($subtotal);

        if (! $evaluation['valid']) {
            return response()->json($evaluation, 422);
        }

        return response()->json([
            'valid' => true,
            'discount' => $evaluation['discount'],
            'message' => $evaluation['message'],
            'voucher' => $voucher->toSummaryArray(),
        ]);
    }

    /**
     * Create a new promotional voucher from the admin dashboard.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'min:3', 'max:40', 'regex:/^[A-Za-z0-9_-]+$/', Rule::unique('vouchers', 'code')],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'string', Rule::in(['fixed', 'percent'])],
            'value' => ['required', 'integer', 'min:1', 'max:100000000'],
            'min_purchase' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'max_discount' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'usage_limit' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'code.unique' => 'Kode voucher sudah ada.',
            'code.regex' => 'Kode voucher hanya boleh huruf, angka, garis bawah, atau tanda hubung.',
        ]);

        if ($validated['type'] === 'percent' && (int) $validated['value'] > 100) {
            return response()->json([
                'message' => 'Diskon persentase tidak boleh lebih dari 100%.',
                'errors' => ['value' => ['Diskon persentase maksimal 100%.']],
            ], 422);
        }

        $voucher = Voucher::query()->create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'description' => isset($validated['description']) ? trim((string) $validated['description']) : null,
            'type' => $validated['type'],
            'value' => (int) $validated['value'],
            'min_purchase' => (int) ($validated['min_purchase'] ?? 0),
            'max_discount' => isset($validated['max_discount']) && (int) $validated['max_discount'] > 0
                ? (int) $validated['max_discount']
                : null,
            'usage_limit' => isset($validated['usage_limit']) && (int) $validated['usage_limit'] > 0
                ? (int) $validated['usage_limit']
                : null,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        AuditLog::record(
            $request,
            'voucher.created',
            "Membuat voucher promo {$voucher->code} ({$voucher->name}).",
            'Voucher',
            $voucher->code,
            ['type' => $voucher->type, 'value' => $voucher->value],
        );

        return response()->json([
            'voucher' => $voucher->toSummaryArray(),
            'message' => 'Voucher '.$voucher->code.' berhasil dibuat.',
        ], 201);
    }

    /**
     * Update an existing promotional voucher from the admin dashboard.
     */
    public function update(Request $request, Voucher $voucher): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'min:2', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
            'type' => ['sometimes', 'string', Rule::in(['fixed', 'percent'])],
            'value' => ['sometimes', 'integer', 'min:1', 'max:100000000'],
            'min_purchase' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'max_discount' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'usage_limit' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $voucher->forceFill($validated)->save();

        AuditLog::record(
            $request,
            'voucher.updated',
            "Memperbarui voucher {$voucher->code} — status: ".($voucher->is_active ? 'Aktif' : 'Nonaktif').'.',
            'Voucher',
            $voucher->code,
            ['is_active' => $voucher->is_active],
        );

        return response()->json([
            'voucher' => $voucher->fresh()->toSummaryArray(),
            'message' => 'Voucher '.$voucher->code.' berhasil diperbarui.',
        ]);
    }

    /**
     * Delete a voucher from the admin dashboard.
     */
    public function destroy(Voucher $voucher): JsonResponse
    {
        $code = $voucher->code;
        $voucher->delete();

        AuditLog::record(
            request(),
            'voucher.deleted',
            "Menghapus voucher promo {$code}.",
            'Voucher',
            $code,
        );

        return response()->json([
            'message' => 'Voucher '.$code.' berhasil dihapus.',
        ]);
    }
}
