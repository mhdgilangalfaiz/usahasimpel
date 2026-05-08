<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SellerController extends Controller
{
    // Dashboard Seller
    public function dashboard()
    {
        $seller = Auth::user();

        $stats = [
            'total_products' => Product::where('seller_id', $seller->id)->count(),
            'total_orders' => Order::where('seller_id', $seller->id)->count(),
            'pending_orders' => Order::where('seller_id', $seller->id)->where('status', 'pending')->count(),
            'total_revenue' => Order::where('seller_id', $seller->id)->where('status', 'completed')->sum('total_amount'),
        ];

        $recentOrders = Order::where('seller_id', $seller->id)
            ->with(['buyer', 'items'])
            ->latest()->take(5)->get();

        $topProducts = Product::where('seller_id', $seller->id)
            ->orderBy('total_sold', 'desc')
            ->take(5)->get();

        return view('seller.dashboard', compact('stats', 'recentOrders', 'topProducts'));
    }

    // Daftar order masuk
    public function orders(Request $request)
    {
        $query = Order::where('seller_id', Auth::id())->with(['buyer', 'items']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10);
        return view('seller.orders', compact('orders'));
    }

    // Update status order
    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::where('seller_id', Auth::id())->findOrFail($id);

        $request->validate([
            'status' => 'required|in:confirmed,processing,shipped,completed,cancelled',
        ]);

        $timestamps = [
            'confirmed' => 'confirmed_at',
            'shipped' => 'shipped_at',
            'delivered' => 'delivered_at',
            'completed' => 'completed_at',
            'cancelled' => 'cancelled_at',
        ];

        $data = ['status' => $request->status];

        if (isset($timestamps[$request->status])) {
            $data[$timestamps[$request->status]] = now();
        }

        $order->update($data);

        return back()->with('success', 'Status pesanan berhasil diupdate!');
    }

    // Profil toko
    public function profile()
    {
        $user = Auth::user();
        $seller = $user->sellerProfile;
        return view('seller.profile', compact('user', 'seller'));
    }

    // Update profil toko
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'store_name' => 'required|string|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'store_city' => 'required|string|max:100',
            'store_description' => 'nullable|string|max:500',
            'store_banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        $sellerData = [
            'store_name' => $request->store_name,
            'whatsapp_number' => $request->whatsapp_number,
            'store_city' => $request->store_city,
            'store_description' => $request->store_description,
        ];

        if ($request->hasFile('store_banner')) {
            if ($user->sellerProfile->store_banner) {
                Storage::disk('public')->delete($user->sellerProfile->store_banner);
            }
            $sellerData['store_banner'] = $request->file('store_banner')->store('banners', 'public');
        }

        $user->sellerProfile()->update($sellerData);

        return back()->with('success', 'Profil toko berhasil diupdate!');
    }
}