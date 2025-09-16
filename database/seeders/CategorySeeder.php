<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['burger-zinger','drinks','kids-meals','desserts'];
        foreach($categories as $category){
            Category::create([
                'name' => $category,
                'image' => 'storage/categories/'.Str::slug($category).'.jpg'
            ]);
        
        }
    }
}
