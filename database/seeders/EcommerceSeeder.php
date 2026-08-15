<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class EcommerceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Seed Brands
        $brandNames = ['Apple', 'Samsung', 'Sony', 'Nike', 'Adidas', 'Puma', 'LG', 'Dell', 'HP', 'Canon', 'Panasonic', 'Rolex'];
        $brandIds = [];

        foreach ($brandNames as $bName) {
            $brand = Brand::create([
                'name' => $bName,
                'slug' => Str::slug($bName),
                'logo' => 'https://picsum.photos/200/100?random=' . rand(1, 100),
                'status' => true,
                'is_featured' => rand(0, 1) === 1,
            ]);
            $brandIds[] = $brand->id;
        }

        $categoriesData = [
            'Electronics' => ['Smartphones', 'Laptops & Computers', 'Headphones & Audio'],
            'Fashion & Apparel' => ["Men's Clothing", "Women's Clothing", 'Shoes & Footwear'],
            'Home & Kitchen' => ['Kitchen Appliances', 'Furniture', 'Home Decor'],
            'Sports & Fitness' => ['Gym Equipment', 'Sportswear', 'Outdoor Gear'],
            'Beauty & Personal Care' => ['Skincare', 'Haircare', 'Makeup'],
            'Books & Stationery' => ['Fiction & Non-Fiction', 'Office Supplies', 'Art Materials'],
            'Toys & Games' => ['Board Games', 'Action Figures', 'Puzzles'],
            'Automotive & Tools' => ['Car Accessories', 'Hand Tools', 'Power Tools'],
            'Health & Wellness' => ['Vitamins & Supplements', 'Fitness Trackers', 'Personal Health'],
            'Jewelry & Accessories' => ['Watches', 'Necklaces & Rings', 'Bags & Wallets'],
        ];

        $subCategoryPairs = [];

        foreach ($categoriesData as $catName => $subCats) {
            $category = Category::create([
                'name' => $catName,
                'slug' => Str::slug($catName),
                'image' => 'https://picsum.photos/600/400?random=' . rand(1, 100),
                'status' => true,
            ]);

            foreach ($subCats as $subCatName) {
                $subCategory = SubCategory::create([
                    'category_id' => $category->id,
                    'name' => $subCatName,
                    'slug' => Str::slug($subCatName),
                    'status' => true,
                ]);

                $subCategoryPairs[] = [
                    'category_id' => $category->id,
                    'sub_category_id' => $subCategory->id,
                ];
            }
        }

        $now = now();
        $products = [];
        $totalProducts = 1000;

        for ($i = 1; $i <= $totalProducts; $i++) {
            $pair = $subCategoryPairs[array_rand($subCategoryPairs)];
            $name = ucfirst($faker->words(rand(2, 4), true)) . ' ' . rand(100, 999);
            $price = $faker->randomFloat(2, 10, 999);
            $hasSale = rand(0, 1) === 1;
            $salePrice = $hasSale ? round($price * rand(70, 95) / 100, 2) : null;
            $brandId = $brandIds[array_rand($brandIds)];

            $products[] = [
                'category_id' => $pair['category_id'],
                'sub_category_id' => $pair['sub_category_id'],
                'brand_id' => $brandId,
                'name' => $name,
                'slug' => Str::slug($name) . '-' . $i,
                'description' => $faker->paragraph(rand(2, 4)),
                'price' => $price,
                'sale_price' => $salePrice,
                'sku' => 'PRD-' . strtoupper(Str::random(6)) . '-' . $i,
                'quantity' => rand(0, 150),
                'image' => 'https://picsum.photos/600/600?random=' . (($i % 100) + 1),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($products) >= 200) {
                DB::table('products')->insert($products);
                $products = [];
            }
        }

        if (!empty($products)) {
            DB::table('products')->insert($products);
        }

        // Seed Sample Coupons
        \App\Models\Coupon::create([
            'code' => 'WELCOME20',
            'discount_type' => 'percent',
            'discount_value' => 20,
            'min_purchase' => 50,
            'max_discount' => 100,
            'start_date' => now(),
            'end_date' => now()->addMonths(3),
            'total_use_limit' => 500,
            'status' => true,
        ]);

        \App\Models\Coupon::create([
            'code' => 'FLAT15',
            'discount_type' => 'fixed',
            'discount_value' => 15,
            'min_purchase' => 30,
            'start_date' => now(),
            'end_date' => now()->addMonths(6),
            'total_use_limit' => 200,
            'status' => true,
        ]);

        // Seed Sample Customers
        $customerRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Customer']);
        $customerUsers = [];

        for ($c = 1; $c <= 10; $c++) {
            $cust = \App\Models\User::create([
                'name' => $faker->name,
                'email' => "customer{$c}@example.com",
                'phone' => $faker->phoneNumber,
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'status' => true,
                'email_verified_at' => now(),
            ]);
            $cust->assignRole($customerRole);
            $customerUsers[] = $cust;
        }

        // Seed Sample Orders
        $allProducts = \App\Models\Product::take(50)->get();
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $paymentStatuses = ['pending', 'paid', 'paid', 'paid', 'refunded'];

        for ($o = 1; $o <= 25; $o++) {
            $numItems = rand(1, 4);
            $selectedProducts = $allProducts->random($numItems);
            $assignedCustomer = $customerUsers[array_rand($customerUsers)];

            $subtotal = 0;
            $itemsData = [];

            foreach ($selectedProducts as $p) {
                $qty = rand(1, 3);
                $itemTotal = $p->price * $qty;
                $subtotal += $itemTotal;

                $itemsData[] = [
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'price' => $p->price,
                    'quantity' => $qty,
                    'total' => $itemTotal,
                ];
            }

            $shippingCost = rand(5, 15);
            $grandTotal = $subtotal + $shippingCost;
            $st = $statuses[array_rand($statuses)];
            $paySt = $paymentStatuses[array_rand($paymentStatuses)];

            $order = \App\Models\Order::create([
                'order_number' => 'ORD-' . date('Y') . '-' . str_pad($o, 5, '0', STR_PAD_LEFT),
                'user_id' => $assignedCustomer->id,
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'coupon_code' => null,
                'shipping_cost' => $shippingCost,
                'grand_total' => $grandTotal,
                'payment_method' => rand(0, 1) ? 'cod' : 'stripe',
                'payment_status' => $paySt,
                'order_status' => $st,
                'shipping_name' => $assignedCustomer->name,
                'shipping_email' => $assignedCustomer->email,
                'shipping_phone' => $assignedCustomer->phone,
                'shipping_address' => $faker->streetAddress,
                'shipping_city' => $faker->city,
                'shipping_state' => $faker->state,
                'shipping_zip' => $faker->postcode,
                'shipping_country' => 'United States',
            ]);

            foreach ($itemsData as $item) {
                $order->items()->create($item);
            }
        }

        // Seed Sample Newsletter Subscribers
        for ($s = 1; $s <= 15; $s++) {
            \App\Models\Subscriber::create([
                'email' => "subscriber{$s}@example.com",
                'status' => $s % 4 !== 0, // 3 out of 4 active
                'subscribed_at' => now()->subDays(rand(1, 60)),
                'unsubscribed_at' => $s % 4 === 0 ? now() : null,
            ]);
        }

        // Seed Site Settings
        \App\Models\SiteSetting::set('site_name', 'YourWish');
        \App\Models\SiteSetting::set('site_email', 'info@YourWish.com');
        \App\Models\SiteSetting::set('site_phone', '+1 800 555-1234');
        \App\Models\SiteSetting::set('site_address', '100 YourWish Way, Fashion District');
        \App\Models\SiteSetting::set('currency_symbol', '$');
        \App\Models\SiteSetting::set('maintenance_mode', '0');
        \App\Models\SiteSetting::set('footer_text', '© ' . date('Y') . ' YourWish. All rights reserved.');
        \App\Models\SiteSetting::set('facebook_url', 'https://facebook.com/YourWish');
        \App\Models\SiteSetting::set('twitter_url', 'https://twitter.com/YourWish');
        \App\Models\SiteSetting::set('instagram_url', 'https://instagram.com/YourWish');
        \App\Models\SiteSetting::set('linkedin_url', 'https://linkedin.com/company/YourWish');
        \App\Models\SiteSetting::set('youtube_url', 'https://youtube.com/YourWish');
    }
}
