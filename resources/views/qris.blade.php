{{-- resources/views/store/qris.blade.php --}}
<x-app-layout>
    @include('layouts.store-nav')

    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md mx-auto bg-white border border-gray-200 rounded-xl p-8 text-center">
            <h2 class="text-2xl font-bold text-neutral-900">Pembayaran QRIS</h2>
            <p class="text-sm text-gray-600 mt-1">Pindai kode QR untuk menyelesaikan pesanan</p>

            <div class="w-52 h-52 mx-auto my-6 bg-gray-50 border-2 border-neutral-900 rounded-lg flex flex-col items-center justify-center">
                <i class="fa-solid fa-qrcode text-7xl text-neutral-900"></i>
                <span class="text-xs font-bold mt-3">NMID: ID1029384756</span>
            </div>

            <div class="text-left bg-gray-50 p-4 rounded-md text-sm space-y-1 mb-6">
                <p><strong>Order ID:</strong> {{ $order['id'] ?? 'ORD-' . strtoupper(uniqid()) }}</p>
                <p><strong>Nama:</strong> {{ $order['customer_name'] ?? '-' }}</p>
                <p class="text-base font-bold pt-1">
                    <strong>Total:</strong> Rp{{ number_format($order['total'] ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <form action="{{ route('store.qris.confirm') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full bg-neutral-900 text-white py-2.5 rounded-md text-sm font-semibold hover:bg-neutral-800">
                    Konfirmasi Pembayaran Selesai
                </button>
            </form>
        </div>
    </div>
</x-app-layout>