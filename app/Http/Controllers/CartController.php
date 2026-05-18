<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())
            ->with('items.product')
            ->first();

        return view('cart.index', compact('cart'));
    }

    public function add($id)
    {
        $cart = Cart::firstOrCreate([
            'user_id' => auth()->id()
        ]);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $id)
            ->first();

        if ($item) {
            $item->increment('qty');
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $id,
                'qty' => 1
            ]);
        }

        return back()->with('success', 'Produk masuk keranjang!');
    }

    public function remove($id)
    {
        CartItem::findOrFail($id)->delete();

        return back()->with('success', 'Produk dihapus dari keranjang');
    }
}
