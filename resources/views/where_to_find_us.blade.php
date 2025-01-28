<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dove Trovarci - Zero81</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

        
    body {
            font-family: 'Lexend', sans-serif;
            background-color: #333; /* Sfondo scuro */
            color: #fff; /* Testo bianco */
            margin: 0;
            min-height: 100vh; /* Ensure body takes at least the full viewport height */
            display: flex;
            flex-direction: column; /* Stack header, content, and footer vertically */
            padding-top: 5%; /* Add padding to avoid header overlap */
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

        .location-box {
            background-color: #555; /* Colore base */
            border-radius: 10px; /* Angoli arrotondati */
            padding: 20px; /* Spaziatura interna */
            margin: 15px 0; /* Spaziatura esterna */
            color: white; /* Testo bianco */
            transition: background-color 0.3s ease; /* Transizione per l'hover */
        }

        .location-box:hover {
            background-color: #777; /* Colore più chiaro al passaggio del mouse */
        }

        .location-box iframe {
            border-radius: 10px; /* Arrotonda i bordi delle mappe */
        }

        iframe {
            border-radius: 10px; /* Angoli arrotondati per la mappa */
            margin-bottom: 50px;

        }

        .carousel-item img {
            object-fit: cover;
            height: 400px; /* Altezza fissa per le immagini */
        }

        /* Footer */
        footer {
            background-color: #000000;
            color: #FFFFFF;
            padding: 40px 0;
            width: 100%; /* Ensure footer spans the full width */
            margin-top: auto; /* Push footer to the bottom */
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

            .btn-primary {
                font-size: 18px;
                padding: 10px 20px;
            }

            .footer-section {
                text-align: center;
            }

            .social-icons {
                text-align: center;
            }

            .order-success-logo {
                height: 200px;
                width: 200px;
            }

            .text-center-important {
                font-size: 20px;
            }

            .text-center-semi-important {
                font-size: 18px;
            }

            iframe {
                width: 100%; /* Adatta la mappa alla larghezza del contenitore */
                height: 300px; /* Altezza ridotta per schermi piccoli */
            }

            .map-container {
                padding: 5px; /* Riduci il padding su dispositivi piccoli */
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
    <div class="container my-5">
    <h1 class="text-center" style="font-weight: bold;">DOVE TROVARCI</h1>

    <!-- Visualizzazione desktop -->
    <div class="row d-none d-md-flex">
        <!-- Prima sede -->
        <div class="col-lg-4">
            <div class="location-box text-center">
                <h3>San Giorgio di Piano</h3>
                <p><strong>Via Andrea Costa, 21/a, San Giorgio di Piano BO</strong></p>
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11084.321424280084!2d11.344558267296208!3d44.62315434897996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x477fc531b40da02f%3A0x4d403312b7c94b1e!2sVia%20Andrea%20Costa%2C%2021a%2C%2040016%20San%20Giorgio%20di%20Piano%20BO!5e0!3m2!1sit!2sit!4v1700000000000!5m2!1sit!2sit" 
                    width="100%" 
                    height="500" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
        <!-- Seconda sede -->
        <div class="col-lg-4">
            <div class="location-box text-center">
                <h3>Pieve di Cento</h3>
                <p><strong>Via A. Gramsci, 77/A, Pieve di Cento BO</strong></p>
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11083.963059401693!2d11.28791926732097!3d44.71656664908657!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x477ffae16c3a8b03%3A0xd27b8c7202b76120!2sVia%20Antonio%20Gramsci%2C%2077A%2C%2040066%20Pieve%20di%20Cento%20BO!5e0!3m2!1sit!2sit!4v1700000000000!5m2!1sit!2sit" 
                    width="100%" 
                    height="500" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
        <!-- Terza sede -->
        <div class="col-lg-4">
            <div class="location-box text-center">
                <h3>Bologna</h3>
                <p><strong>Via Don Luigi Sturzo, 33d, Bologna BO</strong></p>
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11084.000620459815!2d11.316271367308732!3d44.501785049018665!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x477fd4935d097cfd%3A0xb87c4a8b0a0ebcf7!2sVia%20Don%20Luigi%20Sturzo%2C%2033d%2C%2040135%20Bologna%20BO!5e0!3m2!1sit!2sit!4v1700000000000!5m2!1sit!2sit" 
                    width="100%" 
                    height="500" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>

    <!-- Carosello per mobile -->
    <div id="locationCarousel" class="carousel slide d-md-none" data-bs-ride="carousel">
        <div class="carousel-inner">
            <!-- Prima sede -->
            <div class="carousel-item active">
                <div class="location-box text-center">
                    <h3>San Giorgio di Piano</h3>
                    <p><strong>Via Andrea Costa, 21/a, San Giorgio di Piano BO</strong></p>
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11084.321424280084!2d11.344558267296208!3d44.62315434897996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x477fc531b40da02f%3A0x4d403312b7c94b1e!2sVia%20Andrea%20Costa%2C%2021a%2C%2040016%20San%20Giorgio%20di%20Piano%20BO!5e0!3m2!1sit!2sit!4v1700000000000!5m2!1sit!2sit" 
                        max-width="100%" 
                        height="300" 
                        style="border:0;" 
                        allowfullscreen="" 
                        style="border:0; margin-right: 40px; z-index: 1000 "
                        loading="lazy">
                    </iframe>
                </div>
            </div>
            <!-- Seconda sede -->
            <div class="carousel-item">
                <div class="location-box text-center">
                    <h3>Pieve di Cento</h3>
                    <p><strong>Via A. Gramsci, 77/A, Pieve di Cento BO</strong></p>
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11083.963059401693!2d11.28791926732097!3d44.71656664908657!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x477ffae16c3a8b03%3A0xd27b8c7202b76120!2sVia%20Antonio%20Gramsci%2C%2077A%2C%2040066%20Pieve%20di%20Cento%20BO!5e0!3m2!1sit!2sit!4v1700000000000!5m2!1sit!2sit" 
                        width="100%" 
                        height="300" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
            <!-- Terza sede -->
            <div class="carousel-item">
                <div class="location-box text-center">
                    <h3>Bologna</h3>
                    <p><strong>Via Don Luigi Sturzo, 33d, Bologna BO</strong></p>
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11084.000620459815!2d11.316271367308732!3d44.501785049018665!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x477fd4935d097cfd%3A0xb87c4a8b0a0ebcf7!2sVia%20Don%20Luigi%20Sturzo%2C%2033d%2C%2040135%20Bologna%20BO!5e0!3m2!1sit!2sit!4v1700000000000!5m2!1sit!2sit" 
                        width="100%" 
                        height="300" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#locationCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#locationCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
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
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
