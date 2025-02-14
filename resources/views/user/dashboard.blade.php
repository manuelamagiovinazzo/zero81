@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('User Dashboard') }}</div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <!-- Mostra la foto dell'utente -->
                            @if ($user->profile_picture)
                                <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile Picture" class="img-fluid rounded-circle">
                            @else
                                <img src="{{ asset('images/default-avatar.png') }}" alt="Default Avatar" class="img-fluid rounded-circle">
                            @endif
                        </div>
                        <div class="col-md-8">
                            <!-- Mostra il nome dell'utente -->
                            <h4>{{ __('Hello, ') . $user->name }}</h4>
                        </div>
                    </div>

                    <!-- Se l'utente ha ordini -->
                    @if ($orders->isEmpty())
                        <p>{{ __('You have no orders yet.') }}</p>
                    @else
                        <h4>{{ __('Your Order History') }}</h4>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>{{ __('Order ID') }}</th>
                                    <th>{{ __('Product Name') }}</th>
                                    <th>{{ __('Quantity') }}</th>
                                    <th>{{ __('Price') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Date') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{ $order->id }}</td>
                                        <td>{{ $order->product_name }}</td>
                                        <td>{{ $order->quantity }}</td>
                                        <td>${{ $order->price }}</td>
                                        <td>{{ $order->status }}</td>
                                        <td>{{ $order->created_at->format('d-m-Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
