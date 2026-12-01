<x-app-layout>
    <div class="flex justify-center mt-6">
        <div class="bg-white rounded-xl shadow-md p-8 max-w-md w-full text-center">

            <h1 class="text-2xl font-bold text-gray-900 mb-2">
                MYFOOT
            </h1>

            <p class="text-gray-500 mb-6">
                Ringkasan pembayaran pesanan
            </p>

            <div class="border rounded-lg p-4 text-left mb-6">

                <div class="flex justify-between mb-3">
                    <span class="text-gray-600">Order ID</span>
                    <span class="font-semibold">
                        MYFOOT-{{ $order->id }}
                    </span>
                </div>

                <div class="flex justify-between mb-3">
                    <span class="text-gray-600">Nama</span>
                    <span class="font-semibold">
                        {{ $order->customer_name }}
                    </span>
                </div>

                <div class="flex justify-between mb-3">
                    <span class="text-gray-600">Total</span>
                    <span class="font-bold text-lg">
                        Rp{{ number_format($order->total_price, 0, ',', '.') }}
                    </span>
                </div>

                <div class="border-t pt-3">
                    <span class="text-gray-600 block mb-1">Alamat</span>
                    <p class="text-sm">
                        {{ $order->customer_address }}
                    </p>
                </div>

            </div>

            <button id="pay-button"
                class="w-full bg-black text-white py-3 rounded-lg font-semibold hover:bg-gray-800 transition">

                Bayar Sekarang

            </button>

            <a href="{{ route('home') }}" class="block mt-4 text-sm text-gray-500 hover:text-black">

                Kembali ke toko

            </a>

        </div>
    </div>

    <script>
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                alert('Pembayaran berhasil!');
                window.location.href = "{{ route('orders.index') }}";
            },

            onPending: function(result) {
                alert('Pembayaran sedang menunggu konfirmasi.');
                window.location.href = "{{ route('orders.index') }}";
            },

            onError: function(result) {
                alert('Pembayaran gagal!');
                window.location.href = "{{ route('home') }}";
            },

            onClose: function() {
                alert('Kamu menutup halaman pembayaran.');
                window.location.href = "{{ route('home') }}";
            }
        });
    </script>

</x-app-layout>
