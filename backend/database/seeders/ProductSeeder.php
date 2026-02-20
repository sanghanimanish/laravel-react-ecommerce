<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            ['name'=>'Apple iPhone 14','description'=>'Latest Apple iPhone','price'=>999.99,'stock'=>10],
            ['name'=>'Samsung Galaxy S23','description'=>'Latest Samsung phone','price'=>899.99,'stock'=>15],
            ['name'=>'Sony Headphones','description'=>'Noise Cancelling Headphones','price'=>199.99,'stock'=>20],
            ['name'=>'Dell Laptop','description'=>'Powerful laptop for work','price'=>1200.00,'stock'=>5],
            ['name'=>'Amazon Echo','description'=>'Smart Home Assistant','price'=>99.99,'stock'=>25],
        ];

        foreach($products as $product){
            Product::create($product);
        }
    }
}