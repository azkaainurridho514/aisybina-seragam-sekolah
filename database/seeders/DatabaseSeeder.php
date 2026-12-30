<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Master;
use App\Models\ProductImage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'aisybinaberkahjaya@gmail.com',
            'password' => Hash::make('@i5yb!na3xp0r7'),
        ]);
        Master::create([
            "name"=> "Aisybina Seragam Sekolah",
            "header_slug"=> "Seragam Sekolah Berkualitas untuk Kebutuhan Institusi Anda",
            "footer_slug"=> "Penyedia seragam sekolah untuk kebutuhan SD, SMP, SMA, muslim, pramuka, dan olahraga.",
            "description"=> "Aisybina menyediakan seragam sekolah SD, SMP, SMA, seragam muslim, pramuka, dan olahraga dengan bahan nyaman dan jahitan rapi untuk kebutuhan sekolah maupun distributor.",
            "image_header"=> "",
            "about_us"=> "Aisybina adalah penyedia seragam sekolah yang melayani kebutuhan sekolah, orang tua, dan distributor. Kami fokus pada kualitas bahan, kerapian jahitan, dan konsistensi ukuran untuk setiap produk yang kami sediakan.",
            "whatsapp"=> "082130592516",
            // "shopee"=> "xxxxxxxxxxxxxxx",
            // "tiktok"=> "xxxxxxxxxxxxxxx",
            // "facebook"=> "xxxxxxxxxxxxxxx",
            "address"=> "Jl. Suropati Raya, Tegal Gubug Lor, Arjawinangun, Cirebon, West Java, Indonesia",
        ]);

        //  $catalog = [
        //     'Outdoor Furniture' => [
        //         ['Teak Outdoor Dining Chair', 85],
        //         ['Teak Garden Bench', 220],
        //         ['Outdoor Dining Table', 350],
        //         ['Teak Sun Lounger', 275],
        //         ['Garden Coffee Table', 120],
        //         ['Outdoor Folding Chair', 65],
        //         ['Teak Patio Sofa', 480],
        //     ],

        //     'Indoor Furniture' => [
        //         ['Minimalist Teak Dining Table', 420],
        //         ['Solid Wood Dining Chair', 95],
        //         ['Wooden TV Cabinet', 310],
        //         ['Teak Coffee Table', 180],
        //         ['Wooden Bookshelf', 240],
        //         ['Modern Console Table', 195],
        //         ['Solid Wood Bed Frame', 650],
        //         ['Wooden Side Table', 110],
        //         ['Minimalist Wardrobe', 720],
        //     ],

        //     'Home Decor' => [
        //         ['Handcrafted Wooden Tray', 28],
        //         ['Decorative Wood Bowl', 35],
        //         ['Wooden Wall Clock', 45],
        //         ['Handcrafted Candle Holder', 18],
        //         ['Wooden Picture Frame', 22],
        //         ['Decorative Wooden Vase', 38],
        //     ],

        //     'Kitchenware' => [
        //         ['Teak Cutting Board', 25],
        //         ['Wooden Serving Spoon Set', 15],
        //         ['Teak Serving Platter', 32],
        //         ['Wooden Salad Bowl', 28],
        //         ['Wooden Kitchen Utensil Holder', 20],
        //         ['Wooden Serving Board', 30],
        //         ['Handcrafted Wooden Spatula', 8],
        //         ['Teak Salt and Pepper Grinder', 24],
        //     ],

        //     'Wooden Crafts' => [
        //         ['Handcrafted Wooden Sculpture', 75],
        //         ['Traditional Wooden Mask', 55],
        //         ['Wooden Jewelry Box', 42],
        //         ['Handcrafted Wooden Figurine', 30],
        //         ['Wooden Desk Organizer', 35],
        //         ['Carved Wooden Panel', 95],
        //         ['Handcrafted Wooden Chess Set', 80],
        //         ['Wooden Gift Box', 25],
        //         ['Decorative Wooden Letter', 12],
        //         ['Handcrafted Wooden Coaster Set', 16],
        //     ],
        // ];

        // foreach ($catalog as $categoryName => $products) {
        //     $category = Category::firstOrCreate(['name' => $categoryName]);

        //     foreach ($products as [$name, $price]) {
        //          $slug  = Str::slug($name);
        //         $product = Product::firstOrCreate(
        //             ['name' => $name],
        //             [
        //                 'category_id' => $category->id,
        //                 'description' => "High-quality {$name}, crafted for international export.",
        //                 'price'       => $price . '0000',
        //                 'is_active'   => true,
        //                 'slug'        => $slug,
        //             ]
        //         );

        //         $total = 3 + (crc32($name) % 3);
               

        //         for ($i = 1; $i <= $total; $i++) {
        //             ProductImage::firstOrCreate([
        //                 'product_id' => $product->id,
        //                 'path'       => "https://picsum.photos/seed/{$slug}-{$i}/800/800",
        //             ]);
        //         }
        //     }
        // }

        
    }
}
