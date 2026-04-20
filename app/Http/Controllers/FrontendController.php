<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\City;
use App\Models\Product;

class FrontendController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $cities = City::all();
        $recentProducts = Product::with(['category', 'city', 'images'])->where('status', 'active')->latest()->take(12)->get();
        
        return view('frontend.home', compact('categories', 'cities', 'recentProducts'));
    }

    public function search(Request $request)
    {
        $query = Product::with(['category', 'city', 'images'])->where('status', 'active');
        $this->applyFilters($query, $request);

        $products = $query->latest()->paginate(12)->withQueryString();
        
        return view('frontend.listings', [
            'title' => 'Search Results',
            'products' => $products
        ]);
    }

    public function category(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $query = Product::with(['city', 'images', 'category'])->where('category_id', $category->id)->where('status', 'active');
        $this->applyFilters($query, $request);
        
        $products = $query->latest()->paginate(12)->withQueryString();
        
        return view('frontend.listings', [
            'title' => $category->name . ' Listings',
            'products' => $products
        ]);
    }

    public function city(Request $request, $slug)
    {
        $city = City::where('slug', $slug)->firstOrFail();
        $query = Product::with(['category', 'city', 'images'])->where('city_id', $city->id)->where('status', 'active');
        $this->applyFilters($query, $request);
        
        $products = $query->latest()->paginate(12)->withQueryString();
        
        return view('frontend.listings', [
            'title' => 'Listings in ' . $city->name,
            'products' => $products
        ]);
    }

    public function cityCategory(Request $request, $citySlug, $categorySlug)
    {
        $city = City::where('slug', $citySlug)->firstOrFail();
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        
        $query = Product::with(['category', 'city', 'images'])
            ->where('city_id', $city->id)
            ->where('category_id', $category->id)
            ->where('status', 'active');
            
        $this->applyFilters($query, $request);
        
        $products = $query->latest()->paginate(12)->withQueryString();
            
        return view('frontend.listings', [
            'title' => $category->name . ' in ' . $city->name,
            'products' => $products
        ]);
    }

    public function product($slug)
    {
        $product = Product::with(['category', 'city', 'user', 'images'])->where('slug', $slug)->firstOrFail();
        
        // Similar products in same category
        $similarProducts = Product::with(['city', 'images'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->take(4)
            ->get();
            
        return view('frontend.product', compact('product', 'similarProducts'));
    }

    private function applyFilters($query, Request $request)
    {
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }
    }
}
