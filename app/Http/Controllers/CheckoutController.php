<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Membuat order dan Snap Token.
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:30',
            'customer_address' => 'required|string|max:1000',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang masih kosong.');
        }

        try {
            // Ambil produk dari database, bukan dari harga session.
            $products = Product::whereIn('id', array_keys($cart))
                ->get()
                ->keyBy('id');

            $totalAmount = 0;
            $itemDetails = [];

            foreach ($cart as $id => $item) {
                $product = $products->get($id);
                $quantity = (int) ($item['quantity'] ?? 0);

                if (!$product || $quantity < 1) {
                    throw new \Exception('Produk dalam keranjang tidak valid.');
                }

                if ($quantity > $product->stock_quantity) {
                    throw new \Exception(
                        'Stok produk ' . $product->product_name .
                            ' tidak mencukupi.'
                    );
                }

                // Harga diambil dari database.
                $price = (int) $product->price;
                $subtotal = $price * $quantity;

                $totalAmount += $subtotal;

                $itemDetails[] = [
                    'id' => (string) $product->id,
                    'price' => $price,
                    'quantity' => $quantity,
                    'name' => substr($product->product_name, 0, 50),
                ];
            }

            if ($totalAmount < 1) {
                throw new \Exception('Total pembayaran tidak valid.');
            }

            // Buat Order dan Order Items dalam transaksi database.
            $order = DB::transaction(function () use (
                $request,
                $cart,
                $products,
                $totalAmount
            ) {
                $order = Order::create([
                    'customer_id' => Auth::id(),
                    'order_date' => now(),
                    'total_price' => $totalAmount,
                    'order_status' => 'Pending',
                    'customer_name' => $request->customer_name,
                    'customer_phone' => $request->customer_phone,
                    'customer_address' => $request->customer_address,
                ]);

                foreach ($cart as $id => $item) {
                    $product = $products->get($id);
                    $quantity = (int) $item['quantity'];
                    $price = (int) $product->price;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_price' => $price,
                        'subtotal' => $price * $quantity,
                    ]);
                }

                return $order;
            });

            // Konfigurasi Midtrans Sandbox.
            Config::$serverKey = config('services.midtrans.server_key');
            Config::$isProduction = config('services.midtrans.is_production');
            Config::$isSanitized = true;
            Config::$is3ds = true;

            // Membuat ID transaksi unik untuk Midtrans.
            $randomCode = strtoupper(Str::random(8));

            $midtransOrderId = 'MYFOOT-' . $order->id . '-' . $randomCode;
            $order->update([
            'midtrans_order_id' => $midtransOrderId,
        ]);

            $params = [
                'transaction_details' => [
                    'order_id' => $midtransOrderId,
                    'gross_amount' => (int) $order->total_price,
                ],

                'customer_details' => [
                    'first_name' => $request->customer_name,
                    'email' => Auth::user()->email,
                    'phone' => $request->customer_phone,
                ],

                'item_details' => $itemDetails,
            ];

            // Generate Snap Token.
            $snapToken = Snap::getSnapToken($params);

            $order->update([
                'snap_token' => $snapToken,
            ]);

            // Cart tidak dihapus dulu agar bisa dipulihkan
            // jika customer belum menyelesaikan pembayaran.

            return view('checkout.payment', [
                'order' => $order,
                'snapToken' => $snapToken,
                'clientKey' => config('services.midtrans.client_key'),
            ]);
        } catch (\Throwable $e) {

            Log::error('Checkout MYFOOT error: ' . $e->getMessage());

            return redirect()
                ->route('home')
                ->with('error', 'Terjadi kesalahan saat memproses pembayaran.');
        }
    }

    /**
     * Webhook / notification dari Midtrans.
     */
    public function notification()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');

        try {
            $notification = new Notification();

            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status;
            $midtransOrderId = $notification->order_id;
            $paymentType = $notification->payment_type;
            $transactionId = $notification->transaction_id;

                    $order = Order::where('midtrans_order_id', $midtransOrderId)
                    ->first();

                    if (!$order) {
                    return response()->json([
                    'message' => 'Order not found'
                    ], 404);
        }

                $orderId = $order->id;

            DB::transaction(function () use (
                $orderId,
                $transactionStatus,
                $fraudStatus,
                $paymentType,
                $transactionId
            ) {
                $order = Order::with('orderItems')
                    ->lockForUpdate()
                    ->find($orderId);

                if (!$order) {
                    return;
                }

                // Jangan proses ulang order yang sudah dibayar.
                if ($order->order_status === 'Paid') {
                    return;
                }

                if (
                    $transactionStatus === 'capture' &&
                    $fraudStatus === 'accept'
                ) {
                    $this->completePayment(
                        $order,
                        $paymentType,
                        $transactionId
                    );
                } elseif ($transactionStatus === 'settlement') {
                    $this->completePayment(
                        $order,
                        $paymentType,
                        $transactionId
                    );
                } elseif ($transactionStatus === 'pending') {
                    $order->update([
                        'order_status' => 'Pending',
                        'payment_type' => $paymentType,
                        'transaction_id' => $transactionId,
                    ]);
                } elseif (
                    in_array($transactionStatus, ['expire', 'cancel', 'deny'])
                ) {
                    $order->update([
                        'order_status' => ucfirst($transactionStatus),
                        'payment_type' => $paymentType,
                        'transaction_id' => $transactionId,
                    ]);
                }
            });

            return response()->json(['message' => 'Notification processed']);
        } catch (\Throwable $e) {
            Log::error('Midtrans notification error: ' . $e->getMessage());

            return response()->json(['message' => 'Notification failed'], 500);
        }
    }

    /**
     * Proses pembayaran sukses dan kurangi stok.
     */
    private function completePayment($order, $paymentType, $transactionId)
    {
        // Pastikan stok cukup sebelum mengurangi stok.
        foreach ($order->orderItems as $item) {
            $product = Product::lockForUpdate()->find($item->product_id);

            if (!$product || $product->stock_quantity < $item->quantity) {
                throw new \Exception('Stok tidak mencukupi saat pembayaran.');
            }
        }

        // Kurangi stok setelah pembayaran dikonfirmasi.
        foreach ($order->orderItems as $item) {
            $product = Product::lockForUpdate()->find($item->product_id);

            $product->decrement('stock_quantity', $item->quantity);
        }

        $order->update([
            'order_status' => 'Paid',
            'payment_type' => $paymentType,
            'transaction_id' => $transactionId,
            'paid_at' => now(),
        ]);
    }
}
