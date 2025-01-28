<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrello - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #2c2c2c;
            color: #ffffff;
            font-family: 'Lexend', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100vh;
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
            top: -15px;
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
            top: -30px;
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

        .container {
            border-radius: 10px;
            flex-grow: 1;
            margin: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;7
            padding-top: 80px;
        }

        .table {
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            overflow: hidden;
            box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.5);
        }

        .table td {
            border: none;
            background: #555;
            vertical-align: middle;
            color: white;
        }

        .btn-danger {
            color: #fff;
        }

        .btn-success {
            color: #fff;
            font-size: 1.5rem;
            padding: 15px;
            background-color: #28a745;
            display: block;
            font-size: 22px; /* Aumentato il font-size */
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-align: center;
        }

        .btn-success:hover {
            background-color: #218838; /* Verde più scuro al passaggio */
        }

        .section-left, .section-right {
            padding: 20px;
        }

        .section-left {
            border-right: 1px solid #555;
        }

        .total-container {
            background-color: #555;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.5);
        }

        .icon-remove {
            width: 20px;
            height: 20px;
        }

        h1, h3 {
            text-align: center;
            font-weight: bold;
        }

        .total-info {
            font-size: 0.9rem;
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

        .social-icons a:hover {
            filter: brightness(0) saturate(100%) invert(38%) sepia(77%) saturate(4928%) hue-rotate(358deg) brightness(104%) contrast(103%);
        }

        .seguici-social {
            font-family: Lexend;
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
        }
    </style>
</head>
<body>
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
        </div>
    </div>

    <main class="container my-5">
        <div class="row">
            <div class="col-md-8 section-left">
                <h1 class="text-center">IL TUO CARRELLO</h1>

                <!-- Mostra il messaggio di successo se presente -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('cart') && count(session('cart')) > 0)
                    <table class="table">
                        <tbody>
                            @foreach(session('cart') as $id => $pizza)
                                <tr>
                                    <td>{{ $pizza['name'] }}</td>
                                    <td>€{{ number_format($pizza['price'], 2) }}</td>
                                    <td>x{{ $pizza['quantity'] }}</td>
                                    <td>
                                        <!-- Pulsante per rimuovere la pizza dal carrello -->
                                        <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger">
                                            <img src="/img/cestino.svg" alt="Rimuovi" class="icon-remove">
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-center">Il carrello &egrave; vuoto.</p>
                @endif
            </div>
            <div class="col-md-4 section-right">
                <div class="total-container">
                    <h3>TOTALE ORDINE</h3>
                    <div style="border-top: 1px solid #ccc; margin: 20px 0;"></div>
                    @if(session('cart') && count(session('cart')) > 0)
                        <p class="total-info">Subtotale prodotti: <strong>€{{ number_format(array_sum(array_map(function($pizza) {
                            return $pizza['price'] * $pizza['quantity'];
                        }, session('cart'))), 2) }}</strong></p>

                        <p class="total-info">Costo della consegna: <strong>€2.00</strong></p>

                        <div style="border-top: 1px solid #ccc; margin: 20px 0;"></div>

                        <p class="fs-4">Totale: <strong>€{{ number_format(array_sum(array_map(function($pizza) {
                            return $pizza['price'] * $pizza['quantity'];
                        }, session('cart'))) + 2, 2) }}</strong></p>

                        <a href="{{ route('checkout.index') }}" class="btn btn-success mt-3 w-100">CHECKOUT</a>
                    @else
                        <p class="text-center">Il carrello &egrave; vuoto.</p>
                    @endif
                </div>
            </div>
        </div>
    </main>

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
