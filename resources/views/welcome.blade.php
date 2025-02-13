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
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #000000; /* Sfondo nero */
            color: #FFFFFF; /* Testo bianco per contrasto */
            margin: 0;
            padding: 0;
            overflow-x: hidden; /* Rimuove lo scroll orizzontale */
        }
        .container {
            margin-top: 30px;
        }

        /* Header fisso in alto con bordo bianco */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 8%;
            background-color: #000000;
            border-bottom: 1px solid #FFFFFF; /* Bordo bianco sottile */
            display: flex;
            align-items: center;  
            z-index: 1500;
        }
        
        /* Pulsante hamburger */
        .navbar-toggler {
            background-color: transparent;
            border: none;
            position: absolute;
            right: 40px;
            top: 1%;
        }
        /* immagine Pulsante hamburger */
        .navbar-toggler img {
            filter: invert(1) hue-rotate(180deg);
            height: 50px;
            width: 50px;
        }

        .navbar-toggler img:hover {
            filter: brightness(0) saturate(100%) invert(38%) sepia(77%) saturate(4928%) hue-rotate(358deg) brightness(104%) contrast(103%);
        }

        /* Sfondo grigio scuro */
        .offcanvas {
            background-color: #333333; 
            color: #FFFFFF;
        }

        .offcanvas a {
            text-transform: uppercase;
            font-family: Lexend;
            font-size: 1.25rem;
            font-weight: bold;
            color: #FFFFFF;
            text-decoration: none;
            margin: 15px 0;
            display: block;
        }

        .offcanvas a:hover {
            color: #F52F57; /* Colore rosso */
        }


        .navbar {
            width: 100%;
        }

        .navbar-nav .nav-link {
            text-transform: uppercase; /* Scritte in caps lock */
            font-family: Lexend;
            font-size: 1.25rem;
            font-weight: bold; /* Testo in grassetto */
            color: #FFFFFF !important;
            transition: color 0.5s ease;
        }

        .navbar-brand {
            position: absolute;
            left: 100px;
            top: -15px;
        }

        /* Hover rosso sulle voci del menù */
        .navbar-nav .nav-link:hover {
            color: #F52F57 !important; /* Colore rosso */
        }

        /* Stile per il pulsante carrello */
        .cart-icon {
            position: absolute;
            top: 56%;
            right: 100px;
            transform: translateY(-50%);
            width: 70px;
            height: 70px;
            transition: filter 0.5s ease;
            filter: invert(1) hue-rotate(180deg);
        }

        .cart-icon:hover {
            filter: brightness(0) saturate(100%) invert(38%) sepia(77%) saturate(4928%) hue-rotate(358deg) brightness(104%) contrast(103%);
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

        /* Footer */
        footer {
            background-color: #000000;
            color: #FFFFFF;
            padding: 40px 0;
        }

        .footer-section {
            margin-bottom: 20px;
        }

        .footer-section img {
            max-width: 100px;
            margin-bottom: 20px;
        }

        .slogan {
            font-family: Lexend;
        }

        .social-icons a {
            display: block;
            margin-bottom: 10px;
            color: #FFFFFF;
            font-size: 24px;
            filter: invert(1) hue-rotate(180deg);
        }

        .seguici-social {
            font-family: Lexend;
        }

        .social-icons a:hover {
            filter: brightness(0) saturate(100%) invert(38%) sepia(77%) saturate(4928%) hue-rotate(358deg) brightness(104%) contrast(103%);
        }

        .footer-links a {
            color: #FFFFFF;
            display: block;
            margin-bottom: 10px;
            text-transform: uppercase;
            text-decoration: none;
            font-family: Lexend;
        }

        .footer-links a:hover {
            color: #F52F57;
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

    <!-- Header -->
    <header>
        <nav class="navbar navbar-dark">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <img src="{{ asset('img/logo.png') }}" alt="Zero81 Logo" style="height: 65px; width: 100px;">
                </a>
                <!-- Pulsante hamburger con immagine personalizzata -->
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
                    <img src="{{ asset('img/logo-hamburger.svg') }}" alt="Menu">
                </button>
                <a href="{{ url('/cart') }}">
                    <img src="{{ asset('img/logo-carrello.svg') }}" alt="Carrello" class="cart-icon">
                </a>
            </div>
        </nav>
    </header>
    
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

    <footer>
    <div class="container">
        <div class="row">
            <!-- Sezione Logo -->
            <div class="col-md-4 footer-section">
                <img src="{{ asset('img/logo.png') }}" alt="Zero81 Logo">
                <p class="slogan">La pizzeria Napoletana in provincia di Bologna</p>
            </div>

            <!-- Sezione Social Media -->
            <div class="col-md-4 footer-section">
                <div class="social-icons" style="display: flex; flex-direction: column; align-items: flex-start;">
                    <p class="seguici-social">Seguici</p>
                    <div style="display: flex; gap: 15px;">
                        <a href="https://www.instagram.com/zero81pizzeria/" target="_blank" style="display: flex; align-items: center;">
                            <i class="fab fa-instagram" style="font-size: 24px; margin-right: 5px;"></i>
                            <img src="{{ asset('img/logo-insta.png') }}" alt="Instagram Logo" style="width: 30px; height: 30px;">
                        </a>
                        <a href="https://www.facebook.com/zero81pizzeria" target="_blank" style="display: flex; align-items: center;">
                            <i class="fab fa-facebook" style="font-size: 24px; margin-right: 5px;"></i>
                            <img src="{{ asset('img/logo-facebook.png') }}" alt="Facebook Logo" style="width: 30px; height: 30px;">
                        </a>
                        <a href="https://www.tiktok.com/zero81pizzeria" target="_blank" style="display: flex; align-items: center;">
                            <i class="fab fa-tiktok" style="font-size: 24px; margin-right: 5px;"></i>
                            <img src="{{ asset('img/logo-tiktok.png') }}" alt="TikTok Logo" style="width: 30px; height: 30px;">
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sezione Contatti e Orari -->
            <div class="col-md-4 footer-section footer-links">
                <a href="https://maps.app.goo.gl/7kKnfQwgGG3bUfQ28">Via A. Gramsci, 77/A, 40066 Pieve di Cento</a>
                <a href="tel:+390514852348">+39 051 485 2348</a>
                <p>Orari di Apertura:</p>
                <p>Martedì - Domenica: 18:00 - 23:30</p>
                <p>Lunedì: Chiuso</p>
            </div>
        </div>
    </div>
</footer>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
