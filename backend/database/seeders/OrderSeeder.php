<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $user = User::where('role','customer')->first();

        // 3 dummy orders
        for($i=1;$i<=3;$i++){
            Order::create([
                'user_id' => $user->id,
                'total' => rand(50,500), // random total
                'status' => 'completed'
            ]);
        }
    }
}