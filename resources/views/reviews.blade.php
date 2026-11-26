{{-- resources/views/store/reviews.blade.php --}}
<x-app-layout>
    @include('layouts.store-nav')

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-neutral-900 mb-6">Ulasan Pelanggan</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <div class="text-amber-400 mb-2">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-sm text-gray-700 mb-2">"Kualitas sepatu original dan pengirimannya sangat cepat!"</p>
                <strong class="text-xs text-neutral-900">- Rizky A.</strong>
            </div>
        </div>
    </div>
</x-app-layout>