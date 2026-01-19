<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
class DemoStoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $cats = [
        'Power Tools',
        'Safety & PPE',
        'Electricals',
        'Hardware',
        'Cleaning Supplies',
    ];

    foreach ($cats as $c) {
        $cat = Category::create([
            'name' => $c,
            'slug' => Str::slug($c),
            'is_active' => true,
        ]);

        for ($i=1; $i<=8; $i++) {
            $name = "{$c} Product {$i}";
            Product::create([
                'category_id' => $cat->id,
                'name' => $name,
                'slug' => Str::slug($name).'-'.rand(1000,9999),
                'description' => "Demo description for {$name}.",
                'price' => rand(199, 9999),
                'is_active' => true,
            ]);
        }
    }
}
}
