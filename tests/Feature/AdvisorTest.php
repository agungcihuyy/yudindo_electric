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
            'message' => 'Saya butuh kipas angin yang hemat listrik untuk kamar.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertJsonPath('products.0.sku', 'FAN-KRB-001');
        $response->assertSee('Kipas Angin Krisbow');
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
                            'text' => 'Kipas Angin Krisbow adalah pilihan tepat untuk kamar Anda.',
                        ]],
                    ],
                ]],
            ]),
        ]);

        $response = $this->postJson('/advisor/ask', [
            'message' => 'Rekomendasikan kipas angin hemat listrik untuk kamar.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'gemini');
        $response->assertSee('Kipas Angin Krisbow adalah pilihan tepat untuk kamar Anda.');

        Http::assertSent(function ($request): bool {
            $instruction = (string) data_get($request->data(), 'systemInstruction.parts.0.text', '');

            return str_contains($request->url(), (string) config('services.gemini.model'))
                && $request->hasHeader('x-goog-api-key', 'test-key')
                && (float) data_get($request->data(), 'generationConfig.temperature') === 0.25
                && str_contains($instruction, 'Yudindo AI Advisor')
                && str_contains($instruction, 'Jl. Pulau Belitung, Pedungan, Denpasar Selatan')
                && str_contains($instruction, 'ATURAN NEGOSIASI HARGA (MAKSIMAL DISKON 20%)')
                && str_contains($instruction, 'Kipas Angin Krisbow: Harga Normal Rp450.000')
                && str_contains($instruction, 'BATASAN KETAT (GUARDRAIL NON-ELEKTRONIK)');
        });
    }

    public function test_advisor_chat_validates_message_and_history_limits(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/chat', [
            'message' => str_repeat('a', 501),
            'history' => array_fill(0, 9, ['role' => 'user', 'text' => 'Halo']),
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['message', 'history']);
    }

    public function test_advisor_chat_sends_history_and_new_system_instruction_to_gemini(): void
    {
        config(['services.gemini.key' => 'test-key']);

        Http::preventStrayRequests();
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => 'Untuk kamar Anda, Kipas Angin Krisbow adalah pilihan paling efisien.',
                        ]],
                    ],
                ]],
            ]),
        ]);

        $response = $this->postJson('/advisor/chat', [
            'message' => 'Kalau untuk kamar 4x4 meter cocoknya yang mana?',
            'history' => [
                ['role' => 'user', 'text' => 'Halo'],
                ['role' => 'assistant', 'text' => 'Halo! Ada yang bisa saya bantu seputar perangkat elektronik?'],
            ],
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'gemini');
        $response->assertSee('Kipas Angin Krisbow adalah pilihan paling efisien.');

        Http::assertSent(function ($request): bool {
            $contents = data_get($request->data(), 'contents', []);

            return count($contents) === 3
                && data_get($contents, '0.role') === 'user'
                && data_get($contents, '1.role') === 'model'
                && data_get($contents, '2.role') === 'user'
                && (float) data_get($request->data(), 'generationConfig.temperature') === 0.25;
        });
    }

    public function test_advisor_fallback_rejects_off_topic_questions(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/chat', [
            'message' => 'Tolong buatkan resep nasi goreng spesial dan jelaskan sejarahnya.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertJsonCount(0, 'products');
        $response->assertSee('hanya dapat menjawab pertanyaan seputar perangkat elektronik');
    }

    public function test_advisor_fallback_responds_to_greetings(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/chat', [
            'message' => 'Halo, selamat sore',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertJsonCount(0, 'products');
        $response->assertSee('Yudindo AI Advisor');
    }

    public function test_advisor_fallback_answers_order_duration_questions(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/chat', [
            'message' => 'Berapa lama proses pemesanan dan pengiriman?',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertJsonCount(0, 'products');
        $response->assertSee('same-day');
    }

    public function test_advisor_fallback_answers_store_location_questions(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/chat', [
            'message' => 'Dimana alamat lokasi gerai Yudindo dan jam buka tokonya?',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertJsonCount(0, 'products');
        $response->assertSee('Jl. Pulau Belitung, Pedungan, Denpasar Selatan');
    }

    public function test_advisor_fallback_answers_service_and_warranty_questions(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/chat', [
            'message' => 'Apakah tersedia garansi resmi dan layanan instalasi?',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertJsonCount(0, 'products');
        $response->assertSee('bergaransi resmi');
    }

    public function test_advisor_fallback_handles_general_negotiation_inquiry(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/chat', [
            'message' => 'Apakah harga barang elektronik di sini bisa nego?',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertSee('20%');
    }

    public function test_advisor_fallback_accepts_negotiation_within_twenty_percent_limit(): void
    {
        config(['services.gemini.key' => null]);

        // Kipas Angin Krisbow = Rp450.000 -> 80% = Rp360.000; 400 ribu masuk batas <= 20%
        $response = $this->postJson('/advisor/chat', [
            'message' => 'Bisa nego Kipas Angin Krisbow jadi 400 ribu?',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertJsonPath('products.0.sku', 'FAN-KRB-001');
        $response->assertSee('masuk hitungan promo toko');
        $response->assertSee('400.000');
    }

    public function test_advisor_fallback_counter_offers_when_negotiation_exceeds_twenty_percent(): void
    {
        config(['services.gemini.key' => null]);

        // Kipas Angin Krisbow = Rp450.000 -> 300 ribu (>20% diskon), counter-offer di Rp360.000
        $response = $this->postJson('/advisor/chat', [
            'message' => 'Kipas Angin Krisbow boleh tawar 300 ribu?',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertJsonPath('products.0.sku', 'FAN-KRB-001');
        $response->assertSee('Kalau nawar yang ngotak dong');
        $response->assertSee('batas maksimal negosiasi Yudindo Elektrik adalah 20%');
        $response->assertSee('360.000');
    }

    public function test_advisor_fallback_answers_general_recommendation_request(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/chat', [
            'message' => 'Minta rekomendasi dong',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertJsonCount(3, 'products');
        $response->assertSee('Kipas Angin Krisbow');
    }

    public function test_advisor_fallback_directs_discount_inquiries_to_whatsapp(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/chat', [
            'message' => 'Apakah ada diskon hari ini?',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertSee('WhatsApp');
        $response->assertSee('082115668611');
    }

    public function test_advisor_fallback_answers_who_developed_the_website(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/chat', [
            'message' => 'Siapa yang develop web ini?',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $answer = (string) $response->json('answer');
        $this->assertStringContainsString('Agung Pandu', $answer);
        $this->assertStringContainsString('https://www.instagram.com/gungpanduu_/', $answer);
        $this->assertStringContainsString('https://github.com/agungcihuyy', $answer);
    }

    public function test_advisor_fallback_answers_exact_product_count(): void
    {
        config(['services.gemini.key' => null]);

        $response = $this->postJson('/advisor/chat', [
            'message' => 'Berapa ada produk di sini?',
        ]);

        $response->assertOk();
        $response->assertJsonPath('source', 'fallback');
        $response->assertSee('24 produk');
        $response->assertSee('6 produk');
        $response->assertSee('18 produk');
    }
}
