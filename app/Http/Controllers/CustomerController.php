<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $recentOrders = Transaction::where('user_id', $user->id)
            ->with('details.product')
            ->latest()
            ->take(5)
            ->get();

        $totalOrders = Transaction::where('user_id', $user->id)->count();
        $totalSpent = Transaction::where('user_id', $user->id)->sum('total_amount');
        $pendingOrders = Transaction::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        return view('customer.dashboard', compact(
            'recentOrders',
            'totalOrders',
            'totalSpent',
            'pendingOrders'
        ));
    }

    public function products(Request $request)
    {
        $query = Product::with('category')->where('stock', '>', 0);

        // Search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Sort
        $sort = $request->get('sort', 'name');
        $direction = $request->get('direction', 'asc');

        if ($sort === 'price') {
            $query->orderBy('price', $direction);
        } elseif ($sort === 'newest') {
            $query->latest();
        } else {
            $query->orderBy('name', $direction);
        }

        $products = $query->paginate(12);
        $categories = Category::all();

        return view('customer.products', compact('products', 'categories'));
    }

    public function productShow($id)
    {
        $product = Product::with('category')->findOrFail($id);
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $id)
            ->where('stock', '>', 0)
            ->take(4)
            ->get();

        return view('customer.product-show', compact('product', 'relatedProducts'));
    }

    public function orders()
    {
        $user = auth()->user();
        $orders = Transaction::where('user_id', $user->id)
            ->with('details.product')
            ->latest()
            ->paginate(10);

        return view('customer.orders', compact('orders'));
    }

    public function orderShow($id)
    {
        $user = auth()->user();
        $order = Transaction::where('user_id', $user->id)
            ->with('details.product')
            ->findOrFail($id);

        return view('customer.order-show', compact('order'));
    }

    public function orderReceipt($id)
    {
        $user = auth()->user();
        $transaction = Transaction::where('user_id', $user->id)
            ->with('details.product', 'user')
            ->findOrFail($id);

        $setting = \App\Models\Setting::first();

        return view('customer.receipt', compact('transaction', 'setting'));
    }
}
