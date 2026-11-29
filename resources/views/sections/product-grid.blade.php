@php
    $productData = collect($products)->map(fn ($product): array => [
        'sku' => $product->sku,
        'name' => $product->name,
        'slug' => $product->slug,
        'category' => $product->category,
        'category_label' => $product->category_label,
        'brand' => $product->brand,
        'price' => $product->price,
        'description' => $product->description,
        'specs' => $product->specs ?? [],
        'stock_status' => $product->stock_status,
        'stock_note' => $product->stock_note,
        'image' => $product->image,
    ])->values();
@endphp

<section id="produk" x-data="productCatalog(@js($productData))" class="relative bg-[#FAFAF8] pb-32 pt-24 lg:pb-40 lg:pt-32">
    <x-curved-divider fill="#171717" position="bottom" />

    <div class="container-editorial">
        <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:items-end">
            <div>
                <p class="eyebrow">Produk pilihan</p>
                <h2 class="display-section mt-5 max-w-xl text-[#171717]">Katalog yang sengaja dibuat ringkas.</h2>
            </div>
            <div class="lg:justify-self-end">
                <p class="max-w-md text-[14px] leading-7 text-[#737373]">Filter berdasarkan kebutuhan. Buka detail untuk melihat spesifikasi, ketersediaan, dan cara menghubungi concierge kami.</p>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-6 border-y border-[#E5E5E5] py-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap gap-x-7 gap-y-3" aria-label="Filter kategori produk">
                <template x-for="category in categories" :key="category.value">
                    <button
                        type="button"
                        class="text-[10px] font-medium uppercase tracking-[0.14em] transition"
                        :class="activeCategory === category.value
                            ? 'text-[#171717] underline decoration-[#9A7B5C] decoration-1 underline-offset-[10px]'
                            : 'text-[#767676] hover:text-[#171717]'"
                        @click="activeCategory = category.value"
                        x-text="category.label"
                    ></button>
                </template>
            </div>

            <div class="flex items-center gap-4">
                <label for="product-search" class="sr-only">Cari produk</label>
                <div class="relative border-b border-[#E5E5E5] transition focus-within:border-[#171717]">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center text-[#767676]" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path></svg>
                    </span>
                    <input
                        id="product-search"
                        type="search"
                        x-model="query"
                        placeholder="Cari produk atau merek"
                        class="w-full bg-transparent py-2 pl-7 pr-1 text-[12px] text-[#171717] outline-none placeholder:text-[#767676] lg:w-[240px]"
                    >
                </div>
                <p class="hidden whitespace-nowrap font-mono text-[9px] uppercase tracking-[0.14em] text-[#767676] sm:block" x-text="filteredProducts.length + ' produk'"></p>
            </div>
        </div>

        <div class="mt-12 grid gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-4">
            <template x-for="product in filteredProducts" :key="product.sku">
                <article
                    class="group cursor-pointer"
                    tabindex="0"
                    role="button"
                    @click="open(product)"
                    @keydown.enter="open(product)"
                >
                    <div class="relative aspect-[4/3] overflow-hidden rounded-md bg-[#F5F5F5]">
                        <img :src="product.image" :alt="product.name" width="900" height="675" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]" loading="lazy">
                    </div>
                    <div class="pt-5">
                        <p class="font-mono text-[9px] uppercase tracking-[0.16em] text-[#767676]">
                            <span x-text="product.category_label"></span> <span aria-hidden="true">/</span> <span x-text="product.brand"></span>
                        </p>
                        <h3 class="mt-2 text-[15px] font-medium leading-6 tracking-[-0.03em] text-[#171717]" x-text="product.name"></h3>
                        <div class="mt-4 flex items-end justify-between gap-3">
                            <div>
                                <p class="text-[14px] font-medium tracking-[-0.03em] text-[#171717]" x-text="formatPrice(product.price)"></p>
                                <p class="mt-1 text-[10px] text-[#767676]" x-text="stockLabel(product.stock_status)"></p>
                            </div>
                            <span class="text-[11px] text-[#767676] transition group-hover:text-[#171717]" aria-hidden="true">↗</span>
                        </div>
                    </div>
                </article>
            </template>
        </div>

        <div x-cloak x-show="filteredProducts.length === 0" class="mt-12 border-t border-[#E5E5E5] pt-10 text-center">
            <p class="text-sm font-medium text-[#171717]">Belum ada produk yang cocok.</p>
            <p class="mt-2 text-[13px] text-[#737373]">Coba kata kunci lain atau reset filter untuk melihat seluruh katalog.</p>
            <button type="button" class="mt-5 border-b border-[#171717] pb-1 text-[11px] font-medium text-[#171717] transition hover:border-[#9A7B5C]" @click="activeCategory = 'all'; query = ''">Reset filter</button>
        </div>
    </div>

    <x-product-drawer />
</section>
