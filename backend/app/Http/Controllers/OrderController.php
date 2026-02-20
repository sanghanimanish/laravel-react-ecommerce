<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;

class OrderController extends Controller
{
    public function checkout()
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();

        if($cartItems->isEmpty()){
            return response()->json(['message'=>'Cart is empty'],400);
        }

        $total = $cartItems->sum(fn($item)=>$item->product->price * $item->quantity);

        $order = Order::create([
            'user_id'=>auth()->id(),
            'total'=>$total,
            'status'=>'completed'
        ]);

        Cart::where('user_id', auth()->id())->delete();

        return $order;
    }
}