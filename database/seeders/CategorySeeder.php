<?php
namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Shop;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{

public function run(): void
{
    $defaultCategories = [
        'Home & Fashion',
        'Books',
        'Sports',
        'Electronics',
    ];

    Shop::all()->each(function ($shop) use ($defaultCategories) {
        foreach ($defaultCategories as $name) {
            // We search ONLY by shop and name. 
            // We do NOT search by slug because the package generates that for us.
            Category::updateOrCreate(
                [
                    'shop_id' => $shop->id,
                    'name'    => $name,
                ],
                [
                    // If you have a parent category logic, you'd put category_id here
                    'category_id' => null, 
                ]
            );
        }
    });
}




    // public function run(): void
    // {
    //     $defaultCategories = [
    //         'Home & Fashion',
    //         'Books',
    //         'Sports',
    //         'Electronics',
    //     ];

    //     Shop::all()->each(function ($shop) use ($defaultCategories) {
    //         foreach ($defaultCategories as $name) {
    //             $slug = Str::slug($name);

    //             Category::updateOrCreate(
    //                 [
    //                     'shop_id' => $shop->id,
    //                     'name'    => $name, // ✅ respects DB unique constraint
    //                 ],
    //                 [
    //                     'slug' => $slug,   // ✅ ensures slug consistency
    //                 ]
    //             );
    //         }
    //     });
    // }
}
