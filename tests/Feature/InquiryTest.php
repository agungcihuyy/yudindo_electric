<?php

namespace Tests\Feature;

use Tests\TestCase;

class InquiryTest extends TestCase
{
    public function test_inquiry_form_validates_required_fields(): void
    {
        $response = $this->from('/')->post('/inquiries', [
            'name' => '',
            'email' => 'bukan-email',
            'message' => 'Terlalu singkat.',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_valid_inquiry_returns_a_confirmation(): void
    {
        $response = $this->from('/')->post('/inquiries', [
            'name' => 'Rizky Pratama',
            'company' => 'Studio Nusantara',
            'email' => 'rizky@studio.test',
            'phone' => '+62 812 3456 7890',
            'message' => 'Kami ingin mendiskusikan pengadaan sepuluh monitor untuk studio baru kami.',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('inquiry_status', 'Terima kasih. Tim B2B Yudindo Elektrik akan menghubungi Anda dalam 1×24 jam kerja.');
    }
}
