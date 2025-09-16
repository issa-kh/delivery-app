<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'burger-zinger' => ['burger', 'fire zinger', 'vigee burger', 'zinger'],
            'drinks' => ['espresso', 'lipton', 'Red Bull', 'water'],
            'kids-meals' => ['hot wings', 'mais', 'veggie'],
            'desserts' => ['Magic Cookie-Bar', 'Oreo Frosting', 'Strawberry Crisp']
        ];
        foreach ($categories as $category => $products) {
            $category1 = Category::where('name', '=', $category)->first();
            foreach ($products as $product) {
                $category1->products()->create([
                    'name' => $product,
                    'price' => rand(200, 300),
                    'slug' => Str::slug($product),
                    'sales' => rand(200, 300),
                    'image' => 'storage/products/'.Str::slug($product).'.jpg'

                ]);
            }
        }
    }
}
