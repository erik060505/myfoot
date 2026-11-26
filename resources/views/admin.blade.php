
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MYFOOT | Admin Dashboard</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --black: #171717;
            --dark: #262626;
            --gray: #737373;
            --muted: #a3a3a3;
            --border: #e5e5e5;
            --background: #f5f5f5;
            --white: #ffffff;
            --soft: #fafafa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--black);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input, select, textarea {
            font: inherit;
        }

        /* HEADER */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 16px 5%;
            background: var(--black);
            color: var(--white);
            box-shadow: 0 3px 15px rgba(0, 0, 0, .08);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .logo-circle {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: var(--white);
            color: var(--black);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-title {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -.3px;
        }

        .brand-subtitle {
            margin-top: 4px;
            color: #a3a3a3;
            font-size: 11px;
        }

        .customer-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 16px;
            border: 1px solid #fff;
            border-radius: 8px;
            background: var(--white);
            color: var(--black);
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
        }

        .customer-link:hover {
            background: #e5e5e5;
            transform: translateY(-1px);
        }

        /* MAIN */
        .container {
            width: min(1250px, 92%);
            margin: 0 auto;
            padding: 38px 0 50px;
            flex: 1;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 28px;
        }

        .eyebrow {
            color: var(--gray);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 9px;
        }

        .page-title {
            font-size: clamp(25px, 3vw, 34px);
            font-weight: 800;
            letter-spacing: -1.2px;
        }

        .page-description {
            margin-top: 9px;
            color: var(--gray);
            font-size: 13px;
            line-height: 1.7;
        }

        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--white);
            color: var(--dark);
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: #525252;
            border-radius: 50%;
        }

        /* STATISTICS */
        .admin-dashboard {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            padding: 23px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--white);
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .04);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 23px;
        }

        .stat-card h4 {
            color: var(--gray);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .7px;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #f5f5f5;
            color: var(--dark);
            font-size: 15px;
        }

        .stat-card p {
            color: var(--black);
            font-size: clamp(22px, 2.5vw, 29px);
            font-weight: 800;
            letter-spacing: -1px;
            overflow-wrap: anywhere;
        }

        .stat-note {
            margin-top: 9px;
            color: var(--muted);
            font-size: 11px;
        }

        /* SECTIONS */
        .admin-section {
            margin-bottom: 26px;
            padding: 27px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--white);
            box-shadow: 0 3px 12px rgba(0, 0, 0, .015);
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 23px;
        }

        .section-title {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .section-description {
            margin-top: 7px;
            color: var(--gray);
            font-size: 12px;
            line-height: 1.6;
        }

        .section-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            background: var(--black);
            color: var(--white);
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
        }

        .section-heading-left {
            display: flex;
            gap: 13px;
            align-items: flex-start;
        }

        /* FORM */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
            min-width: 0;
        }

        .form-group label {
            color: #404040;
            font-size: 12px;
            font-weight: 700;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            min-width: 0;
            padding: 12px 13px;
            border: 1px solid #d4d4d4;
            border-radius: 8px;
            outline: none;
            background: var(--white);
            color: var(--black);
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-group input,
        .form-group select {
            min-height: 44px;
        }

        .form-group textarea {
            min-height: 110px;
            resize: vertical;
            line-height: 1.7;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--black);
            box-shadow: 0 0 0 3px rgba(0, 0, 0, .06);
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #a3a3a3;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .form-help {
            color: var(--gray);
            font-size: 11px;
            line-height: 1.6;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: fit-content;
            min-height: 44px;
            padding: 12px 19px;
            border: 1px solid var(--black);
            border-radius: 8px;
            background: var(--black);
            color: var(--white);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-primary:hover {
            background: #404040;
            transform: translateY(-1px);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 23px;
            padding-top: 22px;
            border-top: 1px solid var(--border);
        }

        /* ALERT */
        .alert-success {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px 16px;
            margin-bottom: 20px;
            color: #262626;
            background: #f5f5f5;
            border: 1px solid #d4d4d4;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success i {
            margin-top: 2px;
        }

        .alert-error {
            padding: 14px 16px;
            margin-bottom: 20px;
            color: #262626;
            background: #fafafa;
            border: 1px solid #d4d4d4;
            border-radius: 8px;
            font-size: 12px;
        }

        .alert-error ul {
            padding-left: 20px;
            margin-top: 8px;
            line-height: 1.8;
        }

        .field-error {
            color: #525252;
            font-size: 11px;
        }

        /* INVENTORY TABLE */
        .inventory-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .inventory-count {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 11px;
            border: 1px solid var(--border);
            border-radius: 7px;
            color: var(--gray);
            background: var(--soft);
            font-size: 11px;
            white-space: nowrap;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 9px;
        }

        .cart-table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
            background: var(--white);
        }

        .cart-table th,
        .cart-table td {
            padding: 15px 17px;
            text-align: left;
            border-bottom: 1px solid #eeeeee;
            font-size: 12px;
            vertical-align: middle;
        }

        .cart-table th {
            background: #f7f7f7;
            color: #525252;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .cart-table tbody tr {
            transition: background .15s ease;
        }

        .cart-table tbody tr:hover {
            background: #fafafa;
        }

        .cart-table tbody tr:last-child td {
            border-bottom: none;
        }

        .product-name {
            color: var(--black);
            font-weight: 700;
            font-size: 12px;
        }

        .product-brand {
            color: var(--gray);
            font-size: 11px;
        }

        .category-label {
            display: inline-flex;
            padding: 6px 9px;
            border: 1px solid #e5e5e5;
            border-radius: 6px;
            background: #fafafa;
            color: #525252;
            font-size: 10px;
            font-weight: 600;
        }

        .price-text {
            color: var(--black);
            font-weight: 700;
            white-space: nowrap;
        }

        .stock-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #fafafa;
            color: #404040;
            font-size: 11px;
            font-weight: 700;
        }

        .stock-label.low-stock {
            border-color: #a3a3a3;
            background: #ededed;
        }

        .stock-label.out-stock {
            background: #262626;
            color: #fff;
            border-color: #262626;
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-edit,
        .btn-remove {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 10px;
            border: 1px solid #d4d4d4;
            border-radius: 6px;
            background: var(--white);
            color: var(--dark);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-edit:hover {
            background: #eeeeee;
            border-color: #a3a3a3;
        }

        .btn-remove {
            color: #525252;
        }

        .btn-remove:hover {
            background: var(--black);
            border-color: var(--black);
            color: var(--white);
        }

        .empty-state {
            padding: 40px 20px !important;
            text-align: center !important;
            color: var(--gray);
        }

        .empty-state i {
            display: block;
            margin-bottom: 12px;
            font-size: 25px;
            color: #a3a3a3;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
            overflow-x: auto;
        }

        /* FOOTER */
        footer {
            padding: 23px 20px;
            border-top: 1px solid var(--border);
            background: var(--white);
            color: var(--gray);
            text-align: center;
            font-size: 11px;
            line-height: 1.7;
        }

        footer strong {
            color: var(--dark);
        }

        /* RESPONSIVE */
        @media (max-width: 800px) {
            .container {
                width: 94%;
                padding-top: 28px;
            }

            .admin-section {
                padding: 21px;
            }

            .admin-dashboard {
                gap: 12px;
            }

            .stat-card {
                padding: 17px;
            }

            .stat-top {
                align-items: flex-start;
                margin-bottom: 18px;
            }

            .stat-card h4 {
                line-height: 1.6;
            }
        }

        @media (max-width: 600px) {
            .topbar {
                padding: 13px 4%;
                gap: 10px;
            }

            .logo-container {
                gap: 9px;
            }

            .logo-circle {
                width: 36px;
                height: 36px;
                font-size: 11px;
            }

            .brand-title {
                font-size: 12px;
            }

            .brand-subtitle {
                font-size: 10px;
            }

            .customer-link {
                padding: 10px;
                font-size: 10px;
            }

            .customer-link i {
                display: none;
            }

            .container {
                width: 92%;
                padding-top: 25px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 22px;
            }

            .admin-dashboard {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                padding: 19px;
            }

            .stat-top {
                margin-bottom: 12px;
                align-items: center;
            }

            .stat-card p {
                font-size: 25px;
            }

            .admin-section {
                padding: 19px 15px;
                margin-bottom: 18px;
            }

            .section-title {
                font-size: 15px;
            }

            .section-description {
                font-size: 11px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .full-width {
                grid-column: auto;
            }

            .form-footer {
                justify-content: stretch;
            }

            .form-footer .btn-primary {
                width: 100%;
            }

            .inventory-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .inventory-count {
                white-space: normal;
            }

            .pagination-wrapper {
                justify-content: flex-start;
            }
        }

        /* HEADER ACTIONS */
.header-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* LOGOUT BUTTON */
.logout-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;

    padding: 11px 18px;
    background: #fff;
    color: #374151;

    border: 1px solid #e5e7eb;
    border-radius: 10px;

    font-size: 13px;
    font-weight: 600;

    cursor: pointer;
    transition: all 0.25s ease;
}

.logout-btn i {
    font-size: 14px;
    transition: transform 0.25s ease;
}

.logout-btn:hover {
    background: #fef2f2;
    color: #dc2626;
    border-color: #fecaca;
    box-shadow: 0 3px 10px rgba(220, 38, 38, 0.08);
}

.logout-btn:hover i {
    transform: translateX(3px);
}

/* CUSTOMER WEBSITE BUTTON */
.customer-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;

    padding: 11px 18px;
    background: #111827;
    color: #fff;

    border: 1px solid #111827;
    border-radius: 10px;

    text-decoration: none;
    font-size: 13px;
    font-weight: 600;

    transition: all 0.25s ease;
}

.customer-link:hover {
    background: #374151;
    border-color: #374151;
    transform: translateY(-1px);
}

.customer-link i {
    font-size: 14px;
}

/* LOGOUT FORM */
.header-actions form {
    margin: 0;
}
    </style>
</head>

<body>

<!-- HEADER -->
<header class="topbar">
    <div class="logo-container">
        <div class="logo-circle">MF</div>

        <div>
            <div class="brand-title">MYFOOT Admin Panel</div>
            <div class="brand-subtitle">Shoe Sales Management System</div>
        </div>
    </div>

    <div class="header-actions">

        <!-- LOGOUT -->
        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Logout</span>
                </button>
            </form>
        @endauth

        <!-- LIHAT WEBSITE -->
        <a href="{{ route('customer.products') }}" class="customer-link">
            <i class="fa-solid fa-store"></i>
            <span>Lihat Website Toko</span>
        </a>

    </div>
</header>

    <main class="container">

        <!-- PAGE HEADING -->
        <div class="page-heading">
            <div>
                <div class="eyebrow">Overview / Management</div>
                <h1 class="page-title">Dashboard Pengelola</h1>
                <p class="page-description">
                    Kelola produk, pantau inventaris, dan perbarui data toko MYFOOT.
                </p>
            </div>

            <div class="admin-badge">
                <span class="status-dot"></span>
                Admin Workspace
            </div>
        </div>

        <!-- STATISTICS -->
        <section class="admin-dashboard">

            <div class="stat-card">
                <div class="stat-top">
                    <h4>TOTAL PENJUALAN</h4>
                    <div class="stat-icon">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>

                <p id="admin-stat-sales">Rp0</p>
                <div class="stat-note">Akumulasi penjualan</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <h4>TOTAL PESANAN SELESAI</h4>
                    <div class="stat-icon">
                        <i class="fa-solid fa-box-check"></i>
                    </div>
                </div>

                <p id="admin-stat-orders">0</p>
                <div class="stat-note">Pesanan berstatus selesai</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <h4>TOTAL VARIASI PRODUK</h4>
                    <div class="stat-icon">
                        <i class="fa-solid fa-shoe-prints"></i>
                    </div>
                </div>

                <p id="admin-stat-products">{{ $products->total() }}</p>
                <div class="stat-note">Produk terdaftar di inventaris</div>
            </div>

        </section>

        <!-- ADD PRODUCT -->
        <section class="admin-section">

            <div class="section-heading">
                <div class="section-heading-left">
                    <div class="section-number">01</div>

                    <div>
                        <h2 class="section-title">Tambah Produk Baru</h2>
                        <p class="section-description">
                            Masukkan informasi produk yang akan ditambahkan ke inventaris.
                        </p>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <strong>Data produk belum valid.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.products.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-grid">

                    <div class="form-group">
                        <label for="add-p-name">Nama Produk</label>
                        <input
                            type="text"
                            id="add-p-name"
                            name="product_name"
                            value="{{ old('product_name') }}"
                            required
                            placeholder="Contoh: Vans Old Skool"
                        >
                        @error('product_name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="add-p-brand">Brand / Merek</label>
                        <input
                            type="text"
                            id="add-p-brand"
                            name="brand"
                            value="{{ old('brand') }}"
                            required
                            placeholder="Contoh: Vans"
                        >
                        @error('brand')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="add-p-category">Kategori</label>
                        <select id="add-p-category" name="category_id" required>
                            <option value="">Pilih kategori produk</option>

                            @foreach ($categories as $c)
                                <option
                                    value="{{ $c->id }}"
                                    @selected(old('category_id') == $c->id)
                                >
                                    {{ $c->category_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="add-p-size">Ukuran Sepatu</label>
                        <input
                            type="number"
                            id="add-p-size"
                            name="size"
                            value="{{ old('size') }}"
                            min="1"
                            required
                            placeholder="Contoh: 42"
                        >
                        @error('size')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="add-p-price">Harga (Rp)</label>
                        <input
                            type="number"
                            id="add-p-price"
                            name="price"
                            value="{{ old('price') }}"
                            min="0"
                            required
                            placeholder="Contoh: 1000000"
                        >
                        @error('price')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="add-p-stock">Jumlah Stok</label>
                        <input
                            type="number"
                            id="add-p-stock"
                            name="stock_quantity"
                            value="{{ old('stock_quantity') }}"
                            min="0"
                            required
                            placeholder="Contoh: 10"
                        >
                        @error('stock_quantity')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="add-p-description">Deskripsi Produk</label>
                        <textarea
                            id="add-p-description"
                            name="description"
                            rows="4"
                            placeholder="Tuliskan deskripsi produk..."
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="add-p-image">Gambar Produk</label>
                        <input
                            type="file"
                            id="add-p-image"
                            name="image"
                            accept="image/jpeg,image/png,image/webp"
                            required
                        >
                        <span class="form-help">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB jika validasi controller kamu menggunakan batas tersebut.
                        </span>
                        @error('image')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="form-footer">
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-plus"></i>
                        Simpan Produk ke Sistem
                    </button>
                </div>

            </form>
        </section>

        <!-- INVENTORY MANAGEMENT -->
        <section class="admin-section">

            <div class="inventory-header">
                <div class="section-heading-left">
                    <div class="section-number">02</div>

                    <div>
                        <h2 class="section-title">Manajemen Inventaris</h2>
                        <p class="section-description">
                            Pantau stok dan kelola data produk yang tersedia.
                        </p>
                    </div>
                </div>

                <div class="inventory-count">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    Total {{ $products->total() }} produk
                </div>
            </div>

            @if (session('success'))
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="table-wrapper">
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

                        @forelse ($products as $c)
                            <tr>
                                <td>
                                    <div class="product-name">
                                        {{ $c->product_name }}
                                    </div>
                                </td>

                                <td>
                                    <span class="product-brand">
                                        {{ $c->brand }}
                                    </span>
                                </td>

                                <td>
                                    <span class="category-label">
                                        {{ $c->category->category_name ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="price-text">
                                        Rp{{ number_format($c->price, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="stock-label {{ $c->stock_quantity <= 0 ? 'out-stock' : ($c->stock_quantity <= 5 ? 'low-stock' : '') }}">
                                        {{ $c->stock_quantity <= 0 ? 'Habis' : $c->stock_quantity . ' unit' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-group">

                                        <a href="{{ route('admin.products.edit', $c->id) }}"
                                           class="btn-edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.products.destroy', $c->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus produk {{ addslashes($c->product_name) }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-remove">
                                                <i class="fa-solid fa-trash"></i>
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <i class="fa-solid fa-box-open"></i>
                                    <strong>Belum ada produk</strong>
                                    <p style="margin-top: 8px;">
                                        Tambahkan produk pertama melalui form di atas.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="pagination-wrapper">
                {{ $products->links('vendor.pagination.custom') }}
            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer>
        <p>
            © 2026 <strong>Mohamad Athorik</strong> —
            Admin Shoe Sales Information System.
        </p>
        <p style="margin-top: 5px;">
            MYFOOT · Product & Inventory Management
        </p>
    </footer>

</body>
</html>
