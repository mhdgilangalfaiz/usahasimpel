<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuyerController extends Controller
{
    // Dashboard Buyer
    public function dashboard()
    {
        $buyer = Auth::user();

        $stats = [
            'total_orders' => Order::where('buyer_id', $buyer->id)->count(),
            'pending_orders' => Order::where('buyer_id', $buyer->id)->where('status', 'pending')->count(),
            'completed_orders' => Order::where('buyer_id', $buyer->id)->where('status', 'completed')->count(),
            'total_spent' => Order::where('buyer_id', $buyer->id)->where('status', 'completed')->sum('total_amount'),
        ];

        $recentOrders = Order::where('buyer_id', $buyer->id)
            ->with(['seller', 'items'])
            ->latest()->take(5)->get();

        $featuredProducts = Product::where('status', 'active')
            ->orderBy('total_sold', 'desc')
            ->take(8)->get();

        return view('buyer.dashboard', compact('stats', 'recentOrders', 'featuredProducts'));
    }

    // Browse produk
    public function browseProducts(Request $request)
    {
        $query = Product::where('status', 'active')->with(['seller', 'category']);

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc' => $query->orderBy('price', 'asc'),
                'price_desc' => $query->orderBy('price', 'desc'),
                'popular' => $query->orderBy('total_sold', 'desc'),
                default => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $products = $query->paginate(12);
        $categories = Category::all();

        return view('buyer.products', compact('products', 'categories'));
    }

    // Detail produk
    public function productDetail($id)
    {
        $product = Product::with(['seller.sellerProfile', 'category', 'images', 'reviews.buyer'])
            ->where('status', 'active')
            ->findOrFail($id);

        $product->increment('views');

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->take(4)->get();

        return view('buyer.product-detail', compact('product', 'relatedProducts'));
    }

    // Daftar pesanan buyer
    public function myOrders(Request $request)
    {
        $query = Order::where('buyer_id', Auth::id())->with(['seller', 'items']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10);
        return view('buyer.orders', compact('orders'));
    }

    // Profil buyer
    public function profile()
    {
        $user = Auth::user();
        return view('buyer.profile', compact('user'));
    }

    // Update profil buyer
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
        ]);

        return back()->with('success', 'Profil berhasil diupdate!');
    }
}