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
            'message' => 'Saya butuh AC 1 PK yang hemat listrik untuk kamar 4x4 meter.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertJsonPath('products.0.sku', 'YUD-APP-001');
        $response->assertSee('Daikin Inverter 1 PK FTKQ25');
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
                            'text' => 'Daikin Inverter 1 PK adalah pilihan tepat untuk kamar 4x4 meter.',
                        ]],
                    ],
                ]],
            ]),
        ]);

        $response = $this->postJson('/advisor/ask', [
            'message' => 'Rekomendasikan AC hemat listrik untuk kamar 4x4 meter.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'gemini');
        $response->assertSee('Daikin Inverter 1 PK adalah pilihan tepat untuk kamar 4x4 meter.');

        Http::assertSent(fn ($request): bool => str_contains($request->url(), 'gemini-2.5-flash')
            && $request->hasHeader('x-goog-api-key', 'test-key'));
    }
}
