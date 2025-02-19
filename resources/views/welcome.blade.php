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
            background-color: #28a745; /* Cambia colore al passaggio del mouse */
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

        .lexend-text {
    font-family: 'Lexend', sans-serif;
    font-size: 1.3rem;
    font-weight: 400;
    background-color: rgba(255, 255, 255, 0.1); /* Leggera trasparenza */
    padding: 15px;
    border-radius: 10px; /* Arrotonda i bordi */
    box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.5); /* Ombra */
    }

        .carousel-inner {
    border-radius: 15px; /* Arrotonda gli angoli */
    overflow: hidden; /* Evita che le immagini escano dai bordi arrotondati */
    }   

    .carousel-item img {
    border-radius: 15px; /* Arrotonda le immagini */
    box-shadow: 4px 4px 15px rgba(0, 0, 0, 0.5); /* Aggiunge un'ombra */
    }


    </style>
</head>
<body>
    @include('/header_footer/header')
    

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

    <!-- Sezione con carosello e testo -->
<div class="container mt-5">
    <div class="row align-items-center">
        <!-- Colonna con il carosello -->
        <div class="col-md-6">
            <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="{{ asset('img/pizza2.jpg') }}" class="d-block w-100" alt="Pizza 1">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('img/pizza3.jpg') }}" class="d-block w-100" alt="Pizza 2">
                    </div>
                </div>
                <!-- Pulsanti di navigazione -->
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        

        <!-- Colonna con il testo -->
        <div class="col-md-6">
            <h2 class="text-uppercase fw-bold lexend-text" style="color: #A20021;">ZERO81 - Dove la cultura e il gusto di Napoli si incontrano</h2>
            <p class="lead lexend-text">Dal cuore di Napoli a Bologna e Pieve, Zero81 è il punto d'incontro tra musica, tradizione e sapori autentici. Un viaggio che celebra l'anima partenopea attraverso i piatti tipici e le note inconfondibili della nostra terra.</p>
            <p class="lead lexend-text"> Vieni a vivere un'esperienza unica, tra gusto e passione per la musica. Ti aspettiamo nei nostri locali!</p>
        </div>
    </div>
</div>

<!-- Altro carosello -->
 <!-- Sezione con carosello e testo -->
<div class="container mt-5">
    <div class="row align-items-center">
        <!-- Colonna con il testo -->
        <div class="col-md-6">
            <h2 class="text-uppercase fw-bold lexend-text" style="color: #A20021;">La qualità che nasce dalla tradizione</h2>
            <p class="lead lexend-text">Da Zero81, utilizziamo solo farine selezionate di grani emiliani, per garantire un impasto perfetto e dal gusto unico. La nostra scelta di grano è accompagnata da germe di grano e prodotti freschi, che insieme ai latticini campani e all'autentico fiordilatte di Agerola, rendono ogni morso un'esperienza di sapori autentici e freschi. Il nostro impasto ad alta idratazione permette una consistenza leggera e digeribile, per una pizza che racconta la passione e la tradizione della nostra terra.</p>
            <p class="lead lexend-text">Vieni a scoprire il vero gusto della pizza, solo con ingredienti di qualità!</p>
        </div>

        <!-- Colonna con il carosello -->
        <div class="col-md-6">
            <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="{{ asset('img/pizza5.jpg') }}" class="d-block w-100" alt="Pizza 5">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('img/pizza6.jpg') }}" class="d-block w-100" alt="Pizza 6">
                    </div>
                </div>
                <!-- Pulsanti di navigazione -->
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>
</div>



    @include('/header_footer/footer')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
