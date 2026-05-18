@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold">Your Cart</h3>

@if($cart && $cart->items->count())

<table class="table bg-white shadow-sm">
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Qty</th>
        <th></th>
    </tr>

@foreach($cart->items as $item)
<tr>
    <td>{{ $item->product->name }}</td>
    <td>Rp {{ number_format($item->product->price) }}</td>
    <td>{{ $item->qty }}</td>
    <td>
        <form method="POST" action="{{ route('cart.remove', $item->id) }}">
            @csrf
            <button class="btn btn-danger btn-sm">Remove</button>
        </form>
    </td>
</tr>
@endforeach

</table>

<a href="{{ route('checkout') }}" class="btn btn-dark">
    Checkout
</a>

@else
<p>Cart kosong 😢</p>
@endif

@endsection
