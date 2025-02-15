<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zero81 - Ordina Online!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #000000; /* Sfondo nero */
            color: #FFFFFF; /* Testo bianco per contrasto */
            margin: 0;
            padding: 0;
            overflow-x: hidden; /* Rimuove lo scroll orizzontale */
        }

        /* Benvenuto immagine con spazio per il logo */
        .hero-image {
            width: 100%;
            height: 100vh; /* Altezza pari alla vista del browser */
        }

        .hero-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('{{ asset('img/hero-1.jpg') }}'); /* Immagine di sfondo */
            background-size: cover;
            background-position: center;
            z-index: -1; /* Metti il background sotto gli altri contenuti */
            opacity: 0.5; /* Modifica l'opacità dell'immagine di background */
        }

        /* Logo centrato */
        .hero-logo {
            position: absolute; 
            top: 48%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* Bottoni centrati sotto al logo */
        .hero-buttons {
            position: absolute;
            top: 72%; /* Posiziona i bottoni subito sotto il logo */
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
        }

        .btn-custom {
            background-color: #A20021; /* Colore personalizzato per i pulsanti */
            color: white;
            padding: 15px 30px;
            font-family: Lexend;
            font-size: 2.70rem;
            font-weight: bold;
            margin: 15px;
            border: none;
            text-transform: uppercase;
            border-radius: 5px;
        }

        .btn-custom:hover {
            background-color: #F52F57; /* Cambia colore al passaggio del mouse */
            color: black;
            transition: background-color 0.5s ease;
        }

        

        /* Responsive Design */
        @media (max-width: 768px) {
            .footer-section {
                text-align: center;
            }
            .social-icons {
                text-align: center;
            }
            .header-section {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    @include('/header_footer/header')
    
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasMenuLabel">Menu</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <a href="{{ url('/menus') }}">Ordina Ora</a>
            <a href="{{ url('/contacts') }}">Contatti</a>
            <a href="{{ url('/where-to-find-us') }}">Dove Trovarci</a>
            <a href="{{ url('/prenotazione') }}">Prenota un Tavolo</a>
        </div>
    </div>
    
    <!-- Schermata Hero -->
    <div class="hero-image">
        <!-- Logo centrato -->
        <img src="{{ asset('img/logo-grande2.png') }}" alt="Zero81 Logo Grande" class="hero-logo" style="height: 800px; width: 1250px;">

        <!-- Bottoni sotto il logo -->
        <div class="hero-buttons">
            <a href="{{ url('/menus') }}" class="btn btn-custom">Ordina Ora</a>
        </div>
    </div>

    <div class="container content-space">
        <!-- Altri contenuti della pagina -->
    </div>

    @include('/header_footer/footer')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
