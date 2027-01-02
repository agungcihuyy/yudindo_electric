<?php

namespace Tests\Feature;

use Tests\TestCase;

class ShopPageTest extends TestCase
{
    public function test_belanja_page_renders_catalog_filters_and_advisor_widget(): void
    {
        $response = $this->get('/belanja');

        $response->assertOk();
        $response->assertSee('Shop');
        $response->assertSee('Semua Kebutuhan');
        $response->assertSee('Semua Produk');
        $response->assertSee('Peralatan Dapur');
        $response->assertSee('Lampu');
        $response->assertSee('TV Digital');
        $response->assertSee('Home Audio');
        $response->assertSee('Kelistrikan');
        $response->assertSee('Miyako Magic Com Rice Cooker Batik 1.8L');
        $response->assertSee('The Vextra Universal Power Starting 2500W');
        $response->assertSee('Matrix Burger Set Top Box DVB-T2 Full HD');
        $response->assertSee('Finito Antena TV Digital F18C-2');
        $response->assertSee('Kimiso Microphone Wireless Dual Mic');
        $response->assertSee('ANENG B16 Tespen Listrik Digital');
        $response->assertSee('Philips Essential SmartBright Solar 200W (BRC010)');
        $response->assertSee('Blackfoot Bor Cordless 12V Lithium (2 Baterai)');
        $response->assertSee('JBL Speaker Bluetooth Portable');
        $response->assertSee('Master Cable Kabel Listrik NYM 2x1.5mm (50m)');
        $response->assertSee('Kisonli Speaker Multimedia 2.1 Subwoofer');
        $response->assertSee('Lumment High-Quality Audio Cable Tipe 100Y');
        $response->assertSee('Philips Eridani Essential LED Downlight 7.5W');
        $response->assertSee('MEGAMAN LED Bulb E27 Daylight 6500K');
        $response->assertSee('VPR P.T.F.E. Thread Seal Tape 10 Meter');
        $response->assertSee('Baterai Philips AA R6 1.5V (Isi 4)');
        $response->assertSee('Steker T Arde 3 Lubang Terminal Kuningan');
        $response->assertSee('Lap Kanebo Chamois INDOCHAM (Dengan Tabung)');
        $response->assertSee('FREED Jet Shower Bidet Spray Stainless Set');
        $response->assertSee('Regulator Gas LPG SUPER SAFE dengan Meteran SNI');
        $response->assertSee('Schneider Electric Domae MCB C16 (16A 1P SNI)');
        $response->assertSee('Broco 216L Fitting Lampu Gantung E27 (SNI)');
        $response->assertSee('Lampu LED Disko Putar Full Color Rotating E27');
        $response->assertSee('vpr-seal-tape-10m.jpg', false);
        $response->assertSee('IMG_0407.jpg', false);
        $response->assertSee('IMG_0431.jpg', false);
        $response->assertSee('IMG_0461.jpg', false);
        $response->assertSee('Jelajahi');
        $response->assertSee('Special');
        $response->assertSee('Offers');
        $response->assertSee('Klaim Promo Ini');
        $response->assertSee('images/kipas-stand-3d.png', false);
        $response->assertSee('Rp 890.000');
        $response->assertSee('Rp 1.250.000');
        $response->assertSee('YUDINDO25');
        $response->assertSee('id="navbar-product-search"', false);
        $response->assertDontSee('id="shop-search"', false);
        $response->assertDontSee('data-nav-link="beranda"', false);
        $response->assertDontSee('data-nav-link="shop-grid"', false);
        $response->assertDontSee('data-nav-link="rekomendasi"', false);
        $response->assertDontSee('data-nav-link="locations"', false);
        $response->assertSee('Buka Keranjang Belanja');
        $response->assertSee('Hapus Semua');
        $response->assertSee('Yudindo AI Tech Advisor');
        $response->assertSee('Ringkasan Daftar Pesanan');
        $response->assertSee('Rentang Harga');
        $response->assertSee('Rating Pelanggan');
        $response->assertSee('Merek / Brand');
        $response->assertSee('Filter Produk');
        $response->assertSee('Reset Semua Filter');
        $response->assertDontSee('bg-[#EDF4F3]', false);
        $response->assertSee('id="catalog-search-bar"', false);
        $response->assertSee('images/faq-wireframe-ribbon.png', false);
        $response->assertSee('get brandList()', false);
        $response->assertSee('bg-[#16191D]', false);
        $response->assertSee('Kipas Angin Krisbow');
        $response->assertSee('Teknox Baterai AA');
        $response->assertSee('Lampu Philips LED');
        $response->assertDontSee('>Katalog Produk<', false);
        $response->assertDontSee('Pilihan Terbaik Yudindo');
    }

    public function test_shop_route_also_renders_shop_catalog(): void
    {
        $response = $this->get('/shop');

        $response->assertOk();
        $response->assertSee('Semua Kebutuhan');
    }
}
