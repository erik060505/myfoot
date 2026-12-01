
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">
                Detail Pesanan
            </h2>

            <a href="{{ route('orders.index') }}"
                class="text-sm text-gray-600 hover:text-black">
                &larr; Kembali ke Pesanan
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Informasi Pesanan --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <div class="flex flex-col sm:flex-row sm:justify-between gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Nomor Pesanan</p>
                        <h3 class="text-lg font-bold text-gray-900">
                            #{{ $order->id }}
                        </h3>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Status Pesanan</p>

                        @php
                            $status = strtolower($order->order_status);
                        @endphp

                        <span class="inline-block mt-1 px-3 py-1 rounded-full text-sm font-semibold
                            {{ $status === 'paid' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}
                            {{ !in_array($status, ['paid', 'pending', 'cancelled']) ? 'bg-gray-100 text-gray-700' : '' }}">
                            {{ $order->order_status }}
                        </span>
                    </div>
                </div>

                <div class="border-t border-gray-200 mt-5 pt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Tanggal Pesanan</p>
                        <p class="font-medium text-gray-800">
                            {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Total Pembayaran</p>
                        <p class="font-bold text-gray-900">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Daftar Produk --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-5">
                    Produk yang Dibeli
                </h3>

                <div class="space-y-5">
                    @foreach ($order->orderItems as $item)
                        <div class="flex flex-col sm:flex-row gap-4 border-b border-gray-100 pb-5 last:border-0">
                            <div class="w-24 h-24 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                @if ($item->product && $item->product->image)
                                    <img
                                        src="{{ asset('storage/' . $item->product->image) }}"
                                        alt="{{ $item->product->product_name }}"
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">
                                        No Image
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">
                                    {{ $item->product->product_name ?? 'Produk tidak tersedia' }}
                                </h4>

                                <p class="text-sm text-gray-500 mt-1">
                                    Harga satuan:
                                    Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Jumlah: {{ $item->quantity }}
                                </p>
                            </div>

                            <div class="sm:text-right">
                                <p class="text-sm text-gray-500">Subtotal</p>
                                <p class="font-bold text-gray-900">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Total --}}
                <div class="border-t border-gray-200 mt-5 pt-5">
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-gray-700">
                            Total Pesanan
                        </span>

                        <span class="text-xl font-bold text-gray-900">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('orders.index') }}"
                    class="inline-block bg-black text-white px-6 py-3 rounded-lg hover:bg-gray-800 transition">
                    Kembali ke Riwayat Pesanan
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
