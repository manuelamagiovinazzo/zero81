@extends('layouts.admin')

@section('content')
<!-- Importa il font Sour Gummy -->
<link href="https://fonts.googleapis.com/css2?family=Sour+Gummy&display=swap" rel="stylesheet">

<style>
    /* Contenitore principale */
    .dashboard-container {
        color: white;
        padding: 30px;
        max-width: 800px;
        margin: 40px auto;
        text-align: center;
    }

    /* Titolo con font speciale */
    .welcome-text {
        font-family: 'Sour Gummy', sans-serif;
        font-size: 32px;
        font-weight: bold;
        color: white;
    }

    /* Aggiunta dell'icona dell'admin */
    .admin-icon {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        margin-bottom: 20px;
        object-fit: cover;
    }

    /* Stile dei pulsanti */
    .action-btn {
        font-family: 'Lexend', sans-serif;
        font-size: 18px;
        padding: 15px 30px;
        text-decoration: none;
        color: white;
        border-radius: 8px;
        transition: 0.3s;
        margin: 20px 0;
        display: block;
    }

    .action-btn:hover {
        transform: scale(1.05);
        background-color: rgba(255, 255, 255, 0.1);
    }

    .btn-orders{
        background-color: #007bff;
    }

    .btn-reservations {
        background-color: #f0ad4e;
    }

    .btn-inprogress {
        background-color: #17a2b8;
    }

    .logout-btn {
        background-color: #d9534f;
        color: white;
        padding: 12px 30px;
        font-family: 'Sour Gummy', sans-serif;
        text-decoration: none;
        border-radius: 8px;
        transition: 0.3s;
        margin-top: 30px;
    }

    .logout-btn:hover {
        background-color: #c9302c;
    }
</style>

<div class="dashboard-container">
    <!-- Aggiungi l'icona dell'admin -->
    <img class="admin-icon" src="{{ asset('img/user_icons/riccardo.jpeg') }}"> 

    <!-- Testo di benvenuto con font e colore personalizzato -->
    <h1 class="welcome-text">Benvenuto nell'Area Admin, {{ Auth::user()->name }}</h1>
    <p class="lead">Gestisci gli ordini e le prenotazioni ricevute dagli utenti.</p>

    <!-- Pulsanti per le azioni principali con distanziamento maggiore -->
    <div class="mt-4">
        <a href="{{ url('/admin/orders') }}" class="action-btn btn-orders">📦 Gestione Ordini</a>
        <a href="{{ url('/admin/reservations') }}" class="action-btn btn-reservations">📅 Gestione Prenotazioni</a>
        <a href="{{ route('admin.orders.in_progress') }}" class="action-btn btn-inprogress">📦 Visualizza Ordini in Corso</a>
    </div>
</div>
@endsection
