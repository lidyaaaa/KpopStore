@extends('layouts.app')

@section('content')

<h3 class="fw-bold mb-4">Tambah Produk</h3>

<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
@csrf

<input name="name" class="form-control mb-3" placeholder="Nama produk">

<input name="price" type="number" class="form-control mb-3" placeholder="Harga">

<select name="category_id" class="form-control mb-3">
    <option value="">-- Pilih Kategori --</option>
    @foreach($categories as $category)
        <option value="{{ $category->id }}">
            {{ $category->name }}
        </option>
    @endforeach
</select>

<input name="stock" type="number" class="form-control mb-3" placeholder="Stock">

<textarea name="description" class="form-control mb-3" placeholder="Deskripsi"></textarea>

<input type="file" name="image" class="form-control mb-3">

<button class="btn btn-dark">Simpan</button>

</form>

@endsection