<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Zero81</title>
    
    <!-- Bootstrap & Google Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background-color: #333;
            color: #fff;
        }
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 8%;
            background-color: #000;
            border-bottom: 1px solid #fff;
            display: flex;
            align-items: center;
            z-index: 1500;
        }
        .container {
            padding-top: 100px;
        }
        .form-control {
            background-color: #555;
            color: #fff;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
        }
        .btn-success {
            display: block;
            width: 100%;
            padding: 15px;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
        }
        footer {
            background-color: #000;
            color: #fff;
            padding: 40px 0;
        }
    </style>
</head>
<body>

<!-- Header -->
<header>
    <nav class="navbar navbar-dark">
        <div class="w-100 d-flex justify-content-between">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('img/logo.png') }}" alt="Zero81 Logo" style="height: 65px; width: 100px;">
            </a>
            <a href="{{ url('/cart') }}">
                <img src="{{ asset('img/logo-carrello.svg') }}" alt="Carrello" class="cart-icon">
            </a>
        </div>
    </nav>
</header>

<!-- Offcanvas Menu -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMenu">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <a href="{{ url('/menus') }}">Ordina Ora</a>
        <a href="{{ url('/contatti') }}">Contatti</a>
        <a href="{{ url('/dove-trovarci') }}">Dove Trovarci</a>
    </div>
</div>

<!-- Contenuto Checkout -->
<div class="container my-5">
    <h1 class="text-center">CHECKOUT</h1>

    <!-- Form di checkout -->
    <form action="{{ route('checkout.confirm') }}" method="POST" class="mt-4">
        @csrf

        <h4>🕒 Seleziona l'orario di consegna:</h4>
        <div class="mb-3">
            <label for="delivery_time" class="form-label">Orario</label>
            <select class="form-control" id="delivery_time" name="delivery_time" required>
                @foreach (range(19, 23) as $hour)
                    @foreach ([0, 30] as $minute)
                        @php
                            $time = sprintf("%02d:%02d", $hour, $minute);
                        @endphp
                        <option value="{{ $time }}" {{ old('delivery_time') == $time ? 'selected' : '' }}>
                            {{ $time }}
                        </option>
                    @endforeach
                @endforeach
            </select>
        </div>

        <h4>👤 Informazioni Personali</h4>
        
        <!-- Nome del cliente -->
        <div class="mb-3">
            <label for="name" class="form-label">Nome e Cognome</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Mario Rossi" value="{{ old('name') }}" required>
        </div>

        <!-- Numero di telefono -->
        <div class="mb-3">
            <label for="phone" class="form-label">📞 Telefono</label>
            <input type="tel" class="form-control" id="phone" name="phone" pattern="[0-9]{10,15}" placeholder="3456789012" value="{{ old('phone') }}" required>
        </div>

        <!-- Indirizzo di consegna -->
        <div class="mb-3">
            <label for="delivery_address" class="form-label">📍 Indirizzo di Consegna</label>
            <input type="text" class="form-control" id="delivery_address" name="delivery_address" placeholder="Via Roma, 10, Napoli" value="{{ old('delivery_address') }}" required>
        </div>

        <h4>💳 Metodo di Pagamento:</h4>
        <div class="mb-3">
            <label for="payment_method" class="form-label">Metodo di pagamento</label>
            <select class="form-control" id="payment_method" name="payment_method" required>
                <option value="contanti" {{ old('payment_method') == 'contanti' ? 'selected' : '' }}>💵 Contanti</option>
                <option value="pos" {{ old('payment_method') == 'pos' ? 'selected' : '' }}>💳 POS (Carta/Bancomat)</option>
            </select>
        </div>

        <!-- Bottone di conferma -->
        <button type="submit" class="btn btn-success btn-lg">✅ Conferma Ordine</button>
    </form>
</div>

<!-- Footer -->
<footer>
    <div class="container text-center">
        <p>&copy; 2024 Zero81 - La pizzeria Napoletana</p>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
