@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Box centrale -->
            <div class="card bg-dark text-light shadow-lg p-4">
                <div class="card-body text-center">
                    <h1 class="card-title text-warning fw-bold">🎉 Benvenuto nel Pannello Admin!</h1>
                    <p class="card-text lead">Gestisci gli ordini in modo rapido e semplice.</p>

                    <hr class="border-light my-4">

                    <!-- Pulsante per gli Ordini -->
                    <a href="{{ url('/admin/orders') }}" class="btn btn-lg btn-info w-100 fw-bold py-3 shadow">
                        📦 Visualizza Ordini
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
