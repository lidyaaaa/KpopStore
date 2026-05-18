<!DOCTYPE html>
<html>
<head>
    <title>KPOP Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f8f9fa">

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
  <div class="container">

    <a class="navbar-brand fw-bold" href="{{ route('home') }}">
        💿 KPOP Store
    </a>

    <div class="d-flex gap-2 align-items-center">

        @auth

            {{-- MENU KHUSUS USER --}}
            @if(auth()->user()->role === 'user')
                <a href="{{ route('cart') }}" class="btn btn-outline-dark btn-sm">
                    Cart
                </a>
            @endif

            {{-- ADMIN TIDAK ADA TOMBOL KHUSUS --}}
            {{-- Admin akses halaman lewat URL langsung /admin/products --}}

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-danger btn-sm">Logout</button>
            </form>

        @endauth

    </div>

  </div>
</nav>

<div class="container py-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>
