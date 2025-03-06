<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Zero81 - Ordina Online!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">

    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: black; 
            color: #FFFFFF; 
            margin: 0;
            padding: 0;
            overflow-x: hidden; 
        }

        
        .hero-image {
            width: 100%;
            height: 100vh; 
        }

        .hero-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('{{ asset('img/welcome/hero-1.jpg') }}');
            background-size: cover;
            background-position: center;
            z-index: -1;
            opacity: 0.5; 
        }


        .hero-logo {
            position: absolute; 
            top: 48%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: fadeIn 1.5s;
        }

  
        .hero-buttons {
            position: absolute;
            top: 72%; 
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            animation: fadeIn 1.5s;
        }

        .btn-custom {
            background-color: #A20021;
            color: white;
            padding: 15px 30px;
            font-family: Lexend;
            font-size: 2.70rem;
            font-weight: bold;
            margin: 15px;
            border: none;
            text-transform: uppercase;
            border-radius: 10px;
        }

        .btn-custom:hover {
            background-color: #F52F57; 
            color: black;
            transition: background-color 0.5s ease;
        }

        .title-paragraph {
            font-size: 2rem;
            font-weight: bold;
            font-family: Lexend, sans-serif;
            color: #A20021;
        }

        .paragraph-right {
            margin-top: 10px;
            font-family: 'Lexend', sans-serif;
            font-size: 1.3rem;
            font-weight: 400;
            background-color: #222;
            padding: 15px;
            border-radius: 10px; 
            box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.5);
        }

        .paragraph-left {
            margin-top: 10px;
            font-family: 'Lexend', sans-serif;
            font-size: 1.3rem;
            font-weight: 400;
            background-color: #222;
            padding: 15px;
            border-radius: 10px; 
            box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.5);
        }

        .carousel-inner {
            border-radius: 10px; 
            overflow: hidden; 
        }   

        .carousel-item img {
            border-radius: 10px; 
            box-shadow: 4px 4px 15px rgba(0, 0, 0, 0.5); 
        }

    </style>
</head>
<body>
    @include('/header_footer/header')


    <div class="hero-image">

        <img src="{{ asset('img/logos/logo-grande2.png') }}" alt="Zero81 Logo Grande" class="hero-logo" style="height: 800px; width: 1250px;">
        <div class="hero-buttons">
            <a href="{{ url('/menus') }}" class="btn btn-custom">Ordina Ora</a>
        </div>
    </div>

    <div class="container content-space">

    </div>


    <div class="container mt-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div id="carouselExample1" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="{{ asset('img/welcome/pizza2.jpg') }}" class="d-block w-100" alt="Pizza 1">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('img/welcome/pizza3.jpg') }}" class="d-block w-100" alt="Pizza 2">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample1" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample1" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <div class="col-md-6">
            <h2 class="title-paragraph">Dove la cultura e il gusto di Napoli si incontrano</h2>
            <p class="paragraph-right">Dal cuore di Napoli a Bologna e Pieve, Zero81 è il punto d'incontro tra musica, tradizione e sapori autentici. Un viaggio che celebra l'anima partenopea attraverso i piatti tipici e le note inconfondibili della nostra terra.</p>
            <p class="paragraph-right"> Vieni a vivere un'esperienza unica, tra gusto e passione per la musica. Ti aspettiamo nei nostri locali!</p>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="title-paragraph">La qualità che nasce dalla tradizione</h2>
            <p class="paragraph-left">Da Zero81, utilizziamo solo farine selezionate di grani emiliani, per garantire un impasto perfetto e dal gusto unico. La nostra scelta di grano è accompagnata da germe di grano e prodotti freschi, che insieme ai latticini campani e all'autentico fiordilatte di Agerola, rendono ogni morso un'esperienza di sapori autentici e freschi. Il nostro impasto ad alta idratazione permette una consistenza leggera e digeribile, per una pizza che racconta la passione e la tradizione della nostra terra.</p>
            <p class="paragraph-left">Vieni a scoprire il vero gusto della pizza, solo con ingredienti di qualità!</p>
        </div>
        <div class="col-md-6">
            <div id="carouselExample2" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="{{ asset('img/welcome/pizza5.jpg') }}" class="d-block w-100" alt="Pizza 5">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('img/welcome/pizza6.jpg') }}" class="d-block w-100" alt="Pizza 6">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample2" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample2" data-bs-slide="next">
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
