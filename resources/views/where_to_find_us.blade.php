<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dove Trovarci - Zero81</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back_button.css') }}">
    <style>

        body {
            font-family: 'Lexend', sans-serif;
            background-color: #222; /* Sfondo scuro */
            color: #fff; /* Testo bianco */
            margin: 0;
            min-height: 100vh; /* Ensure body takes at least the full viewport height */
            display: flex;
            flex-direction: column; /* Stack header, content, and footer vertically */
            margin-top: 100px;
            overflow-x: hidden; /* Rimuove lo scroll orizzontale */
        }

        /* Sezione Centrale */
        .location-box {
            background-color: #555; /* Colore base */
            border-radius: 20px; /* Angoli arrotondati */
            padding: 20px; /* Spaziatura interna */
            margin: 15px 0; /* Spaziatura esterna */
            color: white; /* Testo bianco */
            transition: background-color 0.3s ease; /* Transizione per l'hover */
        }

        .location-box:hover {
            background-color: #777; /* Colore più chiaro al passaggio del mouse */
        }

        .location-box iframe {
            border-radius: 20px; /* Arrotonda i bordi delle mappe */
        }

        iframe {
            border-radius: 20px; /* Angoli arrotondati per la mappa */
            margin-bottom: 50px;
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

    </style>
</head> 

<body>

    @include('/header_footer/header')
    @include('header_footer/back_button')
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
    @include('/header_footer/footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
