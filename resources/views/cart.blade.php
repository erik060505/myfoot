<x-app-layout>
    @php
        $cart = session('cart', []);
        $totalItems = collect($cart)->sum('quantity');
        $totalAmount = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    @endphp

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-neutral-900 mb-6">Keranjang Belanja</h2>

        @if (session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg text-sm text-green-800 bg-green-50 border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 px-4 py-3 rounded-lg text-sm text-red-800 bg-red-50 border border-red-200">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white border border-gray-200 rounded-xl overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="p-4">Produk</th>
                            <th class="p-4">Harga</th>
                            <th class="p-4">Jumlah</th>
                            <th class="p-4">Subtotal</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cart as $id => $item)
                            @php
                                $itemKey = $item['id'] ?? $id;
                                $qty = (int) ($item['quantity'] ?? 1);
                                $price = (int) ($item['price'] ?? 0);
                            @endphp
                            <tr class="border-b border-gray-100">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        @if (!empty($item['image']))
                                            <img src="{{ asset('storage/' . $item['image']) }}"
                                                alt="{{ $item['product_name'] }}"
                                                class="w-14 h-14 object-cover rounded-lg">
                                        @endif
                                        <div>
                                            <strong class="text-neutral-900">{{ $item['product_name'] }}</strong>
                                            @if (!empty($item['brand']))
                                                <div class="text-xs text-gray-500">{{ $item['brand'] }}</div>
                                            @endif
                                            @if (!empty($item['size']))
                                                <div class="text-xs text-gray-500">Ukuran: {{ $item['size'] }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="p-4">Rp{{ number_format($price, 0, ',', '.') }}</td>

                                {{-- Kontrol Quantity (- / +) --}}
                                <td class="p-4">
                                    <div class="inline-flex items-center gap-2">
                                        <form action="{{ route('cart.quantity', $itemKey) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="decrease">
                                            <button type="submit" aria-label="Kurangi jumlah"
                                                class="w-7 h-7 rounded bg-gray-200 hover:bg-gray-300 text-neutral-900 font-bold text-xs flex items-center justify-center">
                                                -
                                            </button>
                                        </form>

                                        <span
                                            class="min-w-[1.5rem] text-center font-semibold">{{ $qty }}</span>

                                        <form action="{{ route('cart.quantity', $itemKey) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="increase">
                                            <button type="submit" aria-label="Tambah jumlah"
                                                class="w-7 h-7 rounded bg-gray-200 hover:bg-gray-300 text-neutral-900 font-bold text-xs flex items-center justify-center">
                                                +
                                            </button>
                                        </form>
                                    </div>
                                </td>

                                <td class="p-4 font-semibold">
                                    Rp{{ number_format($price * $qty, 0, ',', '.') }}
                                </td>

                                {{-- Tombol Hapus Item --}}
                                <td class="p-4">
                                    <form action="{{ route('cart.remove', $itemKey) }}" method="POST"
                                        onsubmit="return confirm('Hapus {{ addslashes($item['product_name']) }} dari keranjang?');"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus item"
                                            class="text-rose-600 hover:text-rose-800 p-1.5 rounded transition">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-500">
                                    Keranjang kamu masih kosong.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-6 h-fit">
                <h3 class="font-bold text-lg text-neutral-900 mb-4">Ringkasan Pesanan</h3>

                <div class="flex justify-between text-sm mb-3">
                    <span class="text-gray-600">Total Item</span>
                    <span class="font-semibold">{{ $totalItems }}</span>
                </div>

                <div class="flex justify-between text-base font-bold border-t border-gray-200 pt-3 mb-5">
                    <span>Total Bayar</span>
                    <span>Rp{{ number_format($totalAmount, 0, ',', '.') }}</span>
                </div>

                <form action="{{ route('checkout.process') }}" method="POST" class="space-y-3">
                    @csrf

                    <h4 class="font-semibold text-sm text-neutral-900">Data Pengiriman</h4>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Nama Lengkap
                        </label>

                        <input type="text" name="customer_name" required value="{{ old('customer_name') }}"
                            placeholder="Nama penerima"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Nomor Telepon
                        </label>

                        <input type="tel" name="customer_phone" required value="{{ old('customer_phone') }}"
                            placeholder="08123456789"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Alamat Pengiriman
                        </label>

                        <textarea name="customer_address" rows="2" required placeholder="Alamat lengkap pengiriman"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">{{ old('customer_address') }}</textarea>
                    </div>

                    <button type="submit" @disabled(empty($cart))
                        class="w-full bg-neutral-900 text-white py-2.5 rounded-md text-sm font-semibold hover:bg-neutral-800 disabled:bg-gray-300 disabled:cursor-not-allowed">

                        Lanjut ke Pembayaran

                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
