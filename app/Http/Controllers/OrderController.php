<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SellerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    // Buat order baru (dari buyer)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id'          => 'required|exists:products,id',
            'quantity'            => 'required|integer|min:1',
            'shipping_name'       => 'required|string|max:255',
            'shipping_phone'      => 'required|string|max:20',
            'shipping_address'    => 'required|string',
            'shipping_city'       => 'required|string|max:100',
            'shipping_postal_code'=> 'nullable|string|max:10',
            'buyer_note'          => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $product = Product::findOrFail($request->product_id);

        // Cek stok
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok produk tidak mencukupi!');
        }

        // Cek min order
        if ($request->quantity < $product->min_order) {
            return back()->with('error', "Minimum pembelian adalah {$product->min_order} {$product->unit}");
        }

        DB::beginTransaction();
        try {
            $subtotal    = $product->price * $request->quantity;
            $totalAmount = $subtotal; // Bisa ditambah ongkir nanti

            // Generate kode order
            $orderCode = 'ORD-' . date('Ymd') . '-' . str_pad(Order::count() + 1, 4, '0', STR_PAD_LEFT);

            // Buat link WhatsApp ke penjual
            $sellerProfile = SellerProfile::where('user_id', $product->seller_id)->first();
            $waMessage = urlencode(
                "Halo, saya ingin memesan:\n" .
                "Produk: {$product->name}\n" .
                "Jumlah: {$request->quantity} {$product->unit}\n" .
                "Kode Order: {$orderCode}\n" .
                "Total: Rp " . number_format($totalAmount, 0, ',', '.')
            );
            $whatsappLink = "https://wa.me/{$sellerProfile->whatsapp_number}?text={$waMessage}";

            // Simpan order
            $order = Order::create([
                'order_code'           => $orderCode,
                'buyer_id'             => Auth::id(),
                'seller_id'            => $product->seller_id,
                'subtotal'             => $subtotal,
                'shipping_cost'        => 0,
                'total_amount'         => $totalAmount,
                'status'               => 'pending',
                'shipping_name'        => $request->shipping_name,
                'shipping_phone'       => $request->shipping_phone,
                'shipping_address'     => $request->shipping_address,
                'shipping_city'        => $request->shipping_city,
                'shipping_postal_code' => $request->shipping_postal_code,
                'buyer_note'           => $request->buyer_note,
                'whatsapp_link'        => $whatsappLink,
            ]);

            // Simpan item order
            OrderItem::create([
                'order_id'      => $order->id,
                'product_id'    => $product->id,
                'product_name'  => $product->name,
                'product_price' => $product->price,
                'quantity'      => $request->quantity,
                'unit'          => $product->unit,
                'subtotal'      => $subtotal,
            ]);

            // Kurangi stok
            $product->decrement('stock', $request->quantity);

            DB::commit();

            return redirect()->route('buyer.orders.show', $order->id)
                ->with('success', "Order berhasil dibuat! Silakan hubungi penjual via WhatsApp.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    // Detail order
    public function show($id)
    {
        $user  = Auth::user();
        $order = Order::with(['items.product', 'buyer', 'seller.sellerProfile'])
            ->where(function ($query) use ($user) {
                $query->where('buyer_id', $user->id)
                      ->orWhere('seller_id', $user->id);
            })
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    // Batalkan order (oleh buyer)
    public function cancel(Request $request, $id)
    {
        $order = Order::where('buyer_id', Auth::id())
            ->whereIn('status', ['pending', 'confirmed'])
            ->findOrFail($id);

        $order->update([
            'status'        => 'cancelled',
            'cancel_reason' => $request->cancel_reason ?? 'Dibatalkan oleh pembeli',
            'cancelled_at'  => now(),
        ]);

        // Kembalikan stok
        foreach ($order->items as $item) {
            $item->product->increment('stock', $item->quantity);
        }

        return redirect()->route('buyer.orders')
            ->with('success', 'Order berhasil dibatalkan.');
    }
}
