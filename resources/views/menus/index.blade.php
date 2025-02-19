<!DOCTYPE html>
<html lang="it">
<head>
    <!-- Impostazione dei metadati per la pagina -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Zero81</title>

    <!-- Inclusione di librerie CSS esterne (Bootstrap e Google Fonts) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back_button.css') }}">

    <style>
        /* Impostazioni generali per il corpo della pagina */
        body {
            font-family: 'Lexend', sans-serif;
            background-color: #222; /* Sfondo scuro */
            color: #fff; /* Testo bianco */
            padding-top: 5%; /* Spazio aggiuntivo per evitare sovrapposizione con l'intestazione */
        }

        /* Stile del titolo centrato */
        .text-center {
            font-size: 5rem;
            font-family: Sour Gummy;
            border-bottom: 1px solid;
            margin-top: -20px;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 1);
        }

        /* Container principale per il layout */
        .container {
            max-width: 1200px;
        }

        /* Layout a griglia per i menu */
        .menu-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        /* Sezione delle categorie di menu */
        .category-section {
            width: 100%;
            margin-bottom: 40px;
        }

        /* Contenitore di ricerca per il menu */
        .search-container {
            display: flex; /* Usa Flexbox per il layout */
            gap: 20px; /* Spazio tra gli elementi */
        }

        /* Layout per i piatti del menu */
        .menu-items {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        /* Stile della carta del menu */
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

        /* Effetto hover sulla carta del menu */
        .menu-card:hover {
            background-color: #777; /* Colore più chiaro al passaggio del mouse */
            box-shadow: 0px 0px 20px rgb(0, 0, 1);
        }

        /* Stile del nome dell'elemento nel menu */
        .item-name {
            text-align: left;
            font-family: Sour Gummy;
            font-size: 30px;
            margin-top: 10px;
        }

        /* Stile della descrizione dell'elemento */
        .item-description {
            font-style: italic;
        }

        /* Stile per la foto del menu */
        .menu-photo {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
        }

        /* Stile per il pulsante di aggiunta al carrello */
        .btn {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Stile del pulsante principale */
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

        /* Effetto hover per il pulsante */
        .btn-primary:hover {
            background-color: #90EE90;
        }

        /* Barra di categorie */
        .categories-bar {
            margin-bottom: 20px;
            background-color: #222;
            padding: 10px 0;
            margin-top: 30px;
        }

        /* Link della barra di categorie */
        .categories-bar a {
            color: white;
            font-size: 25px;
        }

        /* Layout della barra di navigazione delle categorie */
        .categories-bar-nav {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 40px;
            padding: 0;
        }

        /* Link della categoria (per una visualizzazione attiva e hover) */
        .categories-bar-link.active, .categories-bar-link:hover {
            font-size: 35px;
            font-weight: bold;
            background-color: #A20021;
            cursor: pointer;
            border-radius: 10px; /* Bordo arrotondato quando selezionato */
            color: white;
            transition: font-size 0.3s ease-in-out;
        }

        /* Pulsante flottante per il carrello */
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

        /* Link del carrello (con contatore degli articoli) */
        .cart-link {
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none; /* Rimuove la sottolineatura dal link */
            position: relative; /* Necessario per il posizionamento assoluto del contatore */
        }

        /* Immagine del carrello */
        .cart-image {
            width: 80px;
            height: 80px;
        }

        /* Contatore degli articoli nel carrello */
        .cart-count {
            position: absolute;
            width: 40px;
            height: 40px;
            top: 2px;
            right: 2px;
            background-color: red;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 16px;
            font-weight: bold;
            line-height: 1; /* Allinea il testo al centro */
        }

        /* Testo sugli allergeni */
        .allergeni {
            font-size: 1rem;
            font-style: italic;
        }

    </style>
</head>
<body>

    <!-- Inclusione del file header e del pulsante indietro -->
    @include('/header_footer/header')
    @include('header_footer/back_button')

    <!-- Contenitore principale del menu -->
    <div class="container my-5">
        <h1 class="text-center">IL NOSTRO MENÙ</h1>

        <!-- Sezione di ricerca del menu -->
        <div class="search-container">
            <p>🔎</p>
            <input type="text" id="search-input" class="search-input" placeholder="Cerca una pizza..." onkeyup="searchMenu()">
        </div>

        <!-- Barra di categorie -->
        <nav class="categories-bar">
            <ul class="categories-bar-nav">
                <li class="categories-bar-item">
                    <a class="categories-bar-link active" href="#" data-category="all">Tutti</a>
                </li>
                <!-- Ciclo per visualizzare le categorie dinamicamente -->
                @foreach ($categories as $category)
                    <li class="categories-bar-item">
                        <a class="categories-bar-link" href="#" data-category="{{ $category->id }}">{{ $category->name }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <!-- Messaggio di successo -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Visualizzazione dei piatti del menu -->
        <div class="menu-grid">
            @foreach ($categories as $category)
                <div class="category-section" data-category="{{ $category->id }}">
                    <div class="menu-items">
                        @foreach ($category->menus as $item)
                            <div class="menu-card">
                                <img src="{{ asset('img/hero-2.jpg') }}" alt="{{ $item->name }}" class="menu-photo">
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

        <!-- Nota sugli allergeni -->
        <p class="allergeni">**Attenzione: Alcuni dei nostri piatti possono contenere allergeni come frutta a guscio, latticini, glutine, crostacei 
            e altri ingredienti. Se hai esigenze dietetiche particolari o allergie alimentari, ti preghiamo di informare il nostro staff prima di effettuare 
            l'ordine. Faremo del nostro meglio per soddisfare le tue necessità e garantire un'esperienza sicura e piacevole.</p>

        <!-- Pulsante flottante per il carrello -->
        <div class="floating-cart-button">
            <a href="/cart" class="cart-link">
                <img src="{{ asset('img/logo-carrello.svg') }}" alt="Cart" class="cart-image">
                <span class="cart-count">{{ count(session('cart', [])) }}</span>
            </a>
        </div>

    </div>

    <!-- Inclusione di Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script per la gestione delle categorie di menu -->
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

            // Mostra tutte le categorie di default
            document.querySelector('[data-category="all"]').click();
        });
    </script>

    <!-- Script per la ricerca del menu -->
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

                // Nascondi la categoria se non ci sono piatti che corrispondono alla ricerca
                category.style.display = categoryHasMatches ? 'block' : 'none';
            });
        }
    </script>
</body>
</html>


