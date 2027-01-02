<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Image;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use App\Models\StoreLocation;
use App\Models\User;
use App\Models\WhatsappOrder;
use Database\Seeders\YudindoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_populates_accounts_images_catalog_locations_and_settings(): void
    {
        $this->seed(YudindoSeeder::class);

        $this->assertGreaterThanOrEqual(3, User::query()->count());
        $this->assertDatabaseHas('users', ['email' => 'admin@yudindo.id', 'role' => User::ROLE_ADMIN]);
        $this->assertDatabaseHas('users', ['email' => 'pegawai@yudindo.id', 'role' => User::ROLE_STAFF]);
        $this->assertDatabaseHas('users', ['email' => 'pelanggan@yudindo.id', 'role' => User::ROLE_CUSTOMER]);

        $this->assertGreaterThan(20, Image::query()->count());
        $this->assertGreaterThanOrEqual(6, Category::query()->count());
        $this->assertGreaterThanOrEqual(10, Brand::query()->count());
        $this->assertEquals(34, Product::query()->count());
        $this->assertDatabaseHas('products', ['sku' => 'YUD-ELK-020', 'price' => 2000, 'placement' => 'shop']);
        $this->assertDatabaseHas('products', ['sku' => 'YUD-LMP-028', 'price' => 28000, 'placement' => 'shop']);
        $this->assertGreaterThan(34, ProductVariant::query()->count());
        $this->assertGreaterThanOrEqual(3, StoreLocation::query()->count());
        $this->assertDatabaseHas('store_settings', ['key' => 'brand.name', 'value' => 'Yudindo Elektrik']);
    }

    public function test_database_accounts_authenticate_and_block_customer_or_inactive_accounts(): void
    {
        $this->seed(YudindoSeeder::class);

        $this->post('/login', [
            'email' => 'admin@yudindo.id',
            'password' => 'yudindo2026',
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('yudindo.admin.role', User::ROLE_ADMIN);

        $admin = User::query()->where('email', 'admin@yudindo.id')->firstOrFail();
        $this->assertNotNull($admin->last_login_at);

        $this->post('/logout')->assertRedirect(route('login'));

        // Customer account cannot access admin dashboard.
        $this->from('/login')
            ->post('/login', [
                'email' => 'pelanggan@yudindo.id',
                'password' => 'pelanggan2026',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_upload_list_and_delete_images_in_database(): void
    {
        Storage::fake('public');
        $this->seed(YudindoSeeder::class);

        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $product = Product::query()->firstOrFail();

        $session = [
            'yudindo.admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => User::ROLE_ADMIN,
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];

        $uploadResponse = $this->withSession($session)->post(route('admin.images.store'), [
            'file' => UploadedFile::fake()->image('produk-baru.jpg', 600, 600),
            'title' => 'Foto Produk Baru',
            'alt_text' => 'Foto produk elektronik baru',
            'collection' => 'product',
            'product_id' => $product->id,
            'is_primary' => true,
        ]);

        $uploadResponse->assertCreated();
        $imageId = (int) $uploadResponse->json('image.id');
        $storedPath = (string) $uploadResponse->json('image.path');

        Storage::disk('public')->assertExists($storedPath);
        $this->assertDatabaseHas('images', [
            'id' => $imageId,
            'title' => 'Foto Produk Baru',
            'disk' => 'public',
            'collection' => 'product',
            'imageable_id' => $product->id,
        ]);

        $this->assertSame($imageId, $product->fresh()->primary_image_id);

        $this->withSession($session)
            ->getJson(route('admin.images.index', ['collection' => 'product']))
            ->assertOk()
            ->assertJsonFragment(['id' => $imageId, 'title' => 'Foto Produk Baru']);

        $this->withSession($session)
            ->deleteJson(route('admin.images.destroy', ['image' => $imageId]))
            ->assertOk();

        $this->assertDatabaseMissing('images', ['id' => $imageId]);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_admin_can_manage_accounts_in_database_while_staff_is_forbidden(): void
    {
        $this->seed(YudindoSeeder::class);

        $adminSession = [
            'yudindo.admin' => [
                'name' => 'Admin Yudindo',
                'email' => 'admin@yudindo.id',
                'role' => User::ROLE_ADMIN,
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];

        $staffSession = [
            'yudindo.admin' => [
                'name' => 'Pegawai Yudindo',
                'email' => 'pegawai@yudindo.id',
                'role' => User::ROLE_STAFF,
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];

        $this->withSession($staffSession)
            ->getJson(route('admin.accounts.index'))
            ->assertForbidden();

        $createResponse = $this->withSession($adminSession)
            ->postJson(route('admin.accounts.store'), [
                'name' => 'Budi Kasir',
                'email' => 'budi@yudindo.id',
                'role' => User::ROLE_STAFF,
                'phone' => '081299998888',
                'password' => 'rahasia123',
            ]);

        $createResponse->assertCreated();
        $userId = (int) $createResponse->json('account.id');

        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'email' => 'budi@yudindo.id',
            'role' => User::ROLE_STAFF,
        ]);

        $this->withSession($adminSession)
            ->deleteJson(route('admin.accounts.destroy', ['user' => $userId]))
            ->assertOk();

        $this->assertDatabaseMissing('users', ['id' => $userId]);

        // Admin cannot delete their own active account or the sole remaining admin.
        $admin = User::query()->where('email', 'admin@yudindo.id')->firstOrFail();

        $this->withSession($adminSession)
            ->deleteJson(route('admin.accounts.destroy', ['user' => $admin->id]))
            ->assertUnprocessable();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_orders_reviews_and_inquiries_persist_to_database_and_pages_render(): void
    {
        $this->seed(YudindoSeeder::class);

        $orderResponse = $this->postJson(route('checkout.whatsapp.store'), [
            'items' => [
                [
                    'name' => 'Kipas Angin Krisbow',
                    'sku' => 'FAN-KRB-001',
                    'price' => 450000,
                    'qty' => 2,
                    'withInstallation' => false,
                ],
            ],
            'total' => 900000,
            'customer' => 'Made Surya',
            'source' => 'shop_cart',
        ]);

        $orderResponse->assertCreated();
        $orderCode = (string) $orderResponse->json('order.id');

        $this->assertDatabaseHas('whatsapp_orders', [
            'order_code' => $orderCode,
            'customer_name' => 'Made Surya',
            'total_amount' => 900000,
        ]);
        $this->assertDatabaseHas('whatsapp_order_items', [
            'sku' => 'FAN-KRB-001',
            'qty' => 2,
        ]);

        $product = Product::query()->where('sku', 'FAN-KRB-001')->firstOrFail();

        $reviewResponse = $this->postJson(route('reviews.store'), [
            'product_id' => $product->id,
            'product' => $product->name,
            'customer' => 'Ni Luh Sari',
            'rating' => 5,
            'comment' => 'Kipas anginnya kencang, senyap, dan pengiriman cepat.',
        ]);

        $reviewResponse->assertCreated();
        $this->assertDatabaseHas('product_reviews', [
            'product_id' => $product->id,
            'customer_name' => 'Ni Luh Sari',
            'rating' => 5,
        ]);

        $this->from('/')->post(route('inquiries.store'), [
            'name' => 'Ketut Dharma',
            'company' => 'Hotel Bali Indah',
            'email' => 'ketut@baliindah.test',
            'phone' => '081337001122',
            'message' => 'Kami membutuhkan penawaran pengadaan 25 unit lampu LED dan kipas angin.',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('inquiries', [
            'email' => 'ketut@baliindah.test',
            'company' => 'Hotel Bali Indah',
            'status' => 'new',
        ]);

        $this->get('/')->assertOk()->assertSee('Kipas Angin Krisbow');
        $this->get('/belanja')->assertOk()->assertSee('Miyako Magic Com Rice Cooker Batik 1.8L');
        $this->assertSame(1, WhatsappOrder::query()->where('order_code', $orderCode)->count());
        $this->assertSame(1, ProductReview::query()->where('customer_name', 'Ni Luh Sari')->count());
        $this->assertSame(1, Inquiry::query()->where('email', 'ketut@baliindah.test')->count());
    }

    public function test_admin_can_persist_categories_brands_and_store_settings_to_database(): void
    {
        $session = [
            'yudindo.admin' => [
                'name' => 'Admin Yudindo',
                'email' => 'admin@yudindo.id',
                'role' => User::ROLE_ADMIN,
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];

        $catCreate = $this->withSession($session)
            ->postJson('/dashboard/categories', [
                'name' => 'Smart Home',
                'description' => 'Perangkat otomasi rumah tangga.',
            ])
            ->assertCreated();

        $catId = (int) $catCreate->json('category.id');
        $this->assertDatabaseHas('categories', ['id' => $catId, 'name' => 'Smart Home']);

        $this->withSession($session)
            ->patchJson("/dashboard/categories/{$catId}", [
                'name' => 'Smart Home IoT',
                'description' => 'Perangkat pintar Wi-Fi.',
            ])
            ->assertOk();
        $this->assertDatabaseHas('categories', ['id' => $catId, 'name' => 'Smart Home IoT']);

        $this->withSession($session)
            ->deleteJson("/dashboard/categories/{$catId}")
            ->assertOk();
        $this->assertDatabaseMissing('categories', ['id' => $catId]);

        $brandCreate = $this->withSession($session)
            ->postJson('/dashboard/brands', [
                'name' => 'Panasonic',
                'warranty' => 'Garansi Resmi Panasonic 2 Tahun',
            ])
            ->assertCreated();

        $brandId = (int) $brandCreate->json('brand.id');
        $this->assertDatabaseHas('brands', ['id' => $brandId, 'name' => 'Panasonic']);

        $this->withSession($session)
            ->patchJson("/dashboard/brands/{$brandId}", [
                'name' => 'Panasonic ID',
                'warranty' => 'Garansi 3 Tahun',
            ])
            ->assertOk();
        $this->assertDatabaseHas('brands', ['id' => $brandId, 'name' => 'Panasonic ID']);

        $this->withSession($session)
            ->deleteJson("/dashboard/brands/{$brandId}")
            ->assertOk();
        $this->assertDatabaseMissing('brands', ['id' => $brandId]);

        $this->withSession($session)
            ->patchJson('/dashboard/settings', [
                'storeName' => 'Yudindo Elektrik Pedungan Utama',
                'hours' => '15.00–22.00 WITA',
                'address' => 'Jl. Pulau Belitung No.10X, Denpasar',
                'whatsapp' => '082115668611',
                'email' => 'cs@yudindoelektrik.co.id',
            ])
            ->assertOk();

        $this->assertDatabaseHas('store_settings', ['key' => 'store.name', 'value' => 'Yudindo Elektrik Pedungan Utama']);
        $this->assertDatabaseHas('store_settings', ['key' => 'store.email', 'value' => 'cs@yudindoelektrik.co.id']);
    }

    public function test_audit_log_records_admin_and_staff_mutations_and_restricts_viewer_to_admin(): void
    {
        $this->seed(YudindoSeeder::class);

        $adminSession = [
            'yudindo.admin' => [
                'name' => 'Admin Yudindo',
                'email' => 'admin@yudindo.id',
                'role' => User::ROLE_ADMIN,
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];
        $staffSession = [
            'yudindo.admin' => [
                'name' => 'Pegawai Yudindo',
                'email' => 'pegawai@yudindo.id',
                'role' => User::ROLE_STAFF,
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];

        $product = Product::query()->firstOrFail();

        // Staff adjusts product stock -> recorded in audit_logs with actor_role = pegawai.
        $this->withSession($staffSession)
            ->patchJson(route('admin.products.stock', ['product' => $product->id]), ['delta' => 2])
            ->assertOk();

        // Admin creates a category -> recorded in audit_logs with actor_role = admin.
        $this->withSession($adminSession)
            ->postJson(route('admin.categories.store'), ['name' => 'Audit Test Cat', 'description' => 'Desc'])
            ->assertCreated();

        $this->assertDatabaseHas('audit_logs', [
            'actor_name' => 'Pegawai Yudindo',
            'actor_role' => 'pegawai',
            'action' => 'product.stock_adjusted',
            'target_type' => 'Produk',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_name' => 'Admin Yudindo',
            'actor_role' => 'admin',
            'action' => 'category.created',
            'target_type' => 'Kategori',
        ]);

        // Staff is forbidden from viewing audit logs endpoint.
        $this->withSession($staffSession)
            ->getJson(route('admin.audit-logs.index'))
            ->assertForbidden();

        // Admin can view audit logs JSON and dashboard menu.
        $this->withSession($adminSession)
            ->getJson(route('admin.audit-logs.index'))
            ->assertOk()
            ->assertJsonFragment(['action' => 'product.stock_adjusted'])
            ->assertJsonFragment(['action' => 'category.created']);

        $this->withSession($adminSession)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Audit Log Aktivitas');
    }
}
