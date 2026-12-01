
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-neutral-900">
                    Riwayat Pesanan
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola dan pantau pesanan MYFOOT kamu.
                </p>
            </div>

            <a href="{{ route('home') }}"
                class="text-sm font-semibold text-neutral-700 hover:text-black">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                Kembali Belanja
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Daftar Pesanan --}}
            <div class="space-y-5">

                @forelse ($orders as $order)

                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

                        {{-- Header Pesanan --}}
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 border-b border-gray-100">

                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider">
                                    Nomor Pesanan
                                </p>

                                <h3 class="font-bold text-neutral-900 mt-1">
                                    #{{ $order->id }}
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y, H:i') }}
                                </p>
                            </div>

                            {{-- Status --}}
                            @php
                                $status = strtolower($order->order_status);
                            @endphp

                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold
                                {{ $status == 'paid' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $status == 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $status == 'processing' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $status == 'shipped' ? 'bg-purple-100 text-purple-700' : '' }}
                                {{ $status == 'cancelled' ? 'bg-red-100 text-red-700' : '' }}
                                {{ !in_array($status, ['paid', 'pending', 'processing', 'shipped', 'cancelled']) ? 'bg-gray-100 text-gray-700' : '' }}">

                                {{ ucfirst($order->order_status) }}
                            </span>
                        </div>

                        {{-- Detail Produk --}}
                        <div class="p-5 space-y-4">

                            @foreach ($order->orderItems as $item)

                                <div class="flex items-center gap-4">

                                    @if ($item->product && $item->product->image)
                                        <img
                                            src="{{ asset('storage/' . $item->product->image) }}"
                                            alt="{{ $item->product->product_name }}"
                                            class="w-16 h-16 object-cover rounded-lg border border-gray-200">
                                    @else
                                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <i class="fa-solid fa-shoe-prints text-gray-400 text-xl"></i>
                                        </div>
                                    @endif

                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-semibold text-sm text-neutral-900">
                                            {{ $item->product->product_name ?? 'Produk tidak tersedia' }}
                                        </h4>

                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $item->quantity }} x
                                            Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <div class="text-sm font-semibold text-neutral-900">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </div>

                                </div>

                            @endforeach

                        </div>

                        {{-- Footer Pesanan --}}
                        <div class="bg-gray-50 border-t border-gray-100 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                            <div>
                                <p class="text-xs text-gray-500">
                                    Total Pembayaran
                                </p>

                                <p class="text-lg font-bold text-neutral-900 mt-1">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </p>
                            </div>

                            <a href="{{ route('orders.show', $order->id) }}"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-neutral-900 text-white rounded-lg text-sm font-semibold hover:bg-neutral-700 transition">
                                Lihat Detail
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>

                        </div>

                    </div>

                @empty

                    {{-- Jika belum ada pesanan --}}
                    <div class="bg-white border border-gray-200 rounded-xl p-12 text-center">

                        <div class="w-20 h-20 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-5">
                            <i class="fa-solid fa-box-open text-3xl text-gray-400"></i>
                        </div>

                        <h3 class="text-lg font-bold text-neutral-900">
                            Belum Ada Pesanan
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Kamu belum memiliki riwayat pesanan.
                        </p>

                        <a href="{{ route('home') }}"
                            class="inline-flex mt-6 px-6 py-3 bg-neutral-900 text-white rounded-lg text-sm font-semibold hover:bg-neutral-700 transition">
                            Mulai Belanja
                        </a>

                    </div>

                @endforelse

            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $orders->links('vendor.pagination.custom') }}
            </div>

        </div>
    </div>
</x-app-layout>
