<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grazie! Ordine Confermato</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background-color: #333;
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: 8%;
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

        .content-box {
            background-color: #555;
            border-radius: 10px;
            box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.5);
            padding: 40px;
            max-width: 800px;
            width: 100%;
            text-align: center;
            margin: auto;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        h1 {
            font-size: 60px;
            font-weight: bold;
            color: #90EE90;
        }
        .text-center-small { font-size: 25px; }
        .text-center-important {
            font-size: 28px;
            font-weight: bold;
            color: #fff;
            margin-top: 20px;
        }
        .text-center-semi-important { font-size: 24px; color: #fff; margin-top: 10px; }
        .order-success-logo {
            filter: drop-shadow(10px 10px 15px rgba(0, 0, 0, 0.5));
            height: 300px;
            width: 300px;
            margin: 0 auto;
            display: block;
        }
        .btn-primary {
            background-color: #A20021;
            border: none;
            border-radius: 10px;
            font-size: 24px;
            padding: 15px 30px;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover { background-color: #8A001B; }
        footer {
            background-color: #000;
            color: #fff;
            padding: 40px 0;
            width: 100%;
            margin-top: auto;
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
    

    <div class="content-box">
        @if(session('order_details'))
            @php $orderDetails = session('order_details'); @endphp
            <h1 class="text-center">COMPLIMENTI!</h1>
            <p class="text-center-small">Il tuo ordine è stato effettuato con successo.</p>
            <img src="{{ asset('img/ordine-successo.png') }}" alt="Logo Successo" class="order-success-logo">
            <p class="text-center-important">
                Verrà consegnato entro le <strong>{{ $orderDetails['delivery_time'] ?? 'orario non disponibile' }}</strong>
            </p>
            <p class="text-center-semi-important">
                Al momento della consegna verrai contattato al numero:
            </p>

            <p class="text-center-semi-important" style="font-weight: bold; font-size: 35px">
            +39 {{ $orderDetails['phone'] }}
            </p>    
        @else
            <h1 class="text-center">Errore!</h1>
            <p class="text-center-small">Non abbiamo trovato i dettagli del tuo ordine.</p>
        @endif

        <div class="text-center">
            <a href="{{ url('/menus') }}" class="btn btn-primary">Ordina Ancora</a>
        </div>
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
