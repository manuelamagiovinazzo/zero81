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
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back_button.css') }}">

    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background-color: #222; 
            color: #fff; 
            padding-top: 5%; 
        }

        .text-center {
            font-size: 5rem;
            font-family: Sour Gummy;
            border-bottom: 1px solid;
            margin-top: -20px;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 1);
            color: #E0E0E0; 
        }

        .container {
            max-width: 1200px;
        }

        .menu-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .category-section {
            width: 100%;
            margin-bottom: 40px;
        }

        .search-container {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-container.p {

            display: flex;
            text-align: center;
        }

        .search-input {
            width: 100%; 
            padding: 8px;
            border-radius: 10px;
            display: flex;
        }

        .menu-items {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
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
            width: 300px;
            min-height: 400px;
        }

        .menu-card:hover {
            background-color: #777;
            box-shadow: 0px 0px 20px rgb(0, 0, 1);
        }

        .item-name {
            text-align: left;
            font-family: Sour Gummy;
            font-size: 30px;
            margin-top: 10px;
            text-shadow: 0px 2px 2px rgb(0, 0, 1);
        }

        .item-description {
            font-style: italic;
            flex-grow: 1;
        }

        .item-price {
            font-weight: bold;
            font-size: 1rem;
            text-decoration: underline;
        }

        .menu-photo {
            max-width: 100%;
            height: 150px;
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
            background-color: #222;
            padding: 10px 0;
            margin-top: 30px;
        }

        .categories-bar a {
            color: #E0E0E0;
            font-size: 25px;
            text-decoration: none;
            font-weight: bold;
        }

        .categories-bar-nav {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 60px;
            padding: 0;
        }

        .categories-bar-link.active, .categories-bar-link:hover {
            font-size: 35px;
            cursor: pointer;
            color: #E0E0E0;
            transition: font-size 0.3s ease-in-out;
            background-color: #A20021;
            border-radius: 10px;
            padding: 10px;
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

        .cart-link {
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            position: relative;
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
            background-color:rgb(224, 5, 49);
            color: #E0E0E0;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 16px;
            font-weight: bold;
        }

        .allergeni {
            font-size: 1rem;
            font-style: italic;
        }

    </style>
</head>
<body>

    @include('/header_footer/header')
    @include('header_footer/back_button')

    <div class="container my-5">
        <h1 class="text-center">IL NOSTRO MENÙ</h1>

        <div class="search-container">
            <p>🔎</p>
            <input type="text" id="search-input" class="search-input" placeholder="Cerca una pizza..." onkeyup="searchMenu()">
        </div>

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
                            {{-- Costruisci il percorso dell'immagine --}}
                            @php
                                $path = asset('img/' . 'menu/' . $category->name . '/' . $item->name . '.png');
                            @endphp
                            <img src="{{ $path }}" alt="{{ $item->name }}" class="menu-photo">
                            <h5 class="item-name"> {{ $item->name }}</h5>
                            <p class="item-description">{{ $item->description }}</p>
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


        <p class="allergeni">**Attenzione: Alcuni dei nostri piatti possono contenere allergeni come frutta a guscio, latticini, glutine, crostacei 
            e altri ingredienti. Se hai esigenze dietetiche particolari o allergie alimentari, ti preghiamo di informare il nostro staff prima di effettuare 
            l'ordine. Faremo del nostro meglio per soddisfare le tue necessità e garantire un'esperienza sicura e piacevole.</p>

        <div class="floating-cart-button">
            <a href="/cart" class="cart-link">
                <img src="{{ asset('img/logos/logo-carrello.svg') }}" alt="Cart" class="cart-image">
                <span class="cart-count">{{ count(session('cart', [])) }}</span>
            </a>
        </div>

    </div>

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

            document.querySelector('[data-category="all"]').click();
        });
    </script>

    <script>
        function searchMenu() {
            const query = document.getElementById('search-input').value.toLowerCase();
            const categories = document.querySelectorAll('.category-section');

            categories.forEach(category => {
                const menuItems = category.querySelectorAll('.menu-card');
                let categoryHasMatches = false;

                menuItems.forEach(item => {
                    const itemName = item.querySelector('.item-name').textContent.toLowerCase();
                    const itemDescription = item.querySelector('.item-description').textContent.toLowerCase();

                    if (itemName.includes(query) || itemDescription.includes(query)) {
                        item.style.display = 'block';
                        categoryHasMatches = true;
                    } else {
                        item.style.display = 'none';
                    }
                });

                category.style.display = categoryHasMatches ? 'block' : 'none';
            });
        }
    </script>
</body>
</html>


