<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class LegalController extends Controller
{
    /**
     * Display the Privacy Policy page.
     */
    public function privacy(): View
    {
        return view('pages.legal', [
            'activeDoc' => 'privacy',
            'pageTitle' => 'Kebijakan Privasi — Yudindo Elektrik',
            'metaDescription' => 'Kebijakan privasi Yudindo Elektrik mengenai pengumpulan, penggunaan, dan perlindungan data pribadi pelanggan serta transaksi pembayaran Midtrans.',
            'eyebrowId' => 'Dokumen Legal · Privasi',
            'eyebrowEn' => 'Legal Document · Privacy',
            'headingId' => 'Kebijakan ',
            'headingEn' => 'Privacy ',
            'headingAccentId' => 'Privasi.',
            'headingAccentEn' => 'Policy.',
            'introId' => 'Yudindo Elektrik menghargai privasi setiap pelanggan. Dokumen ini menjelaskan data apa yang kami kumpulkan, bagaimana kami memprosesnya untuk pemesanan dan pembayaran, serta kendali penuh Anda atas data pribadi Anda.',
            'introEn' => 'Yudindo Elektrik respects your privacy. This policy explains what information we collect, how we use it to fulfill orders and payments, and your rights over your personal data.',
            'sections' => [
                [
                    'num' => '01',
                    'title_id' => 'Data yang Kami Kumpulkan',
                    'title_en' => 'Information We Collect',
                    'body_id' => 'Saat Anda mendaftar akun, melakukan pemesanan, atau menghubungi tim kami, kami mengumpulkan data yang diperlukan saja: nama lengkap, alamat email, nomor telepon/WhatsApp, alamat serta titik pengiriman, dan rincian produk yang dipesan.',
                    'body_en' => 'When you create an account, place an order, or contact support, we only collect what is necessary: your name, email address, phone/WhatsApp number, shipping address and coordinates, and ordered product details.',
                ],
                [
                    'num' => '02',
                    'title_id' => 'Keamanan Pembayaran via Midtrans',
                    'title_en' => 'Payment Security via Midtrans',
                    'body_id' => 'Seluruh transaksi pembayaran online (QRIS, Virtual Account, e-Wallet, dan kartu) diproses melalui gateway pembayaran berlisensi Midtrans dengan enkripsi standar industri (PCI-DSS). Yudindo Elektrik tidak pernah menyimpan nomor kartu penuh, CVV, maupun PIN perbankan Anda di server kami.',
                    'body_en' => 'All online payments (QRIS, Virtual Account, e-Wallets, and cards) are processed through the licensed Midtrans payment gateway using PCI-DSS encrypted channels. Yudindo Elektrik never stores full card numbers, CVV codes, or banking PINs on our servers.',
                ],
                [
                    'num' => '03',
                    'title_id' => 'Penggunaan & Perlindungan Data',
                    'title_en' => 'How We Use & Protect Data',
                    'body_id' => 'Data pelanggan digunakan semata-mata untuk memproses pesanan, mengirim notifikasi status & invoice resmi, mengatur pengiriman atau jadwal instalasi teknisi, serta layanan garansi purna jual. Kami tidak menjual atau menyewakan data pribadi Anda kepada pihak ketiga mana pun.',
                    'body_en' => 'Customer data is used strictly to fulfill orders, send status updates and official invoices, coordinate delivery or technician installation, and provide warranty support. We never sell or rent your personal information to third parties.',
                ],
                [
                    'num' => '04',
                    'title_id' => 'Hak Akses, Pembaruan & Penghapusan Data',
                    'title_en' => 'Access, Correction & Deletion Rights',
                    'body_id' => 'Anda dapat memperbarui profil, alamat pengiriman, dan kata sandi kapan saja melalui halaman Akun. Untuk permintaan penghapusan akun atau pertanyaan terkait privasi, hubungi tim Yudindo Elektrik melalui WhatsApp resmi kami.',
                    'body_en' => 'You can update your profile, shipping address, and password anytime from your Account page. To request account deletion or ask privacy questions, please reach out to Yudindo Elektrik via our official WhatsApp channel.',
                ],
            ],
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
            'whatsappDisplay' => config('yudindo.brand.whatsapp_display', '082115668611'),
        ]);
    }

    /**
     * Display the Terms & Conditions page.
     */
    public function terms(): View
    {
        return view('pages.legal', [
            'activeDoc' => 'terms',
            'pageTitle' => 'Syarat & Ketentuan — Yudindo Elektrik',
            'metaDescription' => 'Syarat dan ketentuan berbelanja, pembayaran online Midtrans, pengiriman, dan pembatalan pesanan di Yudindo Elektrik Pedungan, Denpasar Selatan.',
            'eyebrowId' => 'Dokumen Legal · Ketentuan Layanan',
            'eyebrowEn' => 'Legal Document · Terms of Service',
            'headingId' => 'Syarat & ',
            'headingEn' => 'Terms & ',
            'headingAccentId' => 'Ketentuan.',
            'headingAccentEn' => 'Conditions.',
            'introId' => 'Dengan mengakses situs web dan melakukan transaksi di Yudindo Elektrik, Anda menyetujui ketentuan transaksi berikut demi kenyamanan dan transparansi bersama.',
            'introEn' => 'By browsing our website and placing an order with Yudindo Elektrik, you agree to the following terms designed for clear and fair transactions.',
            'sections' => [
                [
                    'num' => '01',
                    'title_id' => 'Harga, Ketersediaan Stok & Pesanan',
                    'title_en' => 'Pricing, Real-Time Stock & Orders',
                    'body_id' => 'Seluruh harga tercantum dalam mata uang Rupiah (IDR) dan dapat berubah sewaktu-waktu tanpa pemberitahuan sebelumnya untuk pesanan yang belum dibayar. Ketersediaan stok ditampilkan secara real-time berdasarkan persediaan gerai Pedungan, Denpasar Selatan.',
                    'body_en' => 'All prices are listed in Indonesian Rupiah (IDR) and may change prior to completed checkout. Stock levels are displayed in real time based on our Pedungan, South Denpasar store inventory.',
                ],
                [
                    'num' => '02',
                    'title_id' => 'Pembayaran & Penerbitan Invoice',
                    'title_en' => 'Payments & Official Invoices',
                    'body_id' => 'Pembayaran dapat dilakukan secara online melalui Midtrans (QRIS, Virtual Account, GoPay, Kartu) atau melalui konfirmasi WhatsApp resmi. Invoice resmi siap cetak hanya diterbitkan untuk transaksi dengan status pembayaran yang telah berhasil terverifikasi.',
                    'body_en' => 'Payments can be made online via Midtrans (QRIS, Virtual Account, GoPay, Cards) or confirmed via official WhatsApp. Printable official invoices are issued exclusively for orders with verified successful payments.',
                ],
                [
                    'num' => '03',
                    'title_id' => 'Pengiriman & Jasa Instalasi',
                    'title_en' => 'Delivery & Installation Service',
                    'body_id' => 'Pengiriman same-day tersedia untuk wilayah Denpasar dan sekitarnya pada jam operasional gerai (Senin–Rabu & Jumat–Minggu, 16.00–23.00 WITA; Kamis tutup). Pengiriman luar kota menggunakan ekspedisi terpercaya dengan nomor resi yang dapat dipantau pada halaman Lacak Pesanan.',
                    'body_en' => 'Same-day delivery is available across Denpasar during operating hours (Mon–Wed & Fri–Sun, 16:00–23:00 WITA; closed Thursdays). Out-of-city orders ship via trusted couriers with tracking numbers available on our Order Tracker page.',
                ],
                [
                    'num' => '04',
                    'title_id' => 'Pembatalan Pesanan',
                    'title_en' => 'Order Cancellation',
                    'body_id' => 'Pesanan yang masih berstatus Menunggu Pembayaran dapat dibatalkan langsung dari halaman Pesanan Saya atau otomatis kedaluwarsa saat batas waktu pembayaran Midtrans habis. Pesanan yang telah dibayar dan sedang diproses hanya dapat dibatalkan melalui konfirmasi admin sebelum unit diserahkan ke kurir.',
                    'body_en' => 'Orders still awaiting payment can be cancelled directly from My Orders or automatically expire when the Midtrans payment window closes. Paid orders already in processing require admin confirmation before handover to the courier.',
                ],
            ],
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
            'whatsappDisplay' => config('yudindo.brand.whatsapp_display', '082115668611'),
        ]);
    }

    /**
     * Display the Warranty & Return Policy page.
     */
    public function warranty(): View
    {
        return view('pages.legal', [
            'activeDoc' => 'warranty',
            'pageTitle' => 'Kebijakan Garansi & Pengembalian — Yudindo Elektrik',
            'metaDescription' => 'Panduan lengkap garansi resmi pabrikan, garansi toko tukar baru, dan prosedur pengembalian barang di Yudindo Elektrik.',
            'eyebrowId' => 'Dokumen Legal · Purna Jual',
            'eyebrowEn' => 'Legal Document · After-Sales',
            'headingId' => 'Jaminan Garansi & ',
            'headingEn' => 'Warranty & ',
            'headingAccentId' => 'Pengembalian.',
            'headingAccentEn' => 'Returns.',
            'introId' => 'Setiap perangkat yang dibeli di Yudindo Elektrik dijamin keasliannya serta dilengkapi dukungan garansi resmi pabrikan dan garansi toko agar Anda berbelanja tanpa rasa khawatir.',
            'introEn' => 'Every unit purchased from Yudindo Elektrik is guaranteed authentic and backed by official manufacturer warranty plus our store after-sales support.',
            'sections' => [
                [
                    'num' => '01',
                    'title_id' => 'Cakupan Garansi Resmi & Garansi Toko',
                    'title_en' => 'Official & Store Warranty Coverage',
                    'body_id' => 'Produk bermerek (Krisbow, Philips, Miyako, MEGAMAN, Blackfoot, Matrix, dll.) dilindungi garansi resmi pabrikan sesuai kartu garansi masing-masing unit. Selain itu, kami memberikan pengecekan fungsi unit sebelum pengiriman serta garansi tukar baru gerai untuk cacat pabrik sesuai ketentuan masing-masing produk.',
                    'body_en' => 'Branded products (Krisbow, Philips, Miyako, MEGAMAN, Blackfoot, Matrix, etc.) carry official manufacturer warranties per each unit card. We also perform pre-shipment quality checks and offer store replacement for factory defects.',
                ],
                [
                    'num' => '02',
                    'title_id' => 'Syarat Pengajuan Retur & Tukar Baru (7 Hari)',
                    'title_en' => '7-Day Return & Replacement Eligibility',
                    'body_id' => 'Pengajuan retur atau tukar unit baru diterima maksimal 7 hari kalender sejak barang diterima apabila terdapat cacat produksi, unit tidak menyala, atau barang yang dikirim tidak sesuai pesanan. Wajib menyertakan video unboxing utuh tanpa jeda, kelengkapan dus/aksesori asli, serta Invoice resmi Yudindo Elektrik.',
                    'body_en' => 'Return or replacement requests are accepted within 7 calendar days of delivery for manufacturing defects, dead-on-arrival units, or incorrect items shipped. Please provide an unedited unboxing video, complete original packaging/accessories, and your official Yudindo Elektrik invoice.',
                ],
                [
                    'num' => '03',
                    'title_id' => 'Pengecualian Garansi',
                    'title_en' => 'Warranty Exclusions',
                    'body_id' => 'Garansi tidak berlaku untuk kerusakan akibat kesalahan penggunaan, tegangan listrik tidak stabil di luar spesifikasi, terkena cairan, benturan/jatuh, atau segel/unit yang telah dibongkar di luar service center resmi maupun teknisi Yudindo Elektrik.',
                    'body_en' => 'Warranty does not cover damage caused by misuse, out-of-spec power surges, liquid exposure, physical drops/impacts, or units opened/repaired outside official service centers or Yudindo Elektrik technicians.',
                ],
                [
                    'num' => '04',
                    'title_id' => 'Prosedur Klaim Cepat',
                    'title_en' => 'Fast Claim Process',
                    'body_id' => 'Hubungi WhatsApp resmi kami dengan menyertakan nomor Order ID / Invoice dan foto/video kendala unit, atau bawa langsung unit beserta bukti pembelian ke gerai Jl. Pulau Belitung, Pedungan, Denpasar Selatan untuk penanganan prioritas.',
                    'body_en' => 'Message our official WhatsApp with your Order ID / Invoice and photo/video of the issue, or bring the unit with proof of purchase directly to our store at Jl. Pulau Belitung, Pedungan, South Denpasar for priority assistance.',
                ],
            ],
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
            'whatsappDisplay' => config('yudindo.brand.whatsapp_display', '082115668611'),
        ]);
    }
}
