
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | MYFOOT</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --black: #171717;
            --dark: #262626;
            --gray: #737373;
            --light-gray: #a3a3a3;
            --border: #e5e5e5;
            --background: #f5f5f5;
            --white: #ffffff;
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
        }

        /* HEADER */
        .topbar {
            width: 100%;
            background: var(--black);
            color: var(--white);
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            width: 44px;
            height: 44px;
            background: var(--white);
            color: var(--black);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 700;
        }

        .topbar-link {
            text-decoration: none;
            background: var(--white);
            color: var(--black);
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .topbar-link:hover {
            background: #d4d4d4;
        }

        /* MAIN CONTAINER */
        .page-container {
            width: min(1000px, 92%);
            margin: 45px auto;
        }

        .edit-card {
            background: var(--white);
            border: 1px solid #ededed;
            border-radius: 16px;
            padding: 38px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .04);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--gray);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 26px;
            transition: .2s ease;
        }

        .back-link:hover {
            color: var(--black);
        }

        .page-title {
            font-size: clamp(27px, 4vw, 36px);
            font-weight: 800;
            letter-spacing: -1.3px;
            margin-bottom: 10px;
        }

        .page-subtitle {
            color: var(--gray);
            font-size: 14px;
            line-height: 1.7;
        }

        .section-divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 28px 0;
        }

        /* FORM */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px 30px;
        }

        .form-group {
            min-width: 0;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .4px;
            margin-bottom: 10px;
            color: #404040;
        }

        .form-control {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d4d4d4;
            border-radius: 8px;
            outline: none;
            background: var(--white);
            color: var(--black);
            font-family: inherit;
            font-size: 14px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:hover {
            border-color: #a3a3a3;
        }

        .form-control:focus {
            border-color: var(--black);
            box-shadow: 0 0 0 3px rgba(0, 0, 0, .07);
        }

        textarea.form-control {
            min-height: 125px;
            resize: vertical;
            line-height: 1.7;
        }

        select.form-control {
            cursor: pointer;
        }

        .form-hint {
            display: block;
            margin-top: 8px;
            color: var(--gray);
            font-size: 11px;
            line-height: 1.6;
        }

        /* IMAGE */
        .image-upload {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
            min-height: 135px;
            padding: 20px;
            border: 1.5px dashed #d4d4d4;
            border-radius: 10px;
            background: #fafafa;
            text-align: center;
            cursor: pointer;
            transition: .2s ease;
        }

        .image-upload:hover {
            background: #f0f0f0;
            border-color: var(--black);
        }

        .upload-icon {
            font-size: 28px;
            color: #737373;
        }

        .upload-title {
            font-size: 13px;
            font-weight: 600;
        }

        .upload-description {
            color: var(--gray);
            font-size: 11px;
        }

        .image-input {
            display: none;
        }

        .image-preview {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .image-preview img {
            width: 120px;
            height: 110px;
            object-fit: contain;
            padding: 8px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fafafa;
        }

        .image-info {
            flex: 1;
            min-width: 130px;
        }

        .image-info strong {
            display: block;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .image-info span {
            color: var(--gray);
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        /* VALIDATION */
        .alert-error {
            background: #fafafa;
            color: #262626;
            border: 1px solid #d4d4d4;
            padding: 14px 18px;
            border-radius: 8px;
            margin: 22px 0;
            font-size: 13px;
        }

        .alert-error ul {
            padding-left: 18px;
            margin-top: 6px;
            line-height: 1.8;
        }

        .field-error {
            color: #525252;
            display: block;
            font-size: 12px;
            margin-top: 7px;
        }

        /* BUTTONS */
        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 32px;
            padding-top: 25px;
            border-top: 1px solid var(--border);
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            padding: 13px 20px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-back {
            background: var(--white);
            border: 1px solid #d4d4d4;
            color: var(--dark);
        }

        .btn-back:hover {
            background: #f5f5f5;
            border-color: #a3a3a3;
        }

        .btn-update {
            background: var(--black);
            color: var(--white);
            border: 1px solid var(--black);
        }

        .btn-update:hover {
            background: #404040;
            transform: translateY(-1px);
        }

        .btn-update:active {
            transform: translateY(0);
        }

        /* RESPONSIVE */
        @media (max-width: 650px) {
            .topbar {
                padding: 15px 5%;
            }

            .brand-name {
                font-size: 13px;
            }

            .brand-logo {
                width: 38px;
                height: 38px;
            }

            .topbar-link {
                padding: 10px;
                font-size: 11px;
            }

            .page-container {
                width: 94%;
                margin: 24px auto;
            }

            .edit-card {
                padding: 23px 18px;
                border-radius: 12px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="brand">
        <div class="brand-logo">MF</div>
        <div class="brand-name">MYFOOT Admin Panel</div>
    </div>

    <a href="{{ route('admin.products.create') }}" class="topbar-link">
        Lihat Halaman Admin
    </a>
</header>

<main class="page-container">
    <section class="edit-card">

        <a href="{{ route('admin.products.create') }}" class="back-link">
            <span aria-hidden="true">&larr;</span>
            Kembali ke Halaman Admin
        </a>

        <h1 class="page-title">Edit Produk</h1>
        <p class="page-subtitle">
            Perbarui informasi produk sesuai dengan kebutuhan.
        </p>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data yang kamu masukkan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <hr class="section-divider">

        <form
            action="{{ route('admin.products.update', $product->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="form-grid">

                <!-- KOLOM KIRI -->
                <div>
                    <div class="form-group" style="margin-bottom: 24px;">
                        <label for="product_name">NAMA PRODUK</label>
                        <input
                            class="form-control"
                            type="text"
                            id="product_name"
                            name="product_name"
                            value="{{ old('product_name', $product->product_name) }}"
                            placeholder="Contoh: Vans Old Skool"
                            required
                        >
                        @error('product_name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label for="brand">BRAND / MEREK</label>
                        <input
                            class="form-control"
                            type="text"
                            id="brand"
                            name="brand"
                            value="{{ old('brand', $product->brand) }}"
                            placeholder="Contoh: Vans"
                            required
                        >
                        @error('brand')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label for="description">DESKRIPSI</label>
                        <textarea
                            class="form-control"
                            id="description"
                            name="description"
                            rows="5"
                            placeholder="Masukkan deskripsi produk..."
                        >{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category_id">KATEGORI</label>
                        <select
                            class="form-control"
                            id="category_id"
                            name="category_id"
                            required
                        >
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('category_id', $product->category_id) == $category->id)
                                >
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- KOLOM KANAN -->
                <div>
                    <div class="form-group" style="margin-bottom: 24px;">
                        <label for="size">UKURAN</label>
                        <input
                            class="form-control"
                            type="number"
                            id="size"
                            name="size"
                            value="{{ old('size', $product->size) }}"
                            min="1"
                            required
                        >
                        @error('size')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label for="price">HARGA (Rp)</label>
                        <input
                            class="form-control"
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price', $product->price) }}"
                            min="0"
                            required
                        >
                        @error('price')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label for="stock_quantity">JUMLAH STOK</label>
                        <input
                            class="form-control"
                            type="number"
                            id="stock_quantity"
                            name="stock_quantity"
                            value="{{ old('stock_quantity', $product->stock_quantity) }}"
                            min="0"
                            required
                        >
                        @error('stock_quantity')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="image">GAMBAR PRODUK (OPSIONAL)</label>

                        <label for="image" class="image-upload">
                            <span class="upload-icon" aria-hidden="true">&#8682;</span>
                            <span class="upload-title">Pilih gambar produk</span>
                            <span class="upload-description">
                                PNG, JPG, JPEG, WEBP (Maks. 2 MB)
                            </span>
                        </label>

                        <input
                            class="image-input"
                            type="file"
                            id="image"
                            name="image"
                            accept="image/png,image/jpeg,image/webp"
                        >

                        <div class="image-preview">
                            @if ($product->image)
                                <img
                                    id="preview-image"
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="Gambar {{ $product->product_name }}"
                                >
                            @else
                                <img
                                    id="preview-image"
                                    src=""
                                    alt="Preview gambar produk"
                                    style="display: none;"
                                >
                            @endif

                            <div class="image-info">
                                <strong id="image-status">
                                    {{ $product->image ? 'Gambar saat ini' : 'Belum ada gambar' }}
                                </strong>
                                <span id="image-name">
                                    {{ $product->image ?: 'Kamu dapat mengunggah gambar baru.' }}
                                </span>
                            </div>
                        </div>

                        <span class="form-hint">
                            Kosongkan jika tidak ingin mengganti gambar saat ini.
                        </span>

                        @error('image')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('admin.products.create') }}" class="btn btn-back">
                    <span aria-hidden="true">&larr;</span>
                    Kembali
                </a>

                <button type="submit" class="btn btn-update">
                    <span aria-hidden="true">&#10003;</span>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</main>

<script>
    const imageInput = document.getElementById('image');
    const previewImage = document.getElementById('preview-image');
    const imageStatus = document.getElementById('image-status');
    const imageName = document.getElementById('image-name');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format gambar harus JPG, PNG, atau WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 2 MB.');
            this.value = '';
            return;
        }

        previewImage.src = URL.createObjectURL(file);
        previewImage.style.display = 'block';

        imageStatus.textContent = 'Gambar baru dipilih';
        imageName.textContent = file.name;
    });
</script>

</body>
</html>
