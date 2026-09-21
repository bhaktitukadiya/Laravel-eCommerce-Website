<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Slider::truncate();

        Slider::create([
            'badge'         => 'SMART HOME APPLIANCES',
            'title'         => "Solution of\nBUSY LIFE",
            'subtitle'      => 'KITCHEN & HOME APPLIANCES | CASH ON DELIVERY AVAILABLE',
            'description'   => 'Upgrade your kitchen and home living with smart energy-efficient appliances, multi-cookers, espresso machines, and mixers.',
            'image'         => 'sliders/home_kitchen_appliances.png',
            'mobile_image'  => 'sliders/home_kitchen_appliances.png',
            'btn_text'      => 'Shop Appliances',
            'btn_link'      => '/shop',
            'btn_text_2'    => 'Explore Deals',
            'btn_link_2'    => '/shop?on_sale=1',
            'text_color'    => 'dark',
            'text_position' => 'left',
            'serial_number' => 1,
            'status'        => true,
        ]);

        Slider::create([
            'badge'         => 'FOOTWEAR FEST',
            'title'         => "YOURWISH SNEAKERS &\nFOOTWEAR EDIT",
            'subtitle'      => 'NIKE, ADIDAS, PUMA, SKECHERS | MIN. 40% OFF',
            'description'   => 'Step up your sneaker game with the freshest drops, running essentials, and luxury lifestyle footwear.',
            'image'         => 'https://images.unsplash.com/photo-1556906781-9a412961c28c?auto=format&fit=crop&w=1920&q=80',
            'mobile_image'  => 'https://images.unsplash.com/photo-1556906781-9a412961c28c?auto=format&fit=crop&w=800&q=80',
            'btn_text'      => 'SHOP FOOTWEAR',
            'btn_link'      => '/shop',
            'btn_text_2'    => 'EXPLORE DEALS',
            'btn_link_2'    => '/shop?on_sale=1',
            'text_color'    => 'light',
            'text_position' => 'left',
            'serial_number' => 2,
            'status'        => true,
        ]);

        Slider::create([
            'badge'         => 'TRENDING NOW',
            'title'         => "YOURWISH WOMEN\nTRENDING EDIT",
            'subtitle'      => 'WESTERN WEAR, DRESSES & TOPS | 50% - 80% OFF',
            'description'   => 'Statement silhouettes, elevated everyday essentials, and evening couture curated from top international brands.',
            'image'         => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1920&q=80',
            'mobile_image'  => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=800&q=80',
            'btn_text'      => 'SHOP WOMEN',
            'btn_link'      => '/shop',
            'btn_text_2'    => 'VIEW OFFERS',
            'btn_link_2'    => '/shop?on_sale=1',
            'text_color'    => 'light',
            'text_position' => 'left',
            'serial_number' => 3,
            'status'        => true,
        ]);

        Slider::create([
            'badge'         => 'YOURWISHLUXE EXCLUSIVE',
            'title'         => "PREMIUM LUXURY\nMEN & WOMEN EDIT",
            'subtitle'      => 'LUXURY APPAREL, TIMEPIECES & ACCESSORIES',
            'description'   => 'Experience effortless sophistication crafted with certified luxury fabrics, structured cotton, and Italian leather.',
            'image'         => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1920&q=80',
            'mobile_image'  => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=800&q=80',
            'btn_text'      => 'EXPLORE LUXE',
            'btn_link'      => '/shop',
            'btn_text_2'    => 'START SHOPPING',
            'btn_link_2'    => '/shop',
            'text_color'    => 'light',
            'text_position' => 'left',
            'serial_number' => 4,
            'status'        => true,
        ]);
    }
}
