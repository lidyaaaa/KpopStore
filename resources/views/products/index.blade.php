@extends('layouts.app')

@section('content')

    <div class="container">

        <h3 class="mb-4 fw-bold">All Products</h3>

        {{-- FILTER KATEGORI --}}
        <div class="mb-4">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-dark me-2 {{ request('category') ? '' : 'active' }}">
                All
            </a>

            @foreach($categories as $category)
                <a href="{{ route('dashboard', ['category' => $category->id]) }}"
                    class="btn btn-outline-dark me-2 {{ request('category') == $category->id ? 'active' : '' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        {{-- SEARCH --}}
        <form method="GET" class="mb-4">
            <input type="text" name="search" class="form-control" placeholder="Search album, merch..."
                value="{{ request('search') }}">
        </form>

        <div class="row">

            @foreach($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm h-100">

                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top">

                        <div class="card-body">
                            <h6 class="fw-bold">{{ $product->name }}</h6>

                            {{-- KATEGORI --}}
                            @if($product->category)
                                <span class="badge bg-dark mb-2">
                                    {{ $product->category->name }}
                                </span>
                            @endif

                            <p class="text-muted mb-2">Rp {{ number_format($product->price) }}</p>

                            <p class="mb-2">
                                Stok:
                                @if($product->stock > 0)
                                    <span class="badge bg-success">{{ $product->stock }}</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </p>

                            <a href="{{ route('product.detail', $product->id) }}" class="btn btn-dark w-100">
                                Detail
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>

        {{-- PAGINATION --}}
        <div class="mt-4">
            {{ $products->appends(request()->query())->links() }}
        </div>

    </div>

@endsection