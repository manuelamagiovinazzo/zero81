<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contatti - Zero81</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    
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
            overflow-x: hidden; /* Rimuove lo scroll orizzontale */
        }

    </style>
</head>

<body>
    @include('/header_footer/header')
    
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
        <h1 class="text-center">Contatti</h1>
        <p class="text-center">Per qualsiasi informazione, puoi contattarci tramite:</p>
        <ul>
            <li><strong>Telefono:</strong> <a href="tel:+39514852348">0514852348</a></li>
            <li><strong>Facebook:</strong> <a href="https://www.facebook.com/zero81pizzeria" target="_blank">Zero81 Pizzeria su Facebook</a></li>
            <li><strong>Instagram:</strong> <a href="https://www.instagram.com/zero81pizzeria/" target="_blank">Zero81 Pizzeria su Instagram</a></li>
        </ul>
    </div>

    @include('/header_footer/footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
