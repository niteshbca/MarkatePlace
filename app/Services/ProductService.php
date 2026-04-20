<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\City;
use App\Models\State;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

class ProductService
{
    /**
     * Store a new product with images
     */
    public function storeProduct(array $data, array $images = null, $user)
    {
        // Handle Category
        if ($data['category_id'] === 'new' && !empty($data['new_category'])) {
            $category = Category::firstOrCreate(
                ['name' => $data['new_category']],
                ['slug' => Str::slug($data['new_category'])]
            );
            $categoryId = $category->id;
        } else {
            $categoryId = $data['category_id'];
        }

        // Handle City
        if ($data['city_id'] === 'new' && !empty($data['new_city'])) {
            $city = City::firstOrCreate(
                ['name' => $data['new_city']],
                [
                    'slug' => Str::slug($data['new_city']),
                    'state_id' => State::first()?->id ?? 1
                ]
            );
            $cityId = $city->id;
        } else {
            $cityId = $data['city_id'];
        }

        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        $count = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $count++;
        }

        $product = Product::create([
            'user_id' => $user->id,
            'category_id' => $categoryId,
            'city_id' => $cityId,
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'],
            'price' => $data['price'],
            'status' => 'active'
        ]);

        if ($images) {
            foreach ($images as $index => $image) {
                if ($image instanceof UploadedFile) {
                    $path = $image->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0
                    ]);
                }
            }
        }

        return $product;
    }
}
