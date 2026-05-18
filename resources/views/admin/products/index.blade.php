@extends('layouts.app')

@section('content')

    <div class="container">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Admin Product</h3>

            <a href="/admin/products/create" class="btn btn-dark">
                + Tambah Produk
            </a>
        </div>

        {{-- SEARCH --}}
        <form method="GET" action="{{ route('products.index') }}" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari produk..."
                    value="{{ request('search') }}">
                <button class="btn btn-outline-dark">Cari</button>
            </div>
        </form>

        {{-- FILTER KATEGORI --}}
        <div class="mb-4">
            <div class="d-flex gap-2 flex-wrap">

                {{-- tombol semua --}}
                <a href="{{ route('products.index', ['search' => request('search')]) }}"
                    class="btn {{ request('category') ? 'btn-outline-dark' : 'btn-dark' }}">
                    Semua
                </a>

                {{-- list kategori --}}
                @foreach($categories as $cat)
                            <a href="{{ route('products.index', [
                        'category' => $cat->id,
                        'search' => request('search')
                    ]) }}" class="btn {{ request('category') == $cat->id ? 'btn-dark' : 'btn-outline-dark' }}">
                                {{ $cat->name }}
                            </a>
                @endforeach

            </div>
        </div>

        {{-- INFO KATEGORI AKTIF --}}
        @if(request('category'))
            <p class="text-muted mb-3">
                Menampilkan kategori:
                <strong>
                    {{ $categories->where('id', request('category'))->first()?->name }}
                </strong>
            </p>
        @endif

        {{-- LIST PRODUK --}}
        @if($products->count() > 0)

            <div class="row">

                @foreach($products as $product)
                    <div class="col-md-3 mb-4">
                        <div class="card border-0 shadow-sm h-100">

                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top"
                                style="height:220px; object-fit:cover;">

                            <div class="card-body d-flex flex-column">

                                <h6 class="fw-bold">{{ $product->name }}</h6>

                                {{-- KATEGORI --}}
                                @if($product->category)
                                    <span class="badge bg-dark mb-2">
                                        {{ $product->category->name }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary mb-2">
                                        Belum ada kategori
                                    </span>
                                @endif

                                <p class="text-muted mb-3">
                                    Rp {{ number_format($product->price) }}
                                </p>

                                <p class="text-muted mb-3">
                                    Stok: <strong>{{ $product->stock }}</strong>
                                </p>

                                <div class="mt-auto">
                                    <a href="/admin/products/{{ $product->id }}/edit" class="btn btn-warning btn-sm w-100 mb-2">
                                        Edit
                                    </a>

                                    <form method="POST" action="/admin/products/{{ $product->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm w-100">
                                            Delete
                                        </button>
                                    </form>
                                </div>

                            </div>

                        </div>
                    </div>
                @endforeach

            </div>

            {{-- PAGINATION kalau kamu pakai paginate --}}
            {{ $products->links() }}

        @else

            <div class="card border-0 shadow-sm p-5 text-center">
                <h5 class="mb-2">Belum ada produk</h5>
                <p class="text-muted mb-3">Tambahkan produk pertama kamu</p>
                <a href="/admin/products/create" class="btn btn-dark">
                    + Tambah Produk
                </a>
            </div>

        @endif

    </div>

@endsection