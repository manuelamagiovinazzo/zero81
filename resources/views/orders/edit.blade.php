@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4 text-center" style="font-size: 2.5rem; font-weight: bold; color: #A20021;">Modifica Ordine #{{ $order->id }}</h1>

    <form id="edit-order-form" action="{{ route('orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- User Details Container -->
        <div class="card mb-4" style="background-color: #2b2b2b; color: #fff;">
            <div class="card-header" style="background-color: #444; color: #fff; font-size: 1.5rem; font-weight: bold;">
                <h4 style="font-size: 1.8rem; font-weight: bold; color: #A20021;">Dettagli Utente</h4>
            </div>
            <div class="card-body">
                <div class="form-group mb-3">
                    <label for="name" class="form-label">Nome</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $order->user->name) }}" style="background-color: #555; color: #fff;">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="phone" class="form-label">Telefono</label>
                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $order->user->phone) }}" style="background-color: #555; color: #fff;">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="delivery_address" class="form-label">Indirizzo</label>
                    <input type="text" name="delivery_address" id="delivery_address" class="form-control @error('delivery_address') is-invalid @enderror" value="{{ old('delivery_address', $order->user->delivery_address) }}" style="background-color: #555; color: #fff;">
                    @error('delivery_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Order Actions Container -->
        <div class="card mb-4" style="background-color: #2b2b2b; color: #fff;">
            <div class="card-header" style="background-color: #444; color: #fff; font-size: 1.5rem; font-weight: bold;">
                <h4 style="font-size: 1.8rem; font-weight: bold; color: #A20021;">Azioni</h4>
            </div>
            <div class="card-body">
                <button type="submit" class="btn btn-primary" style="background-color: #A20021; border-color: #A20021;">Aggiorna Ordine</button>
                <a href="{{ route('user.dashboard') }}" class="btn btn-secondary" style="background-color: #555; border-color: #555;">Annulla</a>
            </div>
        </div>
    </form>
</div>
@endsection