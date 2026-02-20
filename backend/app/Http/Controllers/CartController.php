<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'product_id'=>'required|exists:products,id',
            'quantity'=>'required|integer|min:1'
        ]);

        $cart = Cart::updateOrCreate(
            ['user_id'=>auth()->id(), 'product_id'=>$request->product_id],
            ['quantity'=>$request->quantity]
        );

        return $cart;
    }

    public function view()
    {
        return Cart::where('user_id', auth()->id())->with('product')->get();
    }
}