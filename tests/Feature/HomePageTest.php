<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_renders_stacking_pillars_and_curated_catalog(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Home Appliances &amp; Pendingin Ruangan', false);
        $response->assertSee('Smart Entertainment &amp; Audio', false);
        $response->assertSee('Koleksi Terbaik');
        $response->assertSee('Air Purifier H13');
        $response->assertSee('Smart TV 4K');
        $response->assertSee('AC Inverter 1 PK');
        $response->assertSee('id="yudindo-hero-search"', false);
        $response->assertSee('id="product-search"', false);
        $response->assertSee('id="scroll-progress"', false);
        $response->assertSee('data-reveal', false);
        $response->assertSee('id="our-story"', false);
        $response->assertSee('id="katalog"', false);
        $response->assertSee('id="layanan"', false);
    }

    public function test_home_renders_why_choose_us_stacking_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="mengapa"', false);
        $response->assertSee('Lebih dari sekadar toko elektronik.');
        $response->assertSee('untuk membangun ruang kerja impian Anda.');
        $response->assertSee('01 / KURASI PERFORMA');
        $response->assertSee('02 / KEASLIAN TERJAMIN');
        $response->assertSee('03 / INSTALASI PRESISI');
        $response->assertSee('04 / PENDAMPINGAN PENUH');
        $response->assertSee('Seleksi Ketat Efisiensi Daya');
        $response->assertSee('100% Produk Baru');
        $response->assertSee('Pemasangan Rapi');
        $response->assertSee('Dukungan AI Advisor 24/7');
        $response->assertSee('Konsultasi Sekarang');
        $response->assertSee('x-data="whyChooseUs()"', false);
        $response->assertSee('data-why-manifesto', false);
        $response->assertSee('data-why-logo', false);
        $response->assertSee('data-why-card', false);
        $response->assertSee('top-[76px]', false);
        $response->assertSee('top-[100px]', false);
        $response->assertSee('shadow-[0_-14px_34px_rgba(5,12,15,0.14)]', false);
        $response->assertSee('rounded-t-[28px]', false);
        $response->assertSee('lg:rounded-t-[44px]', false);
        $response->assertSee('w-full px-0 mx-0', false);
    }

    public function test_home_renders_customer_reviews_carousel(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="reviews"', false);
        $response->assertSee('CERITA PELANGGAN');
        $response->assertSee('Pengalaman');
        $response->assertSee('Raka Pratama');
        $response->assertSee('Nadia Kusuma');
        $response->assertSee('Bagas Wicaksono');
        $response->assertSee('Sinta Maharani');
        $response->assertSee('Dimas Anggara');
        $response->assertSee('Ayu Lestari');
        $response->assertSee('Fajar Nugroho');
        $response->assertSee('Baca Ulasan');
        $response->assertSee('x-data="reviewCarousel(', false);
        $response->assertSee('z-[9999]', false);
        $response->assertSee('Lihat Produk Terkait');
        $response->assertSee('relative z-50 w-full bg-[#F8F8F6] mt-0 rounded-none pt-20 pb-24 sm:pt-28 sm:pb-32 overflow-hidden', false);
        $response->assertSee('max-w-3xl px-6 text-center', false);
        $response->assertSee('max-w-none', false);
        $response->assertSee('-translate-x-[128%]', false);
        $response->assertSee('translate-x-[128%]', false);
        $response->assertSee('-translate-x-[205%]', false);
        $response->assertSee('translate-x-[205%]', false);
        $response->assertSee('bg-[#09191F]/20', false);
        $response->assertSee('getOffset(index)', false);
        $response->assertDontSee('shadow-[0_-20px_50px_rgba(9,25,31,0.12)]', false);
        $response->assertDontSee('rounded-t-[36px]', false);
    }

    public function test_home_renders_special_offers_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="penawaran"', false);
        $response->assertSee('SPECIAL OFFERS');
        $response->assertSee('Special');
        $response->assertSee('Offers');
        $response->assertSee('PAKET UNGGULAN • HEMAT RP 360.000');
        $response->assertSee('Tampak Depan');
        $response->assertSee('Samping Kanan');
        $response->assertSee('Tampak Belakang');
        $response->assertSee('Samping Kiri');
        $response->assertSee('3D FAN');
        $response->assertSee('models/kipas-berdiri.glb', false);
        $response->assertSee('<model-viewer', false);
        $response->assertSee('x-data="specialOffers(', false);
        $response->assertSee('Klaim Penawaran Ini');
        $response->assertSee('Denpasar &amp; Pengiriman Nasional', false);
        $response->assertSee('KIPAS ANGIN STAND 3D');
        $response->assertSee('Klaim via WhatsApp');
        $response->assertSee('Tanya Gemini AI ♡');
        $response->assertSee('Ulasan Pelanggan (124)');
        $response->assertSee('from-[#0C181C] via-[#09191F] to-[#071216]', false);
        $response->assertSee('YUDINDO25');
    }

    public function test_home_renders_brand_partners_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="brand-partners"', false);
        $response->assertSee('MITRA &amp; MEREK RESMI', false);
        $response->assertSee('ekosistem merek');
        $response->assertSee('DAIKIN');
        $response->assertSee('LG ELECTRONICS');
        $response->assertSee('SAMSUNG');
        $response->assertSee('SONY');
        $response->assertSee('PANASONIC');
        $response->assertSee('PHILIPS');
        $response->assertSee('SHARP');
        $response->assertSee('BENQ');
        $response->assertSee('JBL AUDIO');
        $response->assertSee('BOSCH');
        $response->assertSee('ELECTROLUX');
        $response->assertSee('MITSUBISHI ELECTRIC');
        $response->assertSee('01 / UNIT SEGEL PABRIK');
        $response->assertSee('02 / GARANSI RESMI INDONESIA');
        $response->assertSee('03 / DUKUNGAN SPAREPART TERJAMIN');
        $response->assertSee('marquee-left', false);
        $response->assertSee('marquee-right', false);
    }

    public function test_home_renders_faq_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="faq"', false);
        $response->assertSee('PUSAT BANTUAN &amp; FAQ', false);
        $response->assertSee('BUTUH REKOMENDASI CEPAT?');
        $response->assertSee('Tanya Gemini AI');
        $response->assertSee('Chat WhatsApp ↗');
        $response->assertSee('Produk &amp; Garansi', false);
        $response->assertSee('Instalasi &amp; Teknis', false);
        $response->assertSee('Pembayaran &amp; Promo', false);
        $response->assertSee('Apakah semua produk di Yudindo Elektrik bergaransi resmi pabrik?');
        $response->assertSee('Apakah pembelian AC atau Smart TV sudah termasuk jasa instalasi rapi?');
        $response->assertSee('x-data="faqSection(', false);
        $response->assertSee('grid-rows-[1fr]', false);
    }

    public function test_home_renders_our_story_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="cerita"', false);
        $response->assertSee('id="our-story"', false);
        $response->assertSee('01 / OUR STORY — PERJALANAN YUDINDO ELEKTRIK');
        $response->assertSee('LAHIRNYA YUDINDO ELEKTRIK');
        $response->assertSee('Riset');
        $response->assertSee('Konsep Kurasi');
        $response->assertSee('Pembukaan Gerai Perdana');
        $response->assertSee('KARYAWAN PERTAMA');
        $response->assertSee('Lihat Foto Penuh');
        $response->assertSee('x-data="timelineStory(', false);
        $response->assertSee('x-data="scrollReveal()"', false);
        $response->assertSee('data-timeline-image', false);
        $response->assertSee('data-timeline-card', false);
        $response->assertSee('data-lenis-prevent', false);
    }

    public function test_home_renders_hero_canvas_grid(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('x-data="gridCanvas()"', false);
        $response->assertSee('x-ref="canvas"', false);
        $response->assertSee('mask-image: radial-gradient(ellipse 80% 75% at 50% 45%', false);
    }

    public function test_home_renders_product_drawer_and_advisor_widget(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('product-drawer-title', false);
        $response->assertSee('Tanyakan via WhatsApp');
        $response->assertSee('Konsultasi produk');
        $response->assertSee('Yudindo AI Tech Advisor');
    }

    public function test_home_renders_stores_and_b2b_inquiry_form(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Yudindo Elektrik Jakarta Pusat');
        $response->assertSee('Buka di Google Maps');
        $response->assertSee('Kemitraan &amp; B2B', false);
        $response->assertSee('name="message"', false);
        $response->assertSee('name="_token"', false);
    }

    public function test_home_renders_when_database_cache_disallows_serialized_classes(): void
    {
        config([
            'cache.default' => 'database',
            'cache.serializable_classes' => false,
        ]);
        Cache::setDefaultDriver('database');

        Schema::create('cache', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->text('value');
            $table->integer('expiration');
        });

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Empat pilar elektronik untuk setiap ruang.');
    }
}
