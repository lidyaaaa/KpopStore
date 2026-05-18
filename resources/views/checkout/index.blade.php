@extends('layouts.app')

@section('content')

<h3 class="fw-bold mb-4">Payment Detail</h3>

<div class="card shadow-sm border-0 p-4">

    <p>Total pembayaran akan diproses.</p>
    <p>Metode: Transfer Bank</p>
    <p>Status: Paid</p>

    <form method="POST" action="{{ route('checkout.process') }}">
        @csrf
        <button class="btn btn-dark w-100">
            Bayar Sekarang
        </button>
    </form>

</div>

@endsection
