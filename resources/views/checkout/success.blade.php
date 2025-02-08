<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordine Confermato - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background-color: #333;
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: 8%;
        }
        .content-box {
            background-color: #555;
            border-radius: 10px;
            box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.5);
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
            font-size: 60px;
            font-weight: bold;
            color: #90EE90;
        }
        .text-center-small { font-size: 25px; }
        .text-center-important {
            font-size: 28px;
            font-weight: bold;
            color: #fff;
            margin-top: 20px;
        }
        .text-center-semi-important { font-size: 24px; color: #fff; margin-top: 10px; }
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
            font-size: 24px;
            padding: 15px 30px;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover { background-color: #8A001B; }
        footer {
            background-color: #000;
            color: #fff;
            padding: 40px 0;
            width: 100%;
            margin-top: auto;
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
                <a href="{{ url('/cart') }}">
                    <img src="{{ asset('img/logo-carrello.svg') }}" alt="Carrello" class="cart-icon">
                </a>
            </div>
        </nav>
    </header>

    <div class="content-box">
        @if(session('order_details'))
            @php $orderDetails = session('order_details'); @endphp
            <h1 class="text-center">COMPLIMENTI!</h1>
            <p class="text-center-small">Il tuo ordine è stato effettuato con successo.</p>
            <img src="{{ asset('img/ordine-successo.png') }}" alt="Logo Successo" class="order-success-logo">
            <p class="text-center-important">
                Verrà consegnato entro le <strong>{{ $orderDetails['delivery_time'] ?? 'orario non disponibile' }} e la successiva mezz'ora.</strong>
            </p>
            <p class="text-center-semi-important">
                Tieni a portata di mano il telefono perché sarai contattato dal corriere.
            </p>
        @else
            <h1 class="text-center">Errore!</h1>
            <p class="text-center-small">Non abbiamo trovato i dettagli del tuo ordine.</p>
        @endif

        <div class="text-center">
            <a href="{{ url('/') }}" class="btn btn-primary">Torna alla Home</a>
        </div>
    </div>

    <footer>
        <div class="container text-center">
            <p>&copy; 2024 Zero81 - La pizzeria Napoletana in provincia di Bologna</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
