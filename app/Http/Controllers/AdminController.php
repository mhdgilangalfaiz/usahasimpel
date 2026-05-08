<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Dashboard Admin
    public function dashboard()
    {
        $stats = [
            'total_users'    => User::where('role', '!=', 'admin')->count(),
            'total_buyers'   => User::where('role', 'buyer')->count(),
            'total_sellers'  => User::where('role', 'seller')->count(),
            'total_products' => Product::count(),
            'total_orders'   => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'revenue_today'  => Order::whereDate('created_at', today())
                                     ->where('status', 'completed')
                                     ->sum('total_amount'),
        ];

        $recentOrders = Order::with(['buyer', 'seller'])
            ->latest()->take(10)->get();

        $recentUsers = User::where('role', '!=', 'admin')
            ->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentUsers'));
    }

    // ==========================================
    // USER MANAGEMENT
    // ==========================================

    public function users(Request $request)
    {
        $query = User::where('role', '!=', 'admin');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $users = $query->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function userDetail($id)
    {
        $user = User::with(['sellerProfile', 'orders'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        $user->status = $user->status === 'active' ? 'banned' : 'active';
        $user->save();

        $message = $user->status === 'active' ? 'User berhasil diaktifkan.' : 'User berhasil diblokir.';
        return back()->with('success', $message);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }

    // ==========================================
    // PRODUCT MANAGEMENT
    // ==========================================

    public function products(Request $request)
    {
        $query = Product::with(['seller', 'category']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $products = $query->latest()->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function toggleProductStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->status = $product->status === 'active' ? 'inactive' : 'active';
        $product->save();

        $message = $product->status === 'active' ? 'Produk diaktifkan.' : 'Produk dinonaktifkan.';
        return back()->with('success', $message);
    }

    public function deleteProduct($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    // ==========================================
    // ORDER MANAGEMENT
    // ==========================================

    public function orders(Request $request)
    {
        $query = Order::with(['buyer', 'seller']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::with(['items.product', 'buyer', 'seller'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    // ==========================================
    // REPORTS
    // ==========================================

    public function reports()
    {
        // Penjualan per bulan (6 bulan terakhir)
        $monthlySales = Order::where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(total_amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')->orderBy('month')
            ->get();

        // Top produk terlaris
        $topProducts = Product::orderBy('total_sold', 'desc')->take(10)->get();

        // Top seller
        $topSellers = User::where('role', 'seller')
            ->withCount('sellerOrders')
            ->orderBy('seller_orders_count', 'desc')
            ->take(10)->get();

        return view('admin.reports', compact('monthlySales', 'topProducts', 'topSellers'));
    }
}
