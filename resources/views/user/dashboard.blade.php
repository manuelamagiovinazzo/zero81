@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Hello, {{ auth()->user()->name }}</h1>
    <h3>Your Order History</h3>

    @if($orders->isEmpty())
        <p>You have no orders yet.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    @foreach(json_decode($order->details) as $item) <!-- Assumendo che i dettagli siano memorizzati come JSON -->
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $item->name }}</td> <!-- Nome del prodotto -->
                            <td>€{{ number_format($item->price, 2) }}</td> <!-- Prezzo del prodotto -->
                            <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d-m-Y') }}</td> <!-- Data dell'ordine -->
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
