<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grazie! Ordine Confermato</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background: linear-gradient(to right, #333, #111);  
            color: #fff;
            max-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: 1%;
            padding-bottom: 5%;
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
            box-shadow: 10px 10px 30px rgba(0, 0, 0, 1);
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
            font-size: 4rem;
            font-weight: bold;
            color:rgb(16, 172, 16);
            font-family: Sour Gummy;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 1);
        }

        .text-center-small { 
            font-size: 25px; 
        }

        .text-center-important {
            font-size: 28px;
            font-weight: bold;
            color: #fff;
            margin-top: 20px;
        }

        .text-center-semi-important { 
            font-size: 23px; 
            color: white; 
            margin-top: 10px; 
        }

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
            font-size: 2rem;
            padding: 15px 30px;
            margin-top: 20px;
            transition: background-color 0.3s ease;
            font-weight: bold;
        }

        .btn-primary:hover { 
            background-color: #8A001B; 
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

<div class="content-box">
        @if(session('order_details'))
            @php $orderDetails = session('order_details'); @endphp
            <h1 class="text-center">COMPLIMENTI!</h1>
            <p class="text-center-important">
                Ordine: #{{ $orderDetails['id'] ?? 'ID non disponibile' }}
            </p>
            <img src="{{ asset('img/ordine-successo.png') }}" alt="Logo Successo" class="order-success-logo">
            <p class="text-center-important">
            🕒 Verrà consegnato entro le <strong>{{ $orderDetails['delivery_time'] ?? 'orario non disponibile' }}</strong>
            </p>
            <p class="text-center-semi-important">
            📲 Al momento della consegna verrai contattato al numero:
            </p>

            <p class="text-center-semi-important" style="font-weight: bold; font-size: 35px">
            +39 {{ $orderDetails['phone'] }}
            </p>    
        @else
            <h1 class="text-center">Errore!</h1>
            <p class="text-center-small">Non abbiamo trovato i dettagli del tuo ordine.</p>
        @endif

        <div class="text-center">
            <a href="{{ url('/menus') }}" class="btn btn-primary">ORDINA ANCORA</a>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
