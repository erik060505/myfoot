<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;

use Illuminate\Support\Number;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all(); // Mengambil data kategori untuk pilihan select
        $products = Product::with('category')->latest()
            ->paginate(5)
            ->withQueryString();

        $totalPenjualan = (int) Order::where('order_status', 'Paid')->sum('total_price');
        $totalRupiah = $this->formatRupiah($totalPenjualan);

        $totalPesananSelesai = Order::where('order_status', 'Paid')->count();
        // dd($totalPesananSelesai);

        return view('admin', compact('categories', 'products', 'totalRupiah', 'totalPesananSelesai'));
    }

    private function formatRupiah(int|float|null $angka, bool $withDecimal = false): string
    {
        $nilai = (float) ($angka ?? 0);
        $desimal = $withDecimal ? 2 : 0;

        return Number::currency($nilai, in: 'IDR', locale: 'id', precision: $desimal);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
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
            return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan!');
        } catch (\Exception $e) {
            dd($e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = \App\Models\Category::all();

        return view('product.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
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
            ->route('admin.products') // Sesuaikan dengan route halaman admin kamu
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $productId = $product->id;

        $product->delete();

        // Hapus item produk tersebut dari session cart jika ada
        if ($request->hasSession() && $request->session()->has('cart')) {
            $cart = $request->session()->get('cart', []);

            if (array_key_exists($productId, $cart)) {
                unset($cart[$productId]);
                $request->session()->put('cart', $cart);
            }
        }

        return redirect()
            ->back()
            ->with('success', 'Produk berhasil dihapus.');
    }
}
