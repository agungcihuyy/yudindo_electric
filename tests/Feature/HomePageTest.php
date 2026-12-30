<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_renders_curated_catalog_and_footer(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSeeInOrder(['Koleksi', 'Terbaik']);
        $response->assertSee('Kipas Angin Krisbow');
        $response->assertSee('Kipas Angin TD');
        $response->assertSee('Teknox Baterai AA');
        $response->assertSee('id="yudindo-hero-search"', false);
        $response->assertSee('id="product-search"', false);
        $response->assertSee('data-nav-link="our-story"', false);
        $response->assertSee('href="#produk"', false);
        $response->assertSee('data-nav-link="faq"', false);
        $response->assertSee('id="scroll-progress"', false);
        $response->assertSee('data-reveal', false);
        $response->assertSee('id="our-story"', false);
        $response->assertSee('id="katalog"', false);
        $response->assertDontSee('id="layanan"', false);
        $response->assertDontSee('Kemitraan &amp; B2B', false);
        $response->assertDontSee('Yudindo Elektrik hadir sejak 2025');
        $response->assertSee('data-hero-lamp-toggle', false);
        $response->assertDontSee('data-hero-lamp-mobile-toggle', false);
        $response->assertSee('data-navbar-palette-toggle', false);
        $response->assertSee('$store.prefs.togglePalette($event)', false);
        $response->assertSee('https://www.instagram.com/tokoyudindoelectric/', false);
        $response->assertDontSee('youtube.com/@yudindoelektrik', false);
    }

    public function test_home_renders_why_choose_us_stacking_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="mengapa"', false);
        $response->assertSee('Kenapa Harus Yudindo Elektrik?');
        $response->assertSee('Kami tidak pernah meragukan pelanggan');
        $response->assertSee('01 / PELAYANAN JOSJIS');
        $response->assertSee('02 / GARANSI JOSJIS');
        $response->assertSee('03 / KEBUTUHAN ANDA TERPENUHI');
        $response->assertSee('04 / PRODUK BERKUALITAS');
        $response->assertSee('Pelayanan super ramah');
        $response->assertSee('100% Produk Baru');
        $response->assertSee('Memenuhi kebutuhan Anda');
        $response->assertSee('Produk berkualitas &amp; teruji', false);
        $response->assertSee('Unit pilihan hemat daya &amp; awet digunakan', false);
        $response->assertSee('Konsultasi Produk Berkualitas');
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
        $response->assertSee('Cerita nyata dari pelanggan');
        $response->assertSee('Ayu Carmenita');
        $response->assertSee('Ian Sopian');
        $response->assertSee('Surya Dipa');
        $response->assertSee('Loudy Oka');
        $response->assertSee('Ihsan Adji');
        $response->assertSee('Seto Rawon');
        $response->assertSee('Asa Tyara');
        $response->assertSee('Baca Ulasan');
        $response->assertSee('x-data="reviewCarousel(', false);
        $response->assertSee('z-[9999]', false);
        $response->assertSee('Lihat Produk Terkait');
        $response->assertSee('relative z-50 mt-0 w-full overflow-hidden rounded-none bg-[#F8F8F6]', false);
        $response->assertSee('dark:bg-[#0B1215]', false);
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
        $response->assertDontSee('MEGA SALE BULAN INI');
        $response->assertSee('Special');
        $response->assertSee('Offers');
        $response->assertSee('typedTitle1', false);
        $response->assertSee('typedTitle2', false);
        $response->assertSee('startTitleTyping()', false);
        $response->assertDontSee('PAKET UNGGULAN • HEMAT RP 360.000');
        $response->assertSee('Berakhir dalam');
        $response->assertSee('Tampak Depan');
        $response->assertSee('Samping Kanan');
        $response->assertSee('Tampak Belakang');
        $response->assertSee('Samping Kiri');
        $response->assertSee('toggleFan()', false);
        $response->assertSee('Hidupkan kipas 3D');
        $response->assertSee('models/kipas-krisbow.glb', false);
        $response->assertSee('<model-viewer', false);
        $response->assertSee('x-data="specialOffers(', false);
        $response->assertSee('Klaim Penawaran Ini');
        $response->assertSee('Denpasar &amp; Pengiriman Nasional', false);
        $response->assertSee('Krisbow');
        $response->assertSee('Industrial');
        $response->assertSee('Fan');
        $response->assertSee('Checkout');
        $response->assertSee('Lihat Detail Produk');
        $response->assertSee('/produk/krisbow-industrial-fan', false);
        $response->assertSee('Ulasan Pelanggan (124)');
        $response->assertSee('bg-[#F8F8F6] text-[#112428]', false);
        $response->assertSee('dark:bg-[#0B1215] dark:text-[#F5F5F7]', false);
        $response->assertSee('Sains di balik');
        $response->assertSee('YUDINDO25');
    }

    public function test_home_renders_brand_partners_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="brand-partners"', false);
        $response->assertSee('MITRA &amp; EKOSISTEM RESMI', false);
        $response->assertSee('merek elektronik terkemuka');
        $response->assertSee('images/brand/logo_himel.png', false);
        $response->assertSee('images/brand/logo_krisbow.png', false);
        $response->assertSee('images/brand/logo_miyako.png', false);
        $response->assertSee('images/brand/logo_philip.png', false);
        $response->assertSee('images/brand/logo_sharp.png', false);
        $response->assertSee('images/brand/logo_smc.png', false);
        $response->assertSee('animate-brand-marquee', false);
        $response->assertSee('brand-marquee', false);
    }

    public function test_home_renders_faq_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="faq"', false);
        $response->assertSee('Pertanyaan yang');
        $response->assertSee('sering');
        $response->assertSee('diajukan');
        $response->assertSee('Hubungi Tim Kami');
        $response->assertSee('Konsultasi Advisor ›');
        $response->assertSee('Produk elektronik apa saja yang tersedia di Yudindo Elektrik?');
        $response->assertSee('Apa yang membedakan Yudindo Elektrik dari toko elektronik pada umumnya?');
        $response->assertSee('Bagaimana cara memulai konsultasi untuk menentukan spesifikasi yang tepat?');
        $response->assertSee('x-data="{ activeFaq: 3 }"', false);
        $response->assertSee('grid-rows-[1fr]', false);
    }

    public function test_home_renders_location_map_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="locations"', false);
        $response->assertDontSee('LOKASI GERAI RESMI');
        $response->assertSee('Kunjungi gerai');
        $response->assertSee('Yudindo Electric.');
        $response->assertSee('Yudindo Electric, Pedungan');
        $response->assertSee('Lokasi Anda Saat Ini');
        $response->assertSee('Dari Denpasar / Renon');
        $response->assertSee('Dari Kuta &amp; Seminyak', false);
        $response->assertSee('Dari Bandara Ngurah Rai');
        $response->assertSee('Dari Sanur &amp; Bypass', false);
        $response->assertSee('16.00 – 23.00 WITA');
        $response->assertSee('Kamis Tutup');
        $response->assertSee('BUKA MAPS ↗');
        $response->assertSee('https://maps.app.goo.gl/ogGLnQ7ies8vqHd38', false);
        $response->assertSee('YUDINDO ELECTRIC • PEDUNGAN');
        $response->assertSee('x-data="storeLocator(', false);
    }

    public function test_home_renders_our_story_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="cerita"', false);
        $response->assertSee('id="our-story"', false);
        $response->assertSee('OUR STORY — PERJALANAN YUDINDO ELEKTRIK');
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
        $response->assertSee('Pesan WhatsApp');
        $response->assertSee('+ Keranjang');
        $response->assertSee('Tambahkan jasa instalasi rapi teknisi Yudindo');
        $response->assertSee('Buka Keranjang Belanja');
        $response->assertSee('Hapus Semua');
        $response->assertSee('Konsultasi produk');
        $response->assertSee('Yudindo AI Tech Advisor');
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
        $response->assertSeeInOrder(['Koleksi', 'Terbaik']);
    }

    public function test_home_wires_all_sections_to_language_preferences(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee("\$store.prefs.t('hero.headlinePrefix')", false);
        $response->assertSee("\$store.prefs.t('story.eyebrow')", false);
        $response->assertSee("\$store.prefs.t('catalog.eyebrow')", false);
        $response->assertSee("\$store.prefs.t('brands.eyebrow')", false);
        $response->assertSee("\$store.prefs.t('why.titleLine1')", false);
        $response->assertSee("\$store.prefs.t('reviews.readReview')", false);
        $response->assertSee("\$store.prefs.t('offers.claimOffer')", false);
        $response->assertSee("\$store.prefs.t('faq.titleLine1')", false);
        $response->assertSee("\$store.prefs.t('locations.titleLine1')", false);
        $response->assertSee("\$store.prefs.t('footer.tagline')", false);
        $response->assertSee("\$store.prefs.t('advisor.buttonLabel')", false);
    }
}
