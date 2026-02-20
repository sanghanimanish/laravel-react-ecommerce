<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cart;
use App\Models\User;
use App\Models\Product;

class CartSeeder extends Seeder
{
    public function run()
    {
        $user = User::where('role', 'customer')->first();
        $products = Product::take(3)->get();

        foreach($products as $product){
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => rand(1,3)
            ]);
        }
    }
}