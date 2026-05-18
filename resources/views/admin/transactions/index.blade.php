@extends('layouts.app')

@section('content')

<div class="container">

<h3 class="fw-bold mb-4">Transactions</h3>

<table class="table">

<thead>
<tr>
    <th>User</th>
    <th>Total</th>
    <th>Status</th>
</tr>
</thead>

<tbody>

@foreach($transactions as $transaction)

<tr>
    <td>{{ $transaction->user->name }}</td>
    <td>Rp {{ number_format($transaction->total) }}</td>
    <td>{{ $transaction->status }}</td>
</tr>

@endforeach

</tbody>

</table>

</div>

@endsection