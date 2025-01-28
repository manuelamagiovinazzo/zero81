{{-- resources/views/home.blade.php --}}
@extends('layouts.app')  {{-- Usa il layout base, se ne hai uno --}}

@section('content')
    <div class="container">
        <h1>Benvenuto nella tua applicazione!</h1>

        <div class="row">
            <!-- Pulsante per il menù -->
            <div class="col-md-6">
                <a href="{{ url('/menus') }}" class="btn btn-primary btn-lg btn-block">Vai al Menù</a>
            </div>

            <!-- Pulsante per fare un ordine -->
            <div class="col-md-6">
                <a href="{{ url('/order') }}" class="btn btn-success btn-lg btn-block">Fai un Ordine</a>
            </div>
        </div>
    </div>
@endsection
