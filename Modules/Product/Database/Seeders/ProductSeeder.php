<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Product\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
    // pizza Food
    ['name' => 'Pie', 'price' => 8.99, 'description' => 'Pie with tomato, mozzarella, and basil.'],
    ['name' => 'Flatbread', 'price' => 9.99, 'description' => 'Flatbread with pepperoni slices and mozzarella cheese.'],
    ['name' => 'Za', 'price' => 6.50, 'description' => 'Za lettuce, and tomato.'],
    ['name' => 'Cheesy Pie', 'price' => 5.99, 'description' => 'Cheesy Pie mayo.'],
    ['name' => 'Italian Pie', 'price' => 7.99, 'description' => 'Pasta with hearty beef and tomato sauce.'],
    ['name' => 'Caesar Salad', 'price' => 5.50, 'description' => 'Fresh romaine lettuce with creamy Caesar dressing.'],
    ['name' => 'Chocolate Cake Slice', 'price' => 4.50, 'description' => 'Rich and moist chocolate cake slice.'],
    ['name' => 'Fruit Smoothie', 'price' => 3.99, 'description' => 'Blend of fresh fruits for a healthy drink.'],
    ['name' => 'Grilled Salmon', 'price' => 12.99, 'description' => 'Tender salmon fillet with lemon butter sauce.'],
    ['name' => 'pizza', 'price' => 5.99, 'description' => 'pizze hummus.'],

    // car
    ['name' => 'Sedan', 'price' => 20000, 'description' => 'A standard passenger car with seating for four or more.'],
    ['name' => 'Coupe', 'price' => 25000, 'description' => 'A stylish two-door car with a sporty design.'],
    ['name' => 'Convertible', 'price' => 30000, 'description' => 'A car with a retractable roof for open-air driving.'],
    ['name' => 'Hatchback', 'price' => 18000, 'description' => 'A compact car with a rear door that swings upward.'],
    ['name' => 'SUV', 'price' => 35000, 'description' => 'A versatile vehicle with higher ground clearance and extra cargo space.'],

    // phone
  
    ['name' => 'Smartphone', 'price' => 799, 'description' => 'A handheld device with internet access, apps, and calling capabilities.'],
    ['name' => 'Cellphone', 'price' => 699, 'description' => 'A mobile device primarily used for voice calls and messaging.'],
    ['name' => 'Handset', 'price' => 649, 'description' => 'A portable telephone device, often compact and easy to carry.'],
    ['name' => 'Mobile Device', 'price' => 849, 'description' => 'A versatile device used for communication, entertainment, and productivity on the go.'],
    ['name' => 'Wireless Phone', 'price' => 599, 'description' => 'A phone that operates without a wired connection, using cellular networks.'],

    // tshirt
    ['name' => 'Crew Neck Tee', 'price' => 19.99, 'description' => 'A classic t-shirt with a round neckline.'],
    ['name' => 'V-Neck Tee', 'price' => 21.99, 'description' => 'A stylish t-shirt with a V-shaped neckline.'],
    ['name' => 'Polo Shirt', 'price' => 29.99, 'description' => 'A collared shirt with short sleeves, perfect for casual or semi-formal wear.'],
    ['name' => 'Graphic Tee', 'price' => 22.99, 'description' => 'A t-shirt featuring printed designs or logos.'],
    ['name' => 'Long Sleeve Tee', 'price' => 24.99, 'description' => 'A t-shirt with full-length sleeves for cooler weather.'],

];

        foreach ($products as $index => $p) {
            Product::updateOrCreate(
                ['name' => $p['name']],
                array_merge($p, [
                    'image' => "https://picsum.photos/seed/prod-" . ($index + 1) . "/800/800"
                ])
            );
        }
    }
}
