<x-app-layout>
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-gray-200 rounded-xl p-8 md:p-12 mb-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex-1">
                <h1 class="text-3xl md:text-4xl font-bold text-neutral-900 leading-tight mb-4">
                    Sistem Informasi Penjualan Sepatu E-Commerce
                </h1>
                <p class="text-gray-600 text-base mb-6">
                    Integrasi langsung dengan manajemen inventaris real-time untuk kemudahan belanja sepatu original berkualitas.
                </p>
                <a href="{{ route('products') }}"
                   class="inline-block bg-neutral-900 text-white px-6 py-3 rounded-md font-semibold text-sm hover:bg-neutral-800">
                    Shop Now
                </a>
            </div>

            <div class="flex-1 flex justify-center w-full">
                <div class="w-full max-w-sm h-60 bg-gray-100 border-2 border-dashed border-gray-300 rounded-xl flex flex-col items-center justify-center text-gray-500">
                    <i class="fa-solid fa-shoe-prints text-5xl mb-3"></i>
                    <span class="font-semibold text-sm">Featured Sneaker</span>
                </div>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-neutral-900 mb-5">Produk Unggulan</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($featuredProducts as $product)
                <div class="bg-white border border-gray-200 rounded-xl p-4 flex flex-col">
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
                    <p class="text-xs font-semibold mb-4 {{ $product->stock_quantity > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                        {{ $product->stock_quantity > 0 ? 'Stok Tersedia: ' . $product->stock_quantity : 'Stok Habis' }}
                    </p>

                    <a href="{{ route('products') }}"
                       class="mt-auto text-center w-full bg-neutral-900 text-white py-2.5 rounded-md text-xs font-semibold hover:bg-neutral-800">
                        Lihat di Katalog
                    </a>
                </div>
            @empty
                <p class="text-gray-500 col-span-full">Belum ada produk yang tersedia.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>