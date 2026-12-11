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

<section
    id="produk"
    x-data="productCatalog(@js($productData))"
    @catalog:search.window="applyHeroSearch($event.detail.query)"
    class="relative bg-white py-24 transition-colors duration-300 dark:bg-[#112428] lg:py-28"
>
    <span id="katalog" class="sr-only" aria-hidden="true"></span>

    <div x-data="scrollReveal()" data-reveal-group class="container-editorial">
        <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:items-end">
            <div>
                <p data-reveal class="eyebrow">Katalog terkurasi</p>
                <div data-reveal-mask class="mt-5 pb-2">
                    <h2 class="display-section max-w-xl text-[#112428] dark:text-[#F4F4F1]">Pilihan yang siap Anda bawa pulang.</h2>
                </div>
            </div>
            <div data-reveal class="lg:justify-self-end">
                <p class="max-w-md text-[14px] leading-7 text-[#64748B] dark:text-slate-400">Saring berdasarkan kebutuhan, lalu buka detail untuk melihat spesifikasi, ketersediaan, dan cara menghubungi tim sales kami.</p>
            </div>
        </div>

        <div data-reveal class="mt-12 flex flex-col gap-6 border-y border-[#E2E8F0] dark:border-white/10 py-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap gap-x-7 gap-y-3" aria-label="Filter kategori produk">
                <template x-for="category in categories" :key="category.value">
                    <button
                        type="button"
                        class="text-[10px] font-semibold uppercase tracking-[0.14em] transition"
                        :class="activeCategory === category.value
                            ? 'text-[#0E8A80] underline decoration-[#0E8A80] decoration-2 underline-offset-[10px]'
                            : 'text-[#64748B] dark:text-slate-400 hover:text-[#112428] dark:text-[#F4F4F1]'"
                        @click="activeCategory = category.value"
                        x-text="category.label"
                    ></button>
                </template>
            </div>

            <div class="flex items-center gap-4">
                <label for="product-search" class="sr-only">Cari produk</label>
                <div class="relative border-b border-[#E2E8F0] dark:border-white/10 transition focus-within:border-[#112428]">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center text-[#64748B] dark:text-slate-400" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path></svg>
                    </span>
                    <input
                        id="product-search"
                        type="search"
                        x-model="query"
                        placeholder="Cari produk atau merek"
                        class="w-full bg-transparent py-2 pl-7 pr-1 text-[12px] text-[#112428] dark:text-[#F4F4F1] outline-none placeholder:text-[#64748B] dark:placeholder:text-slate-400 lg:w-[240px]"
                    >
                </div>
                <p class="hidden whitespace-nowrap font-mono text-[9px] uppercase tracking-[0.14em] text-[#64748B] dark:text-slate-400 sm:block" x-text="filteredProducts.length + ' produk'"></p>
            </div>
        </div>

        <div class="mt-12 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
            <template x-for="(product, index) in filteredProducts" :key="product.sku">
                <div data-reveal :style="`--reveal-delay: ${(index % 4) * 90}ms`">
                    <article
                        class="group h-full cursor-pointer rounded-2xl border border-[#E2E8F0] dark:border-white/10 bg-white dark:bg-[#131E24] p-3 transition hover:border-[#CBD5E1] hover:shadow-[0_20px_50px_-35px_rgba(17,36,40,0.4)]"
                        tabindex="0"
                        role="button"
                        @click="open(product)"
                        @keydown.enter="open(product)"
                    >
                        <div class="relative aspect-[4/3] overflow-hidden rounded-xl bg-[#F4F4F1] dark:bg-white/5">
                            <img :src="product.image" :alt="product.name" width="900" height="675" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]" loading="lazy">
                        </div>
                        <div class="px-1 pb-1 pt-5">
                            <p class="font-mono text-[9px] uppercase tracking-[0.14em] text-[#64748B] dark:text-slate-400">
                                <span x-text="product.category_label"></span> <span aria-hidden="true">/</span> <span x-text="product.brand"></span>
                            </p>
                            <h3 class="mt-2 text-[14px] font-semibold leading-6 tracking-[-0.03em] text-[#112428] dark:text-[#F4F4F1]" x-text="product.name"></h3>
                            <div class="mt-4 flex items-end justify-between gap-3">
                                <div>
                                    <p class="text-[13px] font-semibold tracking-[-0.03em] text-[#112428] dark:text-[#F4F4F1]" x-text="formatPrice(product.price)"></p>
                                    <p class="mt-1 text-[10px] text-[#64748B] dark:text-slate-400" x-text="stockLabel(product.stock_status)"></p>
                                </div>
                                <span class="text-[11px] text-[#64748B] dark:text-slate-400 transition group-hover:text-[#0E8A80]" aria-hidden="true">↗</span>
                            </div>
                        </div>
                    </article>
                </div>
            </template>
        </div>

        <div x-cloak x-show="filteredProducts.length === 0" class="mt-12 border-t border-[#E2E8F0] dark:border-white/10 pt-10 text-center">
            <p class="text-sm font-semibold text-[#112428] dark:text-[#F4F4F1]">Belum ada produk yang cocok.</p>
            <p class="mt-2 text-[13px] text-[#64748B] dark:text-slate-400">Coba kata kunci lain atau reset filter untuk melihat seluruh katalog.</p>
            <button type="button" class="mt-5 rounded-full bg-[#18181B] px-5 py-2.5 text-[11px] font-semibold text-white transition hover:bg-[#0E8A80]" @click="activeCategory = 'all'; query = ''">Reset filter</button>
        </div>
    </div>

    <x-product-drawer />
</section>
