<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sellers = Seller::factory(5)->create();
        $categories = collect(range(1, 5))
            ->map(function (): Category {
                $name = fake()->unique()->word();

                return Category::create([
                    'name' => $name,
                    'slug' => Category::uniqueSlug($name),
                ]);
            });

        Product::factory(25)->make()->each(function (Product $product) use ($sellers, $categories): void {
            $product->seller_id = $sellers->random()->id;
            $product->category_id = $categories->random()->id;
            $product->save();
        });
    }
}
