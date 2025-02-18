@include('/header_footer/header')
@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Sour+Gummy&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/header.css') }}">
<link rel="stylesheet" href="{{ asset('css/footer.css') }}">
<link rel="stylesheet" href="{{ asset('css/back_button.css') }}">

<style>

    
    .title {
        font-size: 3rem;
        font-family: Lexend; 
        color: white;
        font-weight: bold;
        text-shadow: 0 4px 4px rgba(0, 0, 0, 1);
    }
    
    .loyalty-card-container {
        text-align: center;
        margin-top: 40px;
    }

    .loyalty-card {
        width: 400px; /* Ho aumentato la larghezza per renderla più grande */
        height: 240px;
        perspective: 1000px;
        margin: auto;
    }

    .card-inner {
    width: 100%;
    height: 100%;
    transition: transform 0.6s;
    transform-style: preserve-3d;
    position: relative;
    animation: spin 1.2s ease-in-out; /* Add initial spin animation */
    }

    @keyframes spin {
        0% {
            transform: rotateY(0deg);
        }
        50% {
            transform: rotateY(180deg);
        }
        100% {
            transform: rotateY(0deg);
        }
    }

    .loyalty-card:hover .card-inner {
        transform: rotateY(180deg);
    }

    .card-front, .card-back {
        width: 100%;
        height: 100%;
        position: absolute;
        backface-visibility: hidden;
        border-radius: 10px;
        box-shadow: 0 8px 10px rgba(0, 0, 0, 1);
    }

    .card-front {
        background: url('/img/fronte.png') no-repeat center/cover;
    }

    .card-back {
        background: url('/img/retro.png') no-repeat center/cover;
        transform: rotateY(180deg);
    }

    .progress-container {
        width: 80%;
        background: #ddd;
        margin: 20px auto;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-bar {
        height: 20px;
        background: #A20021;
        width: {{ $progress }}%;
        transition: width 2s ease-in-out;
    }

    .low-section {
        background-color: #222;
        padding-bottom: 20px;
        padding-top: 20px;
        max-width: 80%; 
        margin: 0 auto; 
        text-align: center;
        align: center;  
        border-radius: 30px;    
    }

    .loyalty-level {
        font-size: 2rem;
        font-weight: bold;
        margin-top: 10px;
        color: #E7964A;
        text-shadow: 0 4px 6px rgba(0, 0, 0, 0.6);
    }

    /* Stile per il testo esplicativo */
    .loyalty-explanation {
        font-family: Lexend, sans-serif;
        color: white;
        margin-top: 30px;
        font-size: 1rem;
        line-height: 1.5;
        text-align: left;
        max-width: 800px;
        margin: 20px auto;
    }

    .loyalty-explanation ul {
        list-style-type: disc;
        margin-left: 1rem;
        font-family: Lexend, sans-serif;
    }

    .loyalty-explanation li {
        margin-bottom: 10px;

    }

    .loyalty-btn:hover {
        background-color: #F52F57;
        color: black;
    }
</style>
@include('header_footer/back_button')
<div class="loyalty-card-container">
    <h2 class="title">La tua Tessera Fedeltà</h2>
    <div class="loyalty-card">
        <div class="card-inner">
            <div class="card-front"></div>
            <div class="card-back"></div>
        </div>
    </div>
    
    <h4 style="font-family: 'Lexend', sans-serif; color: white; padding: 20px;">Hai speso €{{ number_format($totalSpent, 2) }}</h4>
    <div class="progress-container">
        <div class="progress-bar"></div>
    </div>
    <div class="low-section">
    <p class="loyalty-level">Livello: {{ $level }}</p>

    <div class="loyalty-explanation">
        <p>La tua tessera fedeltà ti premia per ogni acquisto effettuato. Ecco i vantaggi che puoi ottenere:</p>
        <ul>
            <li><strong>Nuovo Arrivato</strong>, accumula ordini per aumentare di livello!</li>
            <li><strong>A €50 spesi</strong>: Raggiungi il livello <strong>Cliente Affezionato</strong> e ottieni una <strong>bevanda gratuita</strong> alla tua prossima visita!</li>
            <li><strong>A €70 spesi</strong>: Passa al livello <strong>Top Fan</strong> e ricevi una <strong>pizza semplice gratuita</strong>!</li>
        </ul>
    </div>
    </div>
</div>
@endsection