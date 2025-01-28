<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background-color: #333; /* Sfondo scuro */
            color: #fff; /* Testo bianco */
            margin: 0;
            padding: 0;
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

        h1 {
            font-size: 38px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        h4 {
            font-size: 24px;
            text-align: left;
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: bold;
        }

        .form-control {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 100%;
            margin-bottom: 15px;
            font-size: 14px;
            background-color: #555; /* Grigio chiaro per i form */
            color: #fff;
        }

        .form-control::placeholder {
            color: #ccc;
        }

        .btn-success {
            display: block;
            margin: 30px auto 0;
            background-color: #28a745; /* Verde brillante */
            border: none;
            padding: 20px 40px; /* Maggiore padding per un pulsante più grande */
            color: #fff;
            font-size: 22px; /* Aumentato il font-size */
            font-weight: bold;
            text-transform: uppercase; /* Scritta in caps */
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-align: center;
        }

        .btn-success:hover {
            background-color: #218838; /* Verde più scuro al passaggio */
        }

        .total-section {
            text-align: left;
            margin: 30px 0;
            font-size: 38px;
            font-weight: bold;
        }

        .container {
            padding-top: 80px; /* Spazio sufficiente per non essere coperto dal header */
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

        @media (max-width: 768px) {
            h1 {
                font-size: 28px;
            }

            .btn-success {
                font-size: 18px;
                padding: 15px 30px;
            }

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

    <!-- Header -->
    <header>
        <nav class="navbar navbar-dark">
            <div class="w-100 d-flex justify-content-between">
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
            <a href="{{ url('/contatti') }}">Contatti</a>
            <a href="{{ url('/dove-trovarci') }}">Dove Trovarci</a>
        </div>
    </div>

    <div class="container my-5">
        <h1>CHECKOUT</h1>

        <!-- Modulo di conferma ordine con fascia oraria e altri dettagli -->
    <form action="{{ route('checkout.confirm') }}" method="POST">
        @csrf
        <h4>Seleziona l'orario di consegna:</h4>
        <div class="mb-3">
            <label for="delivery_time" class="form-label">Orario</label>
            <select class="form-control" id="delivery_time" name="delivery_time" required>
                @foreach (range(19, 23) as $hour)
                    @foreach ([0, 30] as $minute)
                        @php
                            $time = sprintf("%02d:%02d", $hour, $minute);
                        @endphp
                        <option value="{{ $time }}" {{ old('delivery_time') == $time ? 'selected' : '' }}>
                            {{ $time }}
                        </option>
                    @endforeach
                @endforeach
            </select>
        </div>

        <h4>Informazioni Personali</h4>
        <!-- Nome del cliente -->
        <div class="mb-3">
            <label for="name" class="form-label">Nome</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <!-- Numero di telefono del cliente -->
        <div class="mb-3">
            <label for="phone" class="form-label">Telefono</label>
            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" required>
        </div>

        <!-- Indirizzo di consegna -->
        <div class="mb-3">
            <label for="delivery_address" class="form-label">Indirizzo di Consegna</label>
            <input type="text" class="form-control" id="delivery_address" name="delivery_address" value="{{ old('delivery_address') }}" required>
        </div>

        <h4>Metodo di pagamento:</h4>
        <div class="mb-3">
            <label for="payment_method" class="form-label">Metodo di pagamento</label>
            <select class="form-control" id="payment_method" name="payment_method">
                <option value="contanti" {{ old('payment_method') == 'contanti' ? 'selected' : '' }}>Contanti</option>
                <option value="pos" {{ old('payment_method') == 'pos' ? 'selected' : '' }}>POS</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Conferma Ordine</button>
    </form>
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
