@extends('layouts.app')
@include('/header_footer/header')

@section('content')
<!-- Importa il font Sour Gummy -->
<link href="https://fonts.googleapis.com/css2?family=Sour+Gummy&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lexend&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

<!-- Include SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
    .btn {
        margin-top: 100px;
    }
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

    .main-buttons {
        padding: 20px;
    }

    .order-button {
        font-size: 2rem;
        margin: 10px;
        padding-left: 20px;
        padding-right: 20px;
        border-radius: 10px;
        padding-top: 10px;
        padding-bottom: 10px;
        font-family: Lexend;
        background-color: #A20021;
        color: white;
        font-weight: bold;
    }

    .order-button:hover {
        background-color: #F52F57; /* Cambia colore al passaggio del mouse */
        color: black;
        transition: background-color 0.5s ease;
    }

    .fidelity-card-button {
        font-size: 2rem;
        margin: 10px;
        padding-left: 20px;
        padding-right: 20px;
        padding-top: 10px;
        padding-bottom: 10px;
        border-radius: 10px;
        font-family: Lexend;
        background-color:rgb(224, 115, 13);
        color: white;
        font-weight: bold;
    }

    .fidelity-card-button:hover {
        background-color: #E7964A; /* Cambia colore al passaggio del mouse */
        color: black;
        transition: background-color 0.5s ease;
    }

    /* Titolo per "Storico Ordini" con font Sour Gummy */
    .order-history-title {
        font-family: Lexend, sans-serif;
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
        text-align: left;
    }

    .order-table th, .order-table td {
        padding: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .order-table th {
        background-color: rgba(255, 255, 255, 0.2);
        text-align: left;
    }

    .order-table tr:nth-child(even) {
        background-color: rgba(255, 255, 255, 0.1);
    }

    .order-table tr:hover {
        background-color: rgba(255, 255, 255, 0.2);
        transition: 0.3s;
    }

    /* Separatore tra ordini */
    .order-separator {
        height: 10px;
        background-color: transparent;
        border-bottom: 2px solid white;
    }

    /* Stile per il pulsante "Accedi alla tua tessera fedeltà" */
    .loyalty-btn {
        display: inline-block;
        padding: 10px 20px;
        background-color: #ffcc00;
        color: white;
        font-family: 'Sour Gummy', sans-serif;
        font-size: 20px;
        text-decoration: none;
        border-radius: 5px;
        margin-top: 20px;
        transition: background-color 0.3s ease;
    }

    .loyalty-btn:hover {
        background-color: #e6b800;
    }

    /* Stile per il pulsante "Modifica" */
    .edit-button {
        font-size: 1rem;
        padding: 5px 10px;
        border-radius: 5px;
        background-color: #A20021;
        color: white;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }

    .edit-button:hover {
        background-color: #F52F57;
        color: black;
    }

</style>

<div class="dashboard-container">
    <!-- Foto profilo (usa l'immagine dell'utente) -->
    <img src="{{ asset('img/user_icons/iconaprova.png') }}" alt="User Profile" class="profile-picture">

    <!-- Testo di benvenuto con font e colore personalizzato -->
    <h1 class="welcome-text">
        Benvenuto, <span class="username">{{ auth()->user()->name }}</span>
    </h1>
    <div class=main-buttons> 
        <a href="{{ url('/menus') }}" class="order-button">Ordina Ora</a>
        <a href="{{ url('/loyalty-card') }}" class="fidelity-card-button">Fidelity Card</a>
    </div>

    <h3 class="order-history-title">Storico Ordini</h3>

    @if($orders->isEmpty())
        <p>Non hai ancora effettuato un ordine.</p>
    @else
        <table class="order-table">
            <thead>
                <tr>
                    <th>ID Ordine</th>
                    <th>Prodotti</th>
                    <th>Totale</th>
                    <th>Data</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    @php
                        $items = json_decode($order->details);
                        $totalPrice = collect($items)->sum('price'); // Somma i prezzi
                        $productsList = implode('<br>', array_map(fn($item) => e($item->name), $items)); // Unisce i prodotti con un <br>
                    @endphp
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{!! $productsList !!}</td> <!-- Mostra i prodotti su più righe -->
                        <td>€{{ number_format($totalPrice, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d-m-Y') }}</td>
                        <td>
                            @if($order->status == 'pending')
                                <a href="{{ url('/orders/edit', $order->id) }}" class="edit-button" onclick="confirmEdit(event, '{{ url('/orders/edit', $order->id) }}')">Modifica</a>
                            @endif
                        </td>
                    </tr>
                    <tr class="order-separator">
                        <td colspan="5"></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<!-- Include SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmEdit(event, url) {
        event.preventDefault();
        Swal.fire({
            title: 'Sei sicuro?',
            text: "MODIFICARE SOLO IN CASI DI ESTREMA URGENZA?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sì, modifica!',
            cancelButtonText: 'Annulla'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
</script>
@endsection


