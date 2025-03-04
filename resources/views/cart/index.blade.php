<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrello - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back_button.css') }}">
    <style>
        body {
            background-color: #222;
            color: #ffffff;
            font-family: 'Lexend', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding-top: 5%;
        }

        .container {
            border-radius: 10px;
            flex-grow: 1;
            margin: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .text-center {
            font-family: Sour Gummy;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 1);
        }

        .table {
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            overflow: hidden;
            box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.5);
        }

        .table td {
            border: none;
            background: #555;
            vertical-align: middle;
            color: white;
        }

        .btn-danger {
            color: #fff;
        }

        .btn-success {
            color: #fff;
            font-size: 1.5rem;
            padding: 15px;
            background-color: #28a745;
            display: block;
            font-size: 22px; /* Aumentato il font-size */
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-align: center;
        }

        .btn-success:hover {
            background-color: #218838; /* Verde più scuro al passaggio */
        }

        .section-left, .section-right {
            padding: 20px;
        }

        .section-left {
            border-right: 1px solid #555;
        }

        .total-container {
            background-color: #555;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.5);
        }

        .icon-remove {
            width: 20px;
            height: 20px;
        }

        h1, h3 {
            text-align: center;
            font-weight: bold;
        }

        .total-info {
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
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
    
    @include('/header_footer/header')
    @include('header_footer/back_button')
    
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

    <main class="container my-5">
        <div class="row">
            <div class="col-md-8 section-left">
                <h1 class="text-center">🛒 IL TUO CARRELLO</h1>

                <!-- Mostra il messaggio di successo se presente -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('cart') && count(session('cart')) > 0)
                    <table class="table">
                        <tbody>
                            @foreach(session('cart') as $id => $pizza)
                                <tr>
                                    <td>{{ $pizza['name'] }}</td>
                                    <td>x{{ $pizza['quantity'] }}</td>
                                    <td>€{{ number_format($pizza['price'], 2) }}</td>

                                    <td>
                                        <!-- Pulsante per rimuovere la pizza dal carrello -->
                                        <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger">
                                            <img src="/img/logos/cestino.svg" alt="Rimuovi" class="icon-remove">
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-center">Il carrello &egrave; vuoto.</p>
                @endif
            </div>
            <div class="col-md-4 section-right">
                <div class="total-container">
                    <h3>RIEPILOGO</h3>
                    <div style="border-top: 1px solid #ccc; margin: 20px 0;"></div>
                    @if(session('cart') && count(session('cart')) > 0)
                        <p class="total-info">Subtotale prodotti: <strong>€{{ number_format(array_sum(array_map(function($pizza) {
                            return $pizza['price'] * $pizza['quantity'];
                        }, session('cart'))), 2) }}</strong></p>

                        <p class="total-info">Costo della consegna: <strong>€2.00</strong></p>

                        <div style="border-top: 1px solid #ccc; margin: 20px 0;"></div>

                        <p class="fs-4">Totale: <strong>€{{ number_format(array_sum(array_map(function($pizza) {
                            return $pizza['price'] * $pizza['quantity'];
                        }, session('cart'))) + 2, 2) }}</strong></p>

                        <a href="{{ route('checkout.index') }}" class="btn btn-success mt-3 w-100">CHECKOUT</a>
                    @else
                        <p class="text-center">Il carrello &egrave; vuoto.</p>
                    @endif
                </div>
            </div>
        </div>
    </main>
    
    @include('/header_footer/footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
