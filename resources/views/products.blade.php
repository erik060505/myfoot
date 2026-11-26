<x-app-layout>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-neutral-900 mb-5">Katalog Produk</h2>

        @if (session('success'))
            <div class="mb-5 px-4 py-3 rounded-lg text-sm text-green-800 bg-green-50 border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 px-4 py-3 rounded-lg text-sm text-red-800 bg-red-50 border border-red-200">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <input type="text"
                   id="search-input"
                   placeholder="Cari nama atau brand sepatu..."
                   onkeyup="filterProducts()"
                   class="w-full sm:w-72 px-4 py-2.5 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-neutral-900">

            <div class="flex flex-wrap gap-2">
                @foreach (['All' => 'Semua', 'Sneakers' => 'Sneakers', 'Casual' => 'Casual', 'Running' => 'Running'] as $key => $label)
                    <button type="button"
                            data-category="{{ $key }}"
                            onclick="setCategory('{{ $key }}', this)"
                            class="btn-filter px-4 py-2 rounded-full text-xs font-medium border {{ $key === 'All' ? 'bg-neutral-900 text-white border-neutral-900' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div id="customer-product-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse ($products as $product)
                <div class="product-card bg-white border border-gray-200 rounded-xl p-4 flex flex-col"
                     data-name="{{ strtolower($product->product_name) }}"
                     data-brand="{{ strtolower($product->brand) }}"
                     data-category="{{ strtolower($product->category->category_name ?? '') }}">

                    <div class="w-full h-44 bg-gray-50 rounded-lg flex items-center justify-center mb-4 overflow-hidden">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->product_name }}"
                                 loading="lazy"
                                 class="w-full h-full object-contain">
                        @else
                            <i class="fa-solid fa-shoe-prints text-4xl text-gray-400"></i>
                        @endif
                    </div>

                    <p class="text-xs text-gray-500 uppercase mb-1">{{ $product->brand }}</p>
                    <h3 class="font-semibold text-neutral-900 text-base mb-1">{{ $product->product_name }}</h3>
                    <p class="font-bold text-neutral-900 mb-1">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </p>
                    <p class="text-xs font-semibold mb-1 {{ $product->stock_quantity > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                        {{ $product->stock_quantity > 0 ? 'Stok Tersedia: ' . $product->stock_quantity : 'Stok Habis' }}
                    </p>
                    <p class="text-xs text-gray-500 mb-3">Ukuran: {{ $product->size }}</p>

                    @if ($product->stock_quantity > 0)
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit"
                                    class="w-full bg-neutral-900 text-white py-2.5 rounded-md text-xs font-semibold hover:bg-neutral-800">
                                <i class="fa-solid fa-plus mr-1"></i> Tambah ke Keranjang
                            </button>
                        </form>
                    @else
                        <button type="button" disabled
                                class="mt-auto w-full bg-gray-300 text-gray-600 py-2.5 rounded-md text-xs font-semibold cursor-not-allowed">
                            Stok Habis
                        </button>
                    @endif
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    <i class="fa-solid fa-box-open text-4xl mb-3"></i>
                    <h3 class="text-neutral-900 font-semibold mb-1">Produk Belum Tersedia</h3>
                    <p class="text-sm">Produk yang ditambahkan admin akan muncul di sini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $products->links('vendor.pagination.custom') }}
        </div>
    </div>

    <script>
        let selectedCategory = 'All';

        function setCategory(category, buttonEl) {
            selectedCategory = category;
            document.querySelectorAll('.btn-filter').forEach(btn => {
                btn.classList.remove('bg-neutral-900', 'text-white', 'border-neutral-900');
                btn.classList.add('bg-white', 'text-gray-700', 'border-gray-300');
            });
            buttonEl.classList.remove('bg-white', 'text-gray-700', 'border-gray-300');
            buttonEl.classList.add('bg-neutral-900', 'text-white', 'border-neutral-900');
            filterProducts();
        }

        function filterProducts() {
            const searchQuery = (document.getElementById('search-input')?.value || '').toLowerCase().trim();
            const container = document.getElementById('customer-product-grid');
            const cards = container.querySelectorAll('.product-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const name = card.dataset.name || '';
                const brand = card.dataset.brand || '';
                const category = card.dataset.category || '';

                const matchesSearch = name.includes(searchQuery) || brand.includes(searchQuery);
                const matchesCategory = selectedCategory === 'All' || category === selectedCategory.toLowerCase();
                const isVisible = matchesSearch && matchesCategory;

                card.style.display = isVisible ? '' : 'none';
                if (isVisible) visibleCount++;
            });

            let emptyMessage = container.querySelector('.no-filter-results');
            if (visibleCount === 0) {
                if (!emptyMessage) {
                    emptyMessage = document.createElement('div');
                    emptyMessage.className = 'no-filter-results col-span-full text-center py-9 text-gray-500';
                    emptyMessage.textContent = 'Produk tidak ditemukan. Coba kata kunci lain.';
                    container.appendChild(emptyMessage);
                }
                emptyMessage.style.display = '';
            } else if (emptyMessage) {
                emptyMessage.style.display = 'none';
            }
        }
    </script>
</x-app-layout>