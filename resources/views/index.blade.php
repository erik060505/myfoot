<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web-Based Shoe Sales & Inventory System</title>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ==================== GLOBAL STYLES ==================== */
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

        /* ==================== HEADER & NAVBAR ==================== */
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
            box-shadow: 0 2px 5px rgba(0,0,0,0.03);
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
            letter-spacing: -0.5px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }

        nav ul li a {
            font-weight: 500;
            color: #555;
            transition: color 0.2s;
            cursor: pointer;
        }

        nav ul li a:hover, nav ul li a.active {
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

        /* ==================== PAGES CONTAINER ==================== */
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

        /* ==================== HERO / HOME PAGE ==================== */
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
            line-height: 1.6;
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
            transition: background 0.2s;
            display: inline-block;
        }

        .btn-primary:hover {
            background-color: #333;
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

        /* ==================== PRODUCTS PAGE & GRID ==================== */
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
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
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
            letter-spacing: 0.5px;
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

        /* ==================== CART & CHECKOUT PAGE ==================== */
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

        .cart-table th, .cart-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .cart-table th {
            background-color: #f8f9fa;
            font-weight: 600;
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

        .form-group input, .form-group select, .form-group textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        /* ==================== QRIS / PAYMENT PAGE ==================== */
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

        /* ==================== REVIEWS PAGE ==================== */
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

        /* ==================== ADMIN PANEL ==================== */
        .admin-dashboard {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e0e0e0;
            padding: 20px;
            border-radius: 8px;
        }

        .stat-card h4 {
            color: #777;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat-card p {
            font-size: 24px;
            font-weight: 700;
            color: #111;
        }

        .admin-section {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
        }

        /* ==================== FOOTER ==================== */
        footer {
            background: #fff;
            border-top: 1px solid #e0e0e0;
            padding: 20px;
            text-align: center;
            font-size: 13px;
            color: #666;
            margin-top: auto;
        }

        @media (max-width: 768px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding: 30px 20px;
            }
            .hero-text {
                padding-right: 0;
                margin-bottom: 25px;
            }
            .cart-layout {
                grid-template-columns: 1fr;
            }
            .admin-dashboard {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR HEADER -->
    <header>
        <div class="logo-container" onclick="showPage('home')">
            <div class="logo-circle">AOU</div>
            <div class="logo-title">MYFOOT</div>
        </div>
        <nav>
            <ul>
                <li><a id="nav-home" class="active" onclick="showPage('home')">Home</a></li>
                <li><a id="nav-products" onclick="showPage('products')">Products</a></li>
                <li><a id="nav-reviews" onclick="showPage('reviews')">Reviews</a></li>
                <li><a id="nav-about" onclick="showPage('about')">About Us</a></li>
            </ul>
        </nav>
        <div class="header-actions">
            <div class="cart-btn" onclick="showPage('cart')">
                <i class="fa-solid fa-cart-shopping"></i>
                <span id="cart-count" class="cart-badge">0</span>
            </div>
            <div class="admin-link" onclick="showPage('admin')">
                <i class="fa-solid fa-user-gear"></i> Admin Panel
            </div>
        </div>
    </header>

    <!-- MAIN CONTAINER -->
    <div class="container">

        <!-- 1. HOME PAGE -->
        <div id="page-home" class="page active">
            <div class="hero">
                <div class="hero-text">
                    <h1>Sistem Informasi Penjualan Sepatu E-Commerce</h1>
                    <p>Integrasi langsung dengan manajemen inventaris real-time untuk kemudahan belanja sepatu original berkualitas dan transparan.</p>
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
            <div id="home-featured-products" class="product-grid">
                <!-- Content generated via JavaScript -->
            </div>
        </div>

        <!-- 2. PRODUCTS PAGE -->
        <div id="page-products" class="page">
            <h2 class="section-title">Katalog Produk</h2>
            <div class="filter-bar">
                <input type="text" id="search-input" class="search-box" placeholder="Cari nama sepatu..." onkeyup="filterProducts()">
                <div class="category-buttons">
                    <button class="btn-filter active" onclick="setCategory('All', this)">Semua</button>
                    <button class="btn-filter" onclick="setCategory('Sneakers', this)">Sneakers</button>
                    <button class="btn-filter" onclick="setCategory('Casual', this)">Casual</button>
                    <button class="btn-filter" onclick="setCategory('Running', this)">Running</button>
                </div>
            </div>

            <div id="catalog-products" class="product-grid">
                <!-- Content generated via JavaScript -->
            </div>
        </div>

        <!-- 3. CART & CHECKOUT PAGE -->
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
                            <!-- Generated dynamically -->
                        </tbody>
                    </table>
                </div>

                <div class="order-summary">
                    <h3 style="margin-bottom: 15px;">Ringkasan Pesanan</h3>
                    <div class="summary-row">
                        <span>Total Item</span>
                        <span id="summary-items">0</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total Bayar</span>
                        <span id="summary-total">Rp0</span>
                    </div>

                    <form class="checkout-form" id="checkoutForm" onsubmit="processCheckout(event)">
                        <h4 style="margin-top: 10px;">Data Pengiriman</h4>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" id="cust-name" required placeholder="Athorik">
                        </div>
                        <div class="form-group">
                            <label>Nomor Telepon</label>
                            <input type="tel" id="cust-phone" required placeholder="08123456789">
                        </div>
                        <div class="form-group">
                            <label>Alamat Pengiriman</label>
                            <textarea id="cust-address" required rows="2" placeholder="Jl. Raya Utama No. 12"></textarea>
                        </div>
                        <button type="submit" class="btn-primary" style="margin-top: 10px; width: 100%;">Lanjut ke Pembayaran QRIS</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 4. QRIS PAYMENT PAGE -->
        <div id="page-qris" class="page">
            <div class="qris-card">
                <h2>Pembayaran QRIS</h2>
                <p style="color: #666; font-size: 14px; margin-top: 5px;">Pindai kode QR untuk menyelesaikan pesanan</p>
                
                <div class="qris-box">
                    <i class="fa-solid fa-qrcode" style="font-size: 100px;"></i>
                    <span style="font-size: 12px; margin-top: 10px; font-weight: bold;">NMID: ID1029384756</span>
                </div>

                <div style="text-align: left; background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                    <p style="font-size: 13px;"><strong>Order ID:</strong> <span id="qris-order-id">ORD-1029</span></p>
                    <p style="font-size: 13px;"><strong>Nama:</strong> <span id="qris-cust-name">-</span></p>
                    <p style="font-size: 15px; font-weight: bold; margin-top: 5px;"><strong>Total:</strong> <span id="qris-total-amount">Rp0</span></p>
                </div>

                <button class="btn-primary" onclick="confirmPayment()" style="width: 100%;">Konfirmasi Pembayaran Selesai</button>
            </div>
        </div>

        <!-- 5. REVIEWS PAGE -->
        <div id="page-reviews" class="page">
            <h2 class="section-title">Ulasan Pelanggan</h2>
            <div class="reviews-grid">
                <div class="review-card">
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <p style="font-size: 14px; color: #444; margin-bottom: 10px;">"Kualitas sepatu Adidas Samba original dan pengirimannya sangat cepat! Stok terupdate akurat."</p>
                    <strong style="font-size: 13px;">- Rizky A.</strong>
                </div>
                <div class="review-card">
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <p style="font-size: 14px; color: #444; margin-bottom: 10px;">"Tampilan web bersih dan mudah digunakan. Pembayaran QRIS sangat praktis."</p>
                    <strong style="font-size: 13px;">- Budi S.</strong>
                </div>
            </div>
        </div>

        <!-- 6. ABOUT US PAGE -->
        <div id="page-about" class="page">
            <h2 class="section-title">Tentang Kami</h2>
            <div style="background: #fff; padding: 30px; border-radius: 8px; border: 1px solid #e0e0e0;">
                <h3>Web-Based Shoe Sales & Inventory Management System</h3>
                <p style="margin-top: 10px; color: #555; line-height: 1.6;">Aplikasi ini dirancang sebagai sistem informasi penjualan sepatu berbasis web yang mengintegrasikan fitur e-commerce dengan manajemen inventaris (*real-time stock update*). Dikembangkan berdasarkan *CPP400 Project Proposal* (May 2026) oleh Mohamad Athorik, Asia e University.</p>
            </div>
        </div>

        <!-- 7. ADMIN PANEL PAGE -->
        <div id="page-admin" class="page">
            <h2 class="section-title">Administrator Panel</h2>

            <!-- Admin Stats -->
            <div class="admin-dashboard">
                <div class="stat-card">
                    <h4>TOTAL PENJUALAN</h4>
                    <p id="admin-stat-sales">Rp0</p>
                </div>
                <div class="stat-card">
                    <h4>TOTAL PESANAN</h4>
                    <p id="admin-stat-orders">0</p>
                </div>
                <div class="stat-card">
                    <h4>TOTAL VARIASI PRODUK</h4>
                    <p id="admin-stat-products">0</p>
                </div>
            </div>

            <!-- Add Product Form -->
           <div class="admin-section">
    <h3 style="margin-bottom: 15px;">Tambah Produk Baru</h3>
    <form id="addProductForm" onsubmit="handleAddProduct(event)" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" id="add-p-name" required placeholder="Contoh: Vans Old Skool">
        </div>
        <div class="form-group">
            <label>Brand / Merek</label>
            <input type="text" id="add-p-brand" required placeholder="Contoh: Vans">
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select id="add-p-category" required>
                <option value="Sneakers">Sneakers</option>
                <option value="Casual">Casual</option>
                <option value="Running">Running</option>
            </select>
        </div>
        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" id="add-p-price" required placeholder="1000000">
        </div>
        <div class="form-group">
            <label>Jumlah Stok</label>
            <input type="number" id="add-p-stock" required placeholder="10">
        </div>
        <div class="form-group">
            <label>Gambar Produk</label>
            <input type="file" id="add-p-image" accept="image/*" required>
        </div>
        <div class="form-group" style="grid-column: span 2;">
            <button type="submit" class="btn-primary">Simpan Produk</button>
        </div>
    </form>
</div>

            <!-- Inventory Management Table -->
            <div class="admin-section">
                <h3 style="margin-bottom: 15px;">Manajemen Inventaris Stok</h3>
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Brand</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-inventory-body">
                        <!-- Generated dynamically -->
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- FOOTER -->
    <footer>
        <p>&copy; 2026 Mohamad Athorik - CPP400 Web-Based Shoe Sales Information System. Asia e University.</p>
    </footer>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        // ==================== INITIAL DATA (DATABASE SIMULATION) ====================
        let products = [
            { id: 1, name: "Adidas Samba OG", brand: "Adidas", category: "Casual", price: 1450000, stock: 12, icon: "fa-shoe-prints" },
            { id: 2, name: "Nike P-6000 Metallic", brand: "Nike", category: "Running", price: 1990000, stock: 8, icon: "fa-shoe-prints" },
            { id: 3, name: "New Balance 530 White", brand: "New Balance", category: "Sneakers", price: 1500000, stock: 5, icon: "fa-shoe-prints" },
            { id: 4, name: "Puma Speedcat Ballet", brand: "Puma", category: "Casual", price: 1299000, stock: 3, icon: "fa-shoe-prints" },
            { id: 5, name: "Vans basic", brand: "Puma", category: "Casual", price: 1299000, stock: 3, icon: "fa-shoe-prints" },
            { id: 6, name: "Nike air jordan", brand: "Puma", category: "Casual", price: 1299000, stock: 3, icon: "fa-shoe-prints" }
        ];

        let cart = [];
        let totalSalesAmount = 0;
        let totalOrdersCount = 0;
        let selectedCategory = 'All';

        // Format Currency IDR
        function formatIDR(amount) {
            return 'Rp' + amount.toLocaleString('id-ID');
        }

        // ==================== NAVIGATION SYSTEM ====================
        function showPage(pageId) {
            // Hide all pages
            document.querySelectorAll('.page').forEach(page => page.classList.remove('active'));
            
            // Show requested page
            const targetPage = document.getElementById('page-' + pageId);
            if(targetPage) targetPage.classList.add('active');

            // Update Nav Active State
            document.querySelectorAll('nav ul li a').forEach(nav => nav.classList.remove('active'));
            const activeNav = document.getElementById('nav-' + pageId);
            if(activeNav) activeNav.classList.add('active');

            // Refresh Page Views
            if(pageId === 'home') renderHomePage();
            if(pageId === 'products') renderProductsPage();
            if(pageId === 'cart') renderCartPage();
            if(pageId === 'admin') renderAdminPage();
        }

        // ==================== HOME PAGE RENDER ====================
        function renderHomePage() {
            const container = document.getElementById('home-featured-products');
            container.innerHTML = '';
            products.slice(0, 3).forEach(product => {
                container.appendChild(createProductCard(product));
            });
        }

        // ==================== PRODUCTS CATALOG RENDER ====================
        function renderProductsPage() {
            filterProducts();
        }

        function createProductCard(product) {
            const card = document.createElement('div');
            card.className = 'product-card';
            const isOutOfStock = product.stock <= 0;

            card.innerHTML = `
                <div class="product-thumb">
                    <i class="fa-solid ${product.icon}"></i>
                </div>
                <div class="product-info">
                    <span class="product-brand">${product.brand}</span>
                    <h3>${product.name}</h3>
                    <p class="product-price">${formatIDR(product.price)}</p>
                    <p class="product-stock ${isOutOfStock ? 'out' : ''}">
                        ${isOutOfStock ? 'Stok Habis' : 'Stok Tersedia: ' + product.stock}
                    </p>
                </div>
                <button class="btn-add-cart" ${isOutOfStock ? 'disabled' : ''} onclick="addToCart(${product.id})">
                    <i class="fa-solid fa-plus"></i> ${isOutOfStock ? 'Stok Habis' : 'Tambah ke Keranjang'}
                </button>
            `;
            return card;
        }

        function setCategory(category, buttonEl) {
            selectedCategory = category;
            document.querySelectorAll('.btn-filter').forEach(btn => btn.classList.remove('active'));
            buttonEl.classList.add('active');
            filterProducts();
        }

        function filterProducts() {
            const searchQuery = document.getElementById('search-input').value.toLowerCase();
            const container = document.getElementById('catalog-products');
            container.innerHTML = '';

            const filtered = products.filter(product => {
                const matchesCategory = (selectedCategory === 'All') || (product.category === selectedCategory);
                const matchesSearch = product.name.toLowerCase().includes(searchQuery) || product.brand.toLowerCase().includes(searchQuery);
                return matchesCategory && matchesSearch;
            });

            if(filtered.length === 0) {
                container.innerHTML = '<p style="grid-column: span 3; text-align: center; color: #777;">Tidak ada produk yang ditemukan.</p>';
            } else {
                filtered.forEach(product => container.appendChild(createProductCard(product)));
            }
        }

        // ==================== CART MANAGEMENT ====================
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            if (!product || product.stock <= 0) return;

            const existingItem = cart.find(item => item.id === productId);
            if (existingItem) {
                if (existingItem.qty < product.stock) {
                    existingItem.qty++;
                } else {
                    alert('Batas stok maksimum tercapai untuk produk ini.');
                    return;
                }
            } else {
                cart.push({ ...product, qty: 1 });
            }

            updateCartBadge();
            alert(`"${product.name}" telah ditambahkan ke keranjang.`);
        }

        function updateCartBadge() {
            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            document.getElementById('cart-count').innerText = totalQty;
        }

        function renderCartPage() {
            const tbody = document.getElementById('cart-items-body');
            tbody.innerHTML = '';

            if (cart.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: #777;">Keranjang belanja Anda masih kosong.</td></tr>';
                document.getElementById('summary-items').innerText = '0';
                document.getElementById('summary-total').innerText = 'Rp0';
                return;
            }

            let totalAmount = 0;
            let totalItems = 0;

            cart.forEach(item => {
                const subtotal = item.price * item.qty;
                totalAmount += subtotal;
                totalItems += item.qty;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>${item.name}</strong><br><small>${item.brand}</small></td>
                    <td>${formatIDR(item.price)}</td>
                    <td>
                        <div class="qty-control">
                            <button class="btn-qty" onclick="changeQty(${item.id}, -1)">-</button>
                            <span>${item.qty}</span>
                            <button class="btn-qty" onclick="changeQty(${item.id}, 1)">+</button>
                        </div>
                    </td>
                    <td>${formatIDR(subtotal)}</td>
                    <td><button class="btn-remove" onclick="removeFromCart(${item.id})"><i class="fa-solid fa-trash"></i></button></td>
                `;
                tbody.appendChild(tr);
            });

            document.getElementById('summary-items').innerText = totalItems;
            document.getElementById('summary-total').innerText = formatIDR(totalAmount);
        }

        function changeQty(productId, delta) {
            const item = cart.find(i => i.id === productId);
            const product = products.find(p => p.id === productId);
            if (!item || !product) return;

            if (delta > 0 && item.qty >= product.stock) {
                alert('Tidak bisa menambah lebih dari stok yang tersedia.');
                return;
            }

            item.qty += delta;
            if (item.qty <= 0) {
                removeFromCart(productId);
            } else {
                updateCartBadge();
                renderCartPage();
            }
        }

        function removeFromCart(productId) {
            cart = cart.filter(i => i.id !== productId);
            updateCartBadge();
            renderCartPage();
        }

        // ==================== CHECKOUT & PAYMENT ====================
        function processCheckout(e) {
            e.preventDefault();
            if (cart.length === 0) {
                alert('Keranjang belanja kosong!');
                return;
            }

            const custName = document.getElementById('cust-name').value;
            const totalAmount = cart.reduce((sum, i) => sum + (i.price * i.qty), 0);

            // Set Data to QRIS Page
            document.getElementById('qris-order-id').innerText = 'ORD-' + Math.floor(1000 + Math.random() * 9000);
            document.getElementById('qris-cust-name').innerText = custName;
            document.getElementById('qris-total-amount').innerText = formatIDR(totalAmount);

            showPage('qris');
        }

        function confirmPayment() {
            // Deduct Stocks (Inventory Update Automation)
            cart.forEach(item => {
                const product = products.find(p => p.id === item.id);
                if (product) {
                    product.stock -= item.qty;
                }
            });

            // Accumulate Stats
            const totalAmount = cart.reduce((sum, i) => sum + (i.price * i.qty), 0);
            totalSalesAmount += totalAmount;
            totalOrdersCount += 1;

            // Reset Cart
            cart = [];
            updateCartBadge();
            document.getElementById('checkoutForm').reset();

            alert('Pembayaran Berhasil! Pesanan Anda sedang diproses.');
            showPage('home');
        }

        // ==================== ADMIN PANEL MANAGEMENT ====================
        function renderAdminPage() {
            document.getElementById('admin-stat-sales').innerText = formatIDR(totalSalesAmount);
            document.getElementById('admin-stat-orders').innerText = totalOrdersCount;
            document.getElementById('admin-stat-products').innerText = products.length;

            const tbody = document.getElementById('admin-inventory-body');
            tbody.innerHTML = '';

            products.forEach(p => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>${p.name}</strong></td>
                    <td>${p.brand}</td>
                    <td>${p.category}</td>
                    <td>${formatIDR(p.price)}</td>
                    <td><strong style="color: ${p.stock <= 3 ? '#d90429' : '#111'}">${p.stock}</strong></td>
                    <td>
                        <button class="btn-remove" onclick="deleteProduct(${p.id})"><i class="fa-solid fa-trash"></i> Hapus</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        function handleAddProduct(e) {
            e.preventDefault();
            const name = document.getElementById('add-p-name').value;
            const brand = document.getElementById('add-p-brand').value;
            const category = document.getElementById('add-p-category').value;
            const price = parseInt(document.getElementById('add-p-price').value);
            const stock = parseInt(document.getElementById('add-p-stock').value);

            const newProduct = {
                id: products.length + 1,
                name: name,
                brand: brand,
                category: category,
                price: price,
                stock: stock,
                icon: "fa-shoe-prints"
            };

            products.push(newProduct);
            document.getElementById('addProductForm').reset();
            alert('Produk baru berhasil ditambahkan ke inventaris!');
            renderAdminPage();
        }

        function deleteProduct(id) {
            if (confirm('Yakin ingin menghapus produk ini dari inventaris?')) {
                products = products.filter(p => p.id !== id);
                renderAdminPage();
            }
        }

        // Initialization
        renderHomePage();
    </script>
</body>
</html>