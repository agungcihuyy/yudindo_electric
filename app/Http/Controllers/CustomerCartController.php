<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class CustomerCartController extends Controller
{
    /**
     * Return the authenticated account's saved cart items.
     */
    public function show(Request $request): JsonResponse
    {
        $state = self::resolveAccountCart($request);

        return response()->json($state);
    }

    /**
     * Persist the authenticated account's cart items to the database (and session fallback).
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['present', 'array', 'max:50'],
            'items.*.id' => ['nullable'],
            'items.*.sku' => ['nullable', 'string', 'max:100'],
            'items.*.slug' => ['nullable', 'string', 'max:180'],
            'items.*.detail_url' => ['nullable', 'string', 'max:500'],
            'items.*.name' => ['required', 'string', 'max:220'],
            'items.*.variant' => ['nullable', 'string', 'max:120'],
            'items.*.image' => ['nullable', 'string', 'max:500'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.withInstallation' => ['nullable', 'boolean'],
        ]);

        $items = self::normalizeItems($validated['items']);
        $user = self::resolveAuthenticatedUser($request);

        if ($user === null) {
            $request->session()->put('yudindo.guest_cart', $items);

            return response()->json([
                'authenticated' => false,
                'accountKey' => 'guest',
                'items' => $items,
            ]);
        }

        $accountKey = self::accountKeyForUser($user);
        $request->session()->put("yudindo.cart.{$accountKey}", $items);

        try {
            if (Schema::hasTable('users') && Schema::hasColumn('users', 'cart_items')) {
                $user->forceFill(['cart_items' => $items])->save();
            }
        } catch (Throwable) {
            // Keep session copy when database is temporarily unavailable.
        }

        return response()->json([
            'authenticated' => true,
            'accountKey' => $accountKey,
            'items' => $items,
        ]);
    }

    /**
     * Resolve the current visitor/account cart payload for Blade hydration.
     *
     * @return array{authenticated: bool, accountKey: string, items: array<int, array<string, mixed>>}
     */
    public static function resolveAccountCart(Request $request): array
    {
        $user = self::resolveAuthenticatedUser($request);

        if ($user === null) {
            $sessionCustomer = $request->session()->get('yudindo.customer');
            if (is_array($sessionCustomer) && ! empty($sessionCustomer['email'])) {
                $emailKey = 'email_'.substr(sha1(strtolower(trim((string) $sessionCustomer['email']))), 0, 12);
                $saved = $request->session()->get("yudindo.cart.{$emailKey}", []);

                return [
                    'authenticated' => true,
                    'accountKey' => $emailKey,
                    'items' => self::normalizeItems(is_array($saved) ? $saved : []),
                ];
            }

            return [
                'authenticated' => false,
                'accountKey' => 'guest',
                'items' => [],
            ];
        }

        $accountKey = self::accountKeyForUser($user);
        $dbItems = null;

        try {
            if (Schema::hasTable('users') && Schema::hasColumn('users', 'cart_items')) {
                $dbItems = $user->cart_items;
            }
        } catch (Throwable) {
            $dbItems = null;
        }

        $items = is_array($dbItems)
            ? $dbItems
            : (is_array($request->session()->get("yudindo.cart.{$accountKey}")) ? $request->session()->get("yudindo.cart.{$accountKey}") : []);

        return [
            'authenticated' => true,
            'accountKey' => $accountKey,
            'items' => self::normalizeItems($items),
        ];
    }

    private static function resolveAuthenticatedUser(Request $request): ?User
    {
        $authUser = $request->user();
        if ($authUser instanceof User) {
            return $authUser;
        }

        $sessionCustomer = $request->session()->get('yudindo.customer');
        $sessionAdmin = $request->session()->get('yudindo.admin');

        $id = is_array($sessionCustomer)
            ? ($sessionCustomer['id'] ?? null)
            : (is_array($sessionAdmin) ? ($sessionAdmin['id'] ?? null) : null);
        $email = is_array($sessionCustomer)
            ? ($sessionCustomer['email'] ?? null)
            : (is_array($sessionAdmin) ? ($sessionAdmin['email'] ?? null) : null);

        try {
            if (! Schema::hasTable('users')) {
                return null;
            }

            if (is_numeric($id)) {
                $found = User::query()->find((int) $id);
                if ($found !== null) {
                    return $found;
                }
            }

            if (is_string($email) && trim($email) !== '') {
                return User::query()->whereRaw('LOWER(email) = ?', [strtolower(trim($email))])->first();
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }

    private static function accountKeyForUser(User $user): string
    {
        return 'user_'.$user->id;
    }

    /**
     * @param  array<int, mixed>  $rawItems
     * @return array<int, array<string, mixed>>
     */
    public static function normalizeItems(array $rawItems): array
    {
        $normalized = [];

        foreach ($rawItems as $raw) {
            if (! is_array($raw)) {
                continue;
            }

            $name = trim((string) ($raw['name'] ?? ''));
            if ($name === '') {
                continue;
            }

            $baseName = trim((string) preg_replace('/\s*\([^)]*\)\s*$/', '', $name));
            $slug = trim((string) ($raw['slug'] ?? ''));
            $detailUrl = trim((string) ($raw['detail_url'] ?? ''));

            if ($slug === '' && $detailUrl !== '' && preg_match('#/produk/([^/?\#]+)#', $detailUrl, $matches) === 1) {
                $slug = $matches[1];
            }

            if ($slug === '' && $baseName !== '') {
                $slug = Str::slug($baseName);
            }

            if ($detailUrl === '' && $slug !== '') {
                $detailUrl = route('products.show', ['slug' => $slug]);
            }

            $normalized[] = [
                'id' => $raw['id'] ?? null,
                'sku' => isset($raw['sku']) && $raw['sku'] !== '' ? (string) $raw['sku'] : null,
                'slug' => $slug !== '' ? $slug : null,
                'detail_url' => $detailUrl !== '' ? $detailUrl : null,
                'name' => $name,
                'variant' => isset($raw['variant']) && $raw['variant'] !== '' ? (string) $raw['variant'] : null,
                'image' => isset($raw['image']) && $raw['image'] !== '' ? (string) $raw['image'] : null,
                'price' => max(0, (int) round((float) ($raw['price'] ?? 0))),
                'qty' => max(1, min(99, (int) ($raw['qty'] ?? 1))),
                'withInstallation' => (bool) ($raw['withInstallation'] ?? false),
            ];
        }

        return array_values($normalized);
    }
}
