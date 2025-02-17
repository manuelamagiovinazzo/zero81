@extends('layouts.app')

@section('content')
<!-- Importa il font Sour Gummy -->
<link href="https://fonts.googleapis.com/css2?family=Sour+Gummy&display=swap" rel="stylesheet">

<style>
    /* Contenitore principale */
    .dashboard-container {
        background-color: #222;
        color: white;
        padding: 30px;
        border-radius: 10px;
        max-width: 800px;
        margin: 40px auto;
        text-align: center;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
    }

    /* Stile per la foto profilo */
    .profile-picture {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 3px solid white;
        object-fit: cover;
        margin-bottom: 15px;
    }

    /* Titolo con font speciale per il benvenuto */
    .welcome-text {
        font-family: 'Sour Gummy', sans-serif;
        font-size: 32px;
        font-weight: bold;
        color: white;
    }

    /* Colore specifico per il nome */
    .username {
        color: red;
    }

    /* Titolo per "Storico Ordini" con font Sour Gummy */
    .order-history-title {
        font-family: 'Sour Gummy', sans-serif;
        font-size: 26px;
        font-weight: bold;
        color: white;
        margin-bottom: 15px;
    }

    /* Stile della tabella */
    .order-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .order-table th, .order-table td {
        padding: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .order-table th {
        background-color: rgba(255, 255, 255, 0.2);
    }

    .order-table tr:nth-child(even) {
        background-color: rgba(255, 255, 255, 0.1);
    }

    .order-table tr:hover {
        background-color: rgba(255, 255, 255, 0.2);
        transition: 0.3s;
    }
</style>

<div class="dashboard-container">
    <!-- Foto profilo (usa l'immagine dell'utente) -->
    <img src="{{ asset('img/iconaprova.png') }}" alt="User Profile" class="profile-picture">

    <!-- Testo di benvenuto con font e colore personalizzato -->
    <h1 class="welcome-text">
        Benvenuto, <span class="username">{{ auth()->user()->name }}</span>
    </h1>

    <!-- Titolo "Storico Ordini" con font Sour Gummy -->
    <h3 class="order-history-title">Storico Ordini</h3>

    @if($orders->isEmpty())
        <p>Non hai ancora effettuato un ordine.</p>
    @else
        <table class="order-table">
            <thead>
                <tr>
                    <th>ID Ordine</th>
                    <th>Prodotti</th>
                    <th>Prezzo</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    @foreach(json_decode($order->details) as $item)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $item->name }}</td>
                            <td>€{{ number_format($item->price, 2) }}</td>
                            <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d-m-Y') }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
