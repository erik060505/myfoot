<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(12);

        return view('products', compact('products'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        $categories = Category::all(); // Mengambil data kategori untuk pilihan select
        $products = Product::with('category')->latest()
            ->paginate(5)
            ->withQueryString();
        return view('admin', compact('categories', 'products'));
    }

    // Menyimpan produk baru ke database
    public function store(Request $request)
    {

        // Validasi input (disesuaikan menjadi required jika gambar wajib diisi)
        $validated = $request->validate([
            'product_name'   => 'required|string|max:255',
            'brand'          => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'price'          => 'required|integer',
            'stock_quantity' => 'required|integer',
            'size'           => 'nullable|string',
            'description'    => 'nullable|string',
            'image'          => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);


        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('product-images', 'public');
        }

        // dd($imagePath);

        try {
            Product::create([
                'product_name'   => $validated['product_name'],
                'category_id'    => $validated['category_id'],
                'brand'          => $validated['brand'],
                'price'          => $validated['price'],
                'stock_quantity' => $validated['stock_quantity'],
                'size'           => $validated['size'],
                'description'    => $validated['description'],
                'image'          => $imagePath,
            ]);

            // Mengaktifkan kembali redirect dengan pesan sukses
            return redirect()->route('admin.products.create')->with('success', 'Produk berhasil ditambahkan!');
        } catch (\Exception $e) {
            dd($e);
        }
    }
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()
            ->back()
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function edit(Product $product)
    {
        $categories = \App\Models\Category::all();

        return view('product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'size' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Jika pengguna mengunggah gambar baru
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('admin.products.create') // Sesuaikan dengan route halaman admin kamu
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function addToCart(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);
        $quantity = (int) $request->input('quantity');

        // Periksa ketersediaan stok
        if ($product->stock_quantity < 1) {
            return back()->with('error', 'Maaf, produk sedang habis.');
        }

        // Ambil keranjang dari session
        $cart = session()->get('cart', []);

        // Hitung jumlah jika produk sudah ada di keranjang
        $currentQuantity = isset($cart[$product->id])
            ? $cart[$product->id]['quantity']
            : 0;

        if (($currentQuantity + $quantity) > $product->stock_quantity) {
            return back()->with(
                'error',
                'Jumlah melebihi stok yang tersedia. Stok saat ini: '
                    . $product->stock_quantity
            );
        }

        // Tambahkan produk atau perbarui jumlahnya
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'product_name' => $product->product_name,
                'brand' => $product->brand,
                'price' => $product->price,
                'image' => $product->image,
                'size' => $product->size,
                'quantity' => $quantity,
            ];
        }

        // Simpan kembali ke session
        session()->put('cart', $cart);
        session()->save();



        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }
}
