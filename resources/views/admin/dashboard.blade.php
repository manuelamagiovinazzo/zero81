@extends('layouts.admin')

@section('content')
<div class="container text-center my-5">
    <h1 class="text-danger">Benvenuto nell'Area Admin 🍕</h1>
    <p class="lead">Gestisci gli ordini e le prenotazioni ricevute dagli utenti.</p>

    <div class="mt-4">
        <a href="{{ url('/admin/orders') }}" class="btn btn-lg btn-primary m-2">📦 Gestione Ordini</a>
        <a href="{{ url('/admin/reservations') }}" class="btn btn-lg btn-warning m-2">📅 Gestione Prenotazioni</a>
    </div>
</div>
@endsection
