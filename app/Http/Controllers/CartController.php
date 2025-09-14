<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
{
    $cart = session()->get('cart', []);

    $cart[] = [
        'id' => $request->id,
        'name' => $request->name,
        'size' => $request->size,
        'quantity' => $request->quantity,
        'price' => $request->price,
        'total_price' => $request->total_price
    ];

    session()->put('cart', $cart);

    return redirect()->back()->with('success', 'Item added to cart!');
}
public function show(){
    $cart = session()->get('cart', []);
    return view('cart',compact('cart'));
}
}
