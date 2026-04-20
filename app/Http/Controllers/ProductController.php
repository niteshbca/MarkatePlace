<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\City;
use App\Services\ProductService;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        $user = Auth::user();
        $products = $user->products()->with(['category', 'city'])->latest()->paginate(10);
        
        return view('dashboard', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $cities = City::all();
        
        return view('products.create', compact('categories', 'cities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|string',
            'new_category' => 'required_if:category_id,new|nullable|string|max:255',
            'city_id' => 'required|string',
            'new_city' => 'required_if:city_id,new|nullable|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $this->productService->storeProduct($validated, $request->file('images'), Auth::user());

        return redirect()->route('dashboard')->with('success', 'Product listed successfully!');
    }
}
