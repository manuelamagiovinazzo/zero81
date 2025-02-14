<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">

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

        /* Header */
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
            font-size: 5rem;
            font-family: Sour Gummy;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .menu-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .category-section {
            width: 100%;
            margin-bottom: 40px;
        }

        .menu-items {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .menu-card {
            background-color: #fff;
            padding: 15px;
            width: calc(33.333% - 20px);
            box-shadow: 5px 5px 4px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            border-radius: 20px;
            transition: background-color 0.3s ease, box-shadow 0.3s;
            background-color: #555;
        }
        
        .menu-card:hover {
            background-color: #777; /* Colore più chiaro al passaggio del mouse */
            box-shadow: 0px 0px 20px rgb(0, 0, 1);
        }

        .item-name {
            text-align: left;
            font-family: Sour Gummy;
            font-size: 30px;
            margin-top: 10px;
        }

        .item-description {
            font-style: italic;
        }

        .item-price {
            

        }

        .menu-photo {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
        }

        .btn {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            align-items: center; 
        }

        .btn-primary {
            width: 50px;
            height: 50px;
            justify-content: center;
            font-size: 20px;
            text-align: center;
            border-radius: 50%;
            border: none;
            background-color: green;    
        }

        .btn-primary:hover {
            background-color: #90EE90;
        }

        .categories-bar {
            margin-bottom: 20px;
            background-color: #333333;
            padding: 10px 0;
            margin-top: 30px; 
        }

        .categories-bar a {
            color: white;
            font-size: 25px;
        }

        .categories-bar-nav {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 40px;
            padding: 0;
        }

        .categories-bar-link {
            text-decoration: none;
            font-weight: bold;
            padding: 10px;
            transition: color 0.3s;
        }

        .categories-bar-link.active, .categories-bar-link:hover {
            font-size: 35px;
            font-weight: bold;
            background-color: #A20021;
            cursor: pointer;
            border-radius: 10px; /* Rounded borders when selected */
            color: white;
            transition: font-size 0.3s ease-in-out;
        }

        .floating-cart-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .cart-image {
            width: 80px;
            height: 80px;
        }

        .cart-count {
            position: absolute;
            width: 40px;
            height: 40px;
            top: 2px;
            right: 2px;
            background-color: red;
            color: white;
            border-radius: 50px;
            padding: 5px;
            font-size: 30px;
            font-weight: bold;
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

    <div class="container my-5">
    <h1 class="text-center">IL NOSTRO MENÙ</h1>

    <!-- Categories Bar -->
    <nav class="categories-bar">
        <ul class="categories-bar-nav">
            <li class="categories-bar-item">
                <a class="categories-bar-link active" href="#" data-category="all">Tutti</a>
            </li>
            @foreach ($categories as $category)
                <li class="categories-bar-item">
                    <a class="categories-bar-link" href="#" data-category="{{ $category->id }}">{{ $category->name }}</a>
                </li>
            @endforeach
        </ul>
    </nav>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="menu-grid">
        @foreach ($categories as $category)
            <div class="category-section" data-category="{{ $category->id }}">
                <div class="menu-items">
                    @foreach ($category->menus as $item)
                        <div class="menu-card">
                            <img src="{{ asset('img/hero-2.jpg') }}" alt="{{ $item->name }}" class="menu-photo">
                            <h5 class="item-name"> {{ $item->name }}</h5>
                            <pclass="item-description">{{ $item->description }}</p>
                            <p class="item-price"> €{{ number_format($item->price, 2) }}</p>
                            <form action="{{ route('cart.add', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary">+</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="floating-cart-button" onlick="addItemToCart()">
        <img src="{{ asset('img/logo-carrello.svg') }}" alt="Cart" class="cart-image">
    <span class="cart-count">{{ count(session('cart', [])) }}</span>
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
    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.categories-bar-link');
            const categorySections = document.querySelectorAll('.category-section');

            navLinks.forEach(link => {
                link.addEventListener('click', function(event) {
                    event.preventDefault();
                    const category = this.getAttribute('data-category');

                    navLinks.forEach(link => link.classList.remove('active'));
                    this.classList.add('active');

                    categorySections.forEach(section => {
                        if (category === 'all' || section.getAttribute('data-category') === category) {
                            section.style.display = 'block';
                        } else {
                            section.style.display = 'none';
                        }
                    });
                });
            });

            // Show all categories by default
            document.querySelector('[data-category="all"]').click();
        });
    </script>
</body>
</html>

