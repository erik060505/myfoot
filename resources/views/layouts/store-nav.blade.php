{{-- resources/views/layouts/store-nav.blade.php --}}
@php
    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp

<header class="bg-white border-b border-gray-200 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-full bg-neutral-900 text-white font-bold text-xs flex items-center justify-center">
                AOU
            </span>
            <span class="text-lg font-bold text-neutral-900">MYFOOT Store</span>
        </a>

        {{-- Menu Navigasi --}}
        <nav class="hidden md:flex items-center gap-6 text-sm">
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'text-neutral-950 font-bold' : 'text-gray-600 hover:text-neutral-950 font-medium' }}">
                Home
            </a>
            <a href="{{ route('products') }}"
               class="{{ request()->routeIs('products') ? 'text-neutral-950 font-bold' : 'text-gray-600 hover:text-neutral-950 font-medium' }}">
                Products
            </a>
            <a href="{{ route('orders.index') }}"
               class="{{ request()->routeIs('orders.*') ? 'text-neutral-950 font-bold' : 'text-gray-600 hover:text-neutral-950 font-medium' }}">
                My Orders
            </a>
            {{-- <a href="{{ route('reviews') }}"
               class="{{ request()->routeIs('reviews') ? 'text-neutral-950 font-bold' : 'text-gray-600 hover:text-neutral-950 font-medium' }}">
                Reviews
            </a> --}}
            <a href="{{ route('about') }}"
               class="{{ request()->routeIs('about') ? 'text-neutral-950 font-bold' : 'text-gray-600 hover:text-neutral-950 font-medium' }}">
                About Us
            </a>
        </nav>

        {{-- Aksi Kanan --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('cart') }}" class="relative p-2 text-gray-800 hover:text-black" aria-label="Keranjang">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="absolute -top-0.5 -right-1 bg-rose-600 text-white text-[11px] font-bold px-1.5 py-0.5 rounded-full">
                    {{ $cartCount }}
                </span>
            </a>

            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.products') }}"
                       class="bg-neutral-900 text-white px-3.5 py-2 rounded-lg text-xs font-semibold hover:bg-neutral-800">
                        <i class="fa-solid fa-user-gear mr-1"></i> Admin Panel
                    </a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="bg-neutral-900 text-white px-3.5 py-2 rounded-lg text-xs font-semibold hover:bg-neutral-800">
                        <i class="fa-solid fa-right-from-bracket mr-1"></i> Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="bg-neutral-900 text-white px-3.5 py-2 rounded-lg text-xs font-semibold hover:bg-neutral-800">
                    <i class="fa-solid fa-right-to-bracket mr-1"></i> Login
                </a>
            @endauth
        </div>
    </div>
</header>