<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use App\Models\City;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products'   => Product::count(),
            'active_products'  => Product::where('status', 'active')->count(),
            'total_users'      => User::where('is_admin', false)->count(),
            'total_categories' => Category::count(),
        ];

        $recentProducts = Product::with(['user', 'city', 'category'])->latest()->take(10)->get();
        $recentUsers    = User::where('is_admin', false)->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentProducts', 'recentUsers'));
    }

    // ─── Products ─────────────────────────────────────────────

    public function products(Request $request)
    {
        $query = Product::with(['user', 'city', 'category']);

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->latest()->paginate(20)->withQueryString();
        return view('admin.products', compact('products'));
    }

    public function editProduct($id)
    {
        $product    = Product::with(['category', 'city'])->findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $cities     = City::orderBy('name')->get();
        return view('admin.product_edit', compact('product', 'categories', 'cities'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'city_id'     => 'required|exists:cities,id',
            'status'      => 'required|in:active,inactive',
        ]);

        $product->update($validated);

        return redirect()->route('admin.products')->with('success', 'Listing "' . $product->name . '" updated successfully!');
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();
        return back()->with('success', 'Listing "' . $name . '" deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->status = $product->status === 'active' ? 'inactive' : 'active';
        $product->save();
        return back()->with('success', 'Status updated to "' . $product->status . '".');
    }

    // ─── Users ────────────────────────────────────────────────

    public function users(Request $request)
    {
        $query = User::where('is_admin', false);

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('email', 'like', '%' . $request->q . '%');
            });
        }

        $users = $query->withCount('products')->latest()->paginate(20)->withQueryString();
        return view('admin.users', compact('users'));
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->is_admin) {
            return back()->with('error', 'Cannot delete an admin account.');
        }
        $name = $user->name;
        $user->delete();
        return back()->with('success', 'User "' . $name . '" deleted successfully.');
    }

    public function toggleAdmin($id)
    {
        $user = User::findOrFail($id);
        $user->is_admin = !$user->is_admin;
        $user->save();
        return back()->with('success', 'User admin status updated.');
    }

    // ─── Categories ────────────────────────────────────────────

    public function categories()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.categories', compact('categories'));
    }
}
