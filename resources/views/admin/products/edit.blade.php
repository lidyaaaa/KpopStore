@extends('layouts.app')

@section('content')

<h3 class="fw-bold mb-4">Edit Produk</h3>

<form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<input name="name" value="{{ $product->name }}" class="form-control mb-3">

<input name="price" value="{{ $product->price }}" class="form-control mb-3">

<select name="category_id" class="form-control mb-3">
    @foreach($categories as $category)
        <option value="{{ $category->id }}"
            {{ $product->category_id == $category->id ? 'selected' : '' }}>
            {{ $category->name }}
        </option>
    @endforeach
</select>

<input name="stock" value="{{ $product->stock }}" class="form-control mb-3">

<textarea name="description" class="form-control mb-3">{{ $product->description }}</textarea>

<img src="{{ asset('storage/' . $product->image) }}" width="120" class="mb-3">

<input type="file" name="image" class="form-control mb-3">

<button class="btn btn-dark">Update</button>

</form>

@endsection