@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col-md-5">
        <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded shadow-sm">
    </div>

    <div class="col-md-7">

        <h3 class="fw-bold">{{ $product->name }}</h3>

        <p class="text-muted">
            Category: {{ $product->category->name ?? '-' }}
        </p>

        <h4 class="mb-3">Rp {{ number_format($product->price) }}</h4>

        <p>{{ $product->description }}</p>

        <form method="POST" action="{{ route('cart.add', $product->id) }}">
            @csrf
            <button class="btn btn-dark">Add to Cart</button>
        </form>

    </div>

</div>

@endsection