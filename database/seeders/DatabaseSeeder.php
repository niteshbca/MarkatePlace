<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Area;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        $user = User::firstOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        $country = Country::firstOrCreate(['name' => 'India', 'code' => 'IN']);
        
        $state1 = State::firstOrCreate(['name' => 'Maharashtra', 'country_id' => $country->id]);
        $state2 = State::firstOrCreate(['name' => 'Delhi', 'country_id' => $country->id]);

        $mumbai = City::firstOrCreate(['name' => 'Mumbai', 'slug' => 'mumbai', 'state_id' => $state1->id]);
        $pune = City::firstOrCreate(['name' => 'Pune', 'slug' => 'pune', 'state_id' => $state1->id]);
        $delhi = City::firstOrCreate(['name' => 'New Delhi', 'slug' => 'new-delhi', 'state_id' => $state2->id]);

        $catVehicles = Category::firstOrCreate(['name' => 'Vehicles', 'slug' => 'vehicles']);
        $catElectronics = Category::firstOrCreate(['name' => 'Electronics', 'slug' => 'electronics']);
        $catRealEstate = Category::firstOrCreate(['name' => 'Real Estate', 'slug' => 'real-estate']);

        $faker = \Faker\Factory::create();

        for ($i = 0; $i < 50; $i++) {
            $name = rtrim($faker->sentence(3), '.');
            $category = $faker->randomElement([$catVehicles, $catElectronics, $catRealEstate]);
            $basePrice = $category->id === $catVehicles->id ? 500000 : ($category->id === $catRealEstate->id ? 5000000 : 5000);
            
            $city = $faker->randomElement([$mumbai, $pune, $delhi]);
            
            Product::firstOrCreate([
                'slug' => Str::slug($name) . '-' . $i
            ], [
                'name' => $name,
                'description' => $faker->paragraphs(3, true),
                'price' => $basePrice + $faker->numberBetween(1000, 100000),
                'user_id' => $faker->randomElement([$admin->id, $user->id]),
                'category_id' => $category->id,
                'country_id' => $country->id,
                'state_id' => $city->state_id,
                'city_id' => $city->id,
                'status' => 'active'
            ]);
        }
    }
}
