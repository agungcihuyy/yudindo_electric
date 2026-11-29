<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdvisorTest extends TestCase
{
    public function test_advisor_rejects_short_messages(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/ask', ['message' => 'ab']);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('message');
    }

    public function test_advisor_returns_curated_fallback_without_an_api_key(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/ask', [
            'message' => 'Saya butuh headphone noise cancelling untuk terbang jauh.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertJsonPath('products.0.sku', 'AET-AUD-001');
        $response->assertSee('AETHER Aura ANC Headphones');
    }

    public function test_advisor_returns_gemini_answer_when_api_key_is_configured(): void
    {
        config(['services.gemini.key' => 'test-key']);

        Http::preventStrayRequests();
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => 'AETHER Aura ANC adalah pilihan terbaik untuk penerbangan jauh.',
                        ]],
                    ],
                ]],
            ]),
        ]);

        $response = $this->postJson('/advisor/ask', [
            'message' => 'Rekomendasikan headphone untuk penerbangan jauh.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'gemini');
        $response->assertSee('AETHER Aura ANC adalah pilihan terbaik untuk penerbangan jauh.');

        Http::assertSent(fn ($request): bool => str_contains($request->url(), 'gemini-2.5-flash')
            && $request->hasHeader('x-goog-api-key', 'test-key'));
    }
}
