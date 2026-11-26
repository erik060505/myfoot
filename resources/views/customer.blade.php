<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MYFOOT - Customer Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8f9fa;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        header {
            background-color: #ffffff;
            border-bottom: 1px solid #e0e0e0;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }

        .logo-circle {
            width: 42px;
            height: 42px;
            background-color: #111;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        .logo-title {
            font-size: 18px;
            font-weight: 700;
            color: #111;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }

        nav ul li a {
            font-weight: 500;
            color: #555;
            cursor: pointer;
        }

        nav ul li a:hover,
        nav ul li a.active {
            color: #000;
            font-weight: 700;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .cart-btn {
            position: relative;
            font-size: 20px;
            color: #222;
            cursor: pointer;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -10px;
            background-color: #e63946;
            color: white;
            font-size: 11px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 10px;
        }

        .admin-link {
            background-color: #111;
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
            flex: 1;
            width: 100%;
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
        }

        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            padding: 50px;
            border-radius: 12px;
            border: 1px solid #e0e0e0;
            margin-bottom: 40px;
        }

        .hero-text {
            flex: 1;
            padding-right: 40px;
        }

        .hero-text h1 {
            font-size: 38px;
            line-height: 1.2;
            margin-bottom: 15px;
            color: #111;
        }

        .hero-text p {
            color: #666;
            font-size: 16px;
            margin-bottom: 25px;
        }

        .btn-primary {
            background-color: #111;
            color: #fff;
            padding: 12px 28px;
            border-radius: 6px;
            border: none;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
        }

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .hero-img-box {
            width: 100%;
            max-width: 400px;
            height: 260px;
            background-color: #f1f3f5;
            border: 2px dashed #ccc;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #888;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #111;
        }

        .filter-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .search-box {
            padding: 10px 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            width: 280px;
            font-size: 14px;
        }

        .category-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-filter {
            padding: 8px 16px;
            border: 1px solid #ddd;
            background: #fff;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
        }

        .btn-filter.active {
            background: #111;
            color: #fff;
            border-color: #111;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }

        .product-card {
            background: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            padding: 18px;
            display: flex;
            flex-direction: column;
        }

        .product-thumb {
            width: 100%;
            height: 180px;
            background-color: #f8f9fa;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #aaa;
            font-size: 40px;
            margin-bottom: 15px;
        }

        .product-info h3 {
            font-size: 16px;
            margin-bottom: 4px;
            color: #111;
        }

        .product-brand {
            font-size: 12px;
            color: #777;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .product-price {
            font-size: 16px;
            font-weight: 700;
            color: #000;
            margin-bottom: 8px;
        }

        .product-stock {
            font-size: 12px;
            color: #2b9348;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .product-stock.out {
            color: #d90429;
        }

        .btn-add-cart {
            width: 100%;
            background-color: #111;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            margin-top: auto;
        }

        .btn-add-cart:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }

        .cart-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e0e0e0;
        }

        .cart-table th,
        .cart-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .cart-table th {
            background-color: #f8f9fa;
        }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-qty {
            width: 26px;
            height: 26px;
            background: #eee;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-remove {
            color: #d90429;
            cursor: pointer;
            background: none;
            border: none;
            font-size: 15px;
        }

        .order-summary {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            height: fit-content;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .summary-row.total {
            font-weight: 700;
            font-size: 18px;
            border-top: 1px solid #eee;
            padding-top: 12px;
            margin-top: 12px;
        }

        .checkout-form {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 600;
            color: #555;
        }

        .form-group input,
        .form-group textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .qris-card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            max-width: 450px;
            margin: 0 auto;
            padding: 30px;
            text-align: center;
        }

        .qris-box {
            width: 220px;
            height: 220px;
            background: #f8f9fa;
            border: 2px solid #333;
            margin: 20px auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .review-card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
        }

        .stars {
            color: #ffb703;
            margin-bottom: 8px;
        }

        .alert-success,
        .alert-error {
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 14px;
        }

        .alert-success {
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #111;
            color: white;
            padding: 10px 16px;
            border: 1px solid #111;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .logout-btn:hover {
            background: #333;
            border-color: #333;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        footer {
            background: #fff;
            border-top: 1px solid #e0e0e0;
            padding: 20px;
            text-align: center;
            font-size: 13px;
            color: #666;
            margin-top: auto;
        }
    </style>
</head>

<body>

    <header>
        <div class="logo-container" onclick="showPage('home')">
            <div class="logo-circle">AOU</div>
            <div class="logo-title">MYFOOT Store</div>
        </div>

        <nav>
            <ul>
                <li>
                    <a id="nav-home" class="active" onclick="showPage('home')">Home</a>
                </li>
                <li>
                    <a id="nav-products" onclick="showPage('products')">Products</a>
                </li>
                <li>
                    <a id="nav-reviews" onclick="showPage('reviews')">Reviews</a>
                </li>
                <li>
                    <a id="nav-about" onclick="showPage('about')">About Us</a>
                </li>
            </ul>
        </nav>

        <div class="header-actions">

            <!-- CART -->
            <div class="cart-btn" onclick="showPage('cart')">
                <i class="fa-solid fa-cart-shopping"></i>

                <span class="cart-badge">
                    {{ collect(session('cart', []))->sum('quantity') }}
                </span>
            </div>

            <!-- ADMIN PANEL: KHUSUS ADMIN -->
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.products.create') }}" class="admin-link">
                        <i class="fa-solid fa-user-gear"></i>
                        Admin Panel
                    </a>
                @endif
            @endauth

            <!-- LOGIN DAN REGISTER: UNTUK GUEST -->
            @guest
                <a href="{{ route('login') }}" class="admin-link">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Login
                </a>
            @endguest

            <!-- LOGOUT: UNTUK USER YANG SUDAH LOGIN -->
            @auth
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf

                    <button type="submit" class="logout-btn">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </header>


    <div class="container">
        <!-- HOME PAGE -->
        <div id="page-home" class="page active">
            <div class="hero">
                <div class="hero-text">
                    <h1>Sistem Informasi Penjualan Sepatu E-Commerce</h1>
                    <p>Integrasi langsung dengan manajemen inventaris real-time untuk kemudahan belanja sepatu original
                        berkualitas.</p>
                    <button class="btn-primary" onclick="showPage('products')">Shop Now</button>
                </div>
                <div class="hero-image">
                    <div class="hero-img-box">
                        <i class="fa-solid fa-shoe-prints" style="font-size: 60px; margin-bottom: 10px;"></i>
                        <span style="font-weight: 600;">Featured Sneaker</span>
                    </div>
                </div>
            </div>
            <h2 class="section-title">Produk Unggulan</h2>
            <div id="home-featured-products" class="product-grid"></div>
        </div>

        <!-- PRODUCTS PAGE -->

        <!-- PRODUCTS PAGE -->
        <div id="page-products" class="page">

            <h2 class="section-title">Katalog Produk</h2>

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif


            <div class="filter-bar">
                <input type="text" id="search-input" class="search-box" placeholder="Cari nama sepatu..."
                    onkeyup="filterProducts()">

                <div class="category-buttons">
                    <button type="button" class="btn-filter active" onclick="setCategory('All', this)">
                        Semua
                    </button>

                    <button type="button" class="btn-filter" onclick="setCategory('Sneakers', this)">
                        Sneakers
                    </button>

                    <button type="button" class="btn-filter" onclick="setCategory('Casual', this)">
                        Casual
                    </button>

                    <button type="button" class="btn-filter" onclick="setCategory('Running', this)">
                        Running
                    </button>
                </div>
            </div>

            <!-- Product Grid dari Database Laravel -->
            <div id="customer-product-grid" class="product-grid">

                @forelse ($products as $product)
                    <div class="product-card" data-name="{{ strtolower($product->product_name) }}"
                        data-brand="{{ strtolower($product->brand) }}"
                        data-category="{{ strtolower($product->category->category_name ?? '') }}">

                        <!-- Gambar Produk -->
                        <div class="product-thumb">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}"
                                    loading="lazy"
                                    style="width:100%; height:100%; object-fit:contain; border-radius:8px;">
                            @else
                                <i class="fa-solid fa-shoe-prints"></i>
                            @endif
                        </div>

                        <!-- Informasi Produk -->
                        <div class="product-info">

                            <p class="product-brand">
                                {{ $product->brand }}
                            </p>

                            <h3>
                                {{ $product->product_name }}
                            </h3>

                            <p class="product-price">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            <p class="product-stock {{ $product->stock_quantity <= 0 ? 'out' : '' }}">
                                @if ($product->stock_quantity > 0)
                                    Stok Tersedia: {{ $product->stock_quantity }}
                                @else
                                    Stok Habis
                                @endif
                            </p>

                            <p style="font-size:12px; color:#737373; margin-bottom:12px;">
                                Ukuran: {{ $product->size }}
                            </p>

                            <!-- Tombol Tambah ke Keranjang -->

                            @if ($product->stock_quantity > 0)
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="quantity" value="1">

                                    <button type="submit" class="btn-add-cart">
                                        <i class="fa-solid fa-plus"></i>
                                        Tambah ke Keranjang
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn-add-cart" disabled>
                                    Stok Habis
                                </button>
                            @endif


                        </div>
                    </div>

                @empty

                    <div style="grid-column:1/-1; text-align:center; padding:40px 20px; color:#737373;">
                        <i class="fa-solid fa-box-open" style="font-size:40px; margin-bottom:15px;"></i>

                        <h3 style="color:#111; margin-bottom:8px;">
                            Produk Belum Tersedia
                        </h3>

                        <p>Produk yang ditambahkan admin akan muncul di sini.</p>
                    </div>
                @endforelse

            </div>

            <!-- Pagination Produk -->
            <div style="margin-top:25px;">
                {{ $products->links('vendor.pagination.custom') }}
            </div>

        </div>


        <!-- CART & CHECKOUT PAGE -->
        <div id="page-cart" class="page">
            <h2 class="section-title">Keranjang Belanja</h2>
            <div class="cart-layout">
                <div>
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="cart-items-body">
                            @forelse (session('cart', []) as $item)
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            @if (!empty($item['image']))
                                                <img src="{{ asset('storage/' . $item['image']) }}"
                                                    alt="{{ $item['product_name'] }}"
                                                    style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                            @endif

                                            <div>
                                                <strong>{{ $item['product_name'] }}</strong>
                                                <br>
                                                <small>{{ $item['brand'] ?? '' }}</small>

                                                @if (!empty($item['size']))
                                                    <br>
                                                    <small>Ukuran: {{ $item['size'] }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        Rp{{ number_format($item['price'], 0, ',', '.') }}
                                    </td>

                                    <td>{{ $item['quantity'] }}</td>

                                    <td>
                                        Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span style="color: #777;">Di keranjang</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 30px;">
                                        Keranjang kamu masih kosong.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
                <div class="order-summary">
                    <h3 style="margin-bottom: 15px;">Ringkasan Pesanan</h3>

                    <div class="summary-row">
                        <span>Total Item</span>
                        <span id="summary-items">
                            {{ collect(session('cart', []))->sum('quantity') }}
                        </span>
                    </div>

                    <div class="summary-row total">
                        <span>Total Bayar</span>
                        <span id="summary-total">
                            Rp{{ number_format(
                                collect(session('cart', []))->sum(function ($item) {
                                    return $item['price'] * $item['quantity'];
                                }),
                                0,
                                ',',
                                '.',
                            ) }}
                        </span>
                    </div>

                    <form class="checkout-form" id="checkoutForm" onsubmit="processCheckout(event)">
                        <h4 style="margin-top: 10px;">Data Pengiriman</h4>
                        <div class="form-group"><label>Nama Lengkap</label><input type="text" id="cust-name"
                                required placeholder="Athorik"></div>
                        <div class="form-group"><label>Nomor Telepon</label><input type="tel" id="cust-phone"
                                required placeholder="08123456789"></div>
                        <div class="form-group"><label>Alamat Pengiriman</label>
                            <textarea id="cust-address" required rows="2" placeholder="Jl. Raya Utama No. 12"></textarea>
                        </div>
                        <button type="submit" class="btn-primary" style="margin-top: 10px; width: 100%;">Lanjut ke
                            Pembayaran QRIS</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- QRIS PAYMENT PAGE -->
        <div id="page-qris" class="page">
            <div class="qris-card">
                <h2>Pembayaran QRIS</h2>
                <p style="color: #666; font-size: 14px; margin-top: 5px;">Pindai kode QR untuk menyelesaikan pesanan
                </p>
                <div class="qris-box">
                    <i class="fa-solid fa-qrcode" style="font-size: 100px;"></i>
                    <span style="font-size: 12px; margin-top: 10px; font-weight: bold;">NMID: ID1029384756</span>
                </div>
                <div
                    style="text-align: left; background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                    <p style="font-size: 13px;"><strong>Order ID:</strong> <span id="qris-order-id">ORD-1029</span>
                    </p>
                    <p style="font-size: 13px;"><strong>Nama:</strong> <span id="qris-cust-name">-</span></p>
                    <p style="font-size: 15px; font-weight: bold; margin-top: 5px;"><strong>Total:</strong> <span
                            id="qris-total-amount">Rp0</span></p>
                </div>
                <button class="btn-primary" onclick="confirmPayment()" style="width: 100%;">Konfirmasi Pembayaran
                    Selesai</button>
            </div>
        </div>

        <!-- REVIEWS PAGE -->
        <div id="page-reviews" class="page">
            <h2 class="section-title">Ulasan Pelanggan</h2>
            <div class="reviews-grid">
                <div class="review-card">
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i></div>
                    <p style="font-size: 14px; color: #444; margin-bottom: 10px;">"Kualitas sepatu Adidas Samba
                        original dan pengirimannya sangat cepat!"</p>
                    <strong style="font-size: 13px;">- Rizky A.</strong>
                </div>
            </div>
        </div>

        <!-- ABOUT US PAGE -->
        <div id="page-about" class="page">
            <h2 class="section-title">Tentang Kami</h2>
            <div style="background: #fff; padding: 30px; border-radius: 8px; border: 1px solid #e0e0e0;">
                <h3>Web-Based Shoe Sales & Inventory Management System</h3>
                <p style="margin-top: 10px; color: #555; line-height: 1.6;">Dikembangkan berdasarkan *CPP400 Project
                    Proposal* oleh Mohamad Athorik, Asia e University[cite: 2].</p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Mohamad Athorik - Shoe Sales Information System. Asia e University.</p>
    </footer>
    <script>
        function showPage(pageId) {
            document.querySelectorAll('.page').forEach(page => page.classList.remove('active'));
            document.getElementById('page-' + pageId).classList.add('active');
            document.querySelectorAll('nav ul li a').forEach(nav => nav.classList.remove('active'));
            const activeNav = document.getElementById('nav-' + pageId);
            if (activeNav) activeNav.classList.add('active');

            if (pageId === 'home') renderHomePage();
            if (pageId === 'products') renderProductsPage();
            // if(pageId === 'cart') renderCartPage();
        }

        function renderHomePage() {
            const homeContainer = document.getElementById('home-featured-products');
            const catalogContainer = document.getElementById('customer-product-grid');

            if (!homeContainer || !catalogContainer) return;

            // Ambil maksimal 3 produk yang benar-benar berasal dari database.
            homeContainer.innerHTML = '';

            const productCards = catalogContainer.querySelectorAll('.product-card');

            Array.from(productCards).slice(0, 3).forEach(card => {
                const clone = card.cloneNode(true);
                homeContainer.appendChild(clone);
            });

            if (productCards.length === 0) {
                homeContainer.innerHTML = `
                <p style="color:#737373; grid-column:1/-1;">
                    Belum ada produk yang tersedia.
                </p>
            `;
            }
        }

        function renderProductsPage() {
            filterProducts();
        }

        function filterProducts() {
            const searchInput = document.getElementById('search-input');
            const container = document.getElementById('customer-product-grid');

            if (!searchInput || !container) return;

            const searchQuery = searchInput.value.toLowerCase().trim();
            const cards = container.querySelectorAll('.product-card');

            let visibleCount = 0;

            cards.forEach(card => {
                const name = card.dataset.name || '';
                const brand = card.dataset.brand || '';
                const category = card.dataset.category || '';

                const matchesSearch =
                    name.includes(searchQuery) ||
                    brand.includes(searchQuery);

                // Bandingkan kategori tanpa membedakan huruf besar/kecil.
                const matchesCategory =
                    selectedCategory === 'All' ||
                    category === selectedCategory.toLowerCase();

                const isVisible = matchesSearch && matchesCategory;

                card.style.display = isVisible ? '' : 'none';

                if (isVisible) visibleCount++;
            });

            let emptyMessage = container.querySelector('.no-filter-results');

            if (visibleCount === 0) {
                if (!emptyMessage) {
                    emptyMessage = document.createElement('div');
                    emptyMessage.className = 'no-filter-results';
                    emptyMessage.style.cssText =
                        'grid-column:1/-1;text-align:center;padding:35px;color:#737373;';

                    emptyMessage.textContent =
                        'Produk tidak ditemukan. Coba kata kunci lain.';

                    container.appendChild(emptyMessage);
                }

                emptyMessage.style.display = '';
            } else if (emptyMessage) {
                emptyMessage.style.display = 'none';
            }
        }


        function setCategory(category, buttonEl) {
            selectedCategory = category;
            document.querySelectorAll('.btn-filter').forEach(btn => btn.classList.remove('active'));
            buttonEl.classList.add('active');
            filterProducts();
        }



        // function renderCartPage() {
        //     const tbody = document.getElementById('cart-items-body');
        //     tbody.innerHTML = '';
        //     if (cart.length === 0) {
        //         tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: #777;">Keranjang belanja kosong.</td></tr>';
        //         document.getElementById('summary-items').innerText = '0';
        //         document.getElementById('summary-total').innerText = 'Rp0';
        //         return;
        //     }
        //     let totalAmount = 0, totalItems = 0;
        //     cart.forEach(item => {
        //         const subtotal = item.price * item.qty;
        //         totalAmount += subtotal; totalItems += item.qty;
        //         const tr = document.createElement('tr');
        //         tr.innerHTML = `
    //             <td><strong>${item.name}</strong><br><small>${item.brand}</small></td>
    //             <td>${formatIDR(item.price)}</td>
    //             <td><div class="qty-control"><button class="btn-qty" onclick="changeQty(${item.id}, -1)">-</button><span>${item.qty}</span><button class="btn-qty" onclick="changeQty(${item.id}, 1)">+</button></div></td>
    //             <td>${formatIDR(subtotal)}</td>
    //             <td><button class="btn-remove" onclick="removeFromCart(${item.id})"><i class="fa-solid fa-trash"></i></button></td>
    //         `;
        //         tbody.appendChild(tr);
        //     });
        //     document.getElementById('summary-items').innerText = totalItems;
        //     document.getElementById('summary-total').innerText = formatIDR(totalAmount);
        // }


        renderHomePage();
    </script>

</body>

</html>
