<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Transaction;

class CheckoutController extends Controller
{
    public function process()
    {
        $cart = Cart::where('user_id', auth()->id())->first();

        $total = 0;

        foreach ($cart->items as $item) {
            $total += $item->product->price * $item->qty;
        }

        Transaction::create([
            'user_id' => auth()->id(),
            'total' => $total,
            'payment_method' => 'Transfer Bank',
            'status' => 'paid'
        ]);

        $cart->items()->delete();

        return redirect()->route('home')->with('success', 'Pembayaran berhasil!');
    }

    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Cart kosong');
        }

        $total = 0;
        foreach ($cart->items as $item) {
            $total += $item->product->price * $item->qty;
        }

        return view('checkout.index', compact('cart', 'total'));
    }

}
