<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background-color: #333;
            color: #fff;
            margin-top: 100px;
            margin: 0;
            padding-top: 6%;         
            overflow-x: hidden; /* Rimuove lo scroll orizzontale */
        }

        .container {
            margin-top: 30px;
        }

        /* Header fisso in alto con bordo bianco */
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
            top: 1%;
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

                /* Footer */
                footer {
            background-color: #000000;
            color: #FFFFFF;
            padding: 40px 0;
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

        .seguici-social {
            font-family: Lexend;
        }

        .social-icons a:hover {
            filter: brightness(0) saturate(100%) invert(38%) sepia(77%) saturate(4928%) hue-rotate(358deg) brightness(104%) contrast(103%);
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
        
    </style>
</head>
<body>

<!-- Header -->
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
        @csrf
        
        <h4>🕒 Seleziona l'orario di consegna:</h4>
            <div class="mb-3">
                <label for="delivery_time" class="form-label">Orario</label>
                <div class="d-flex flex-wrap gap-2" id="time-slot-container">
                    @php
                        $availableTimeSlots = [];
                        // Connect to the database
                        $mysqli = new mysqli("localhost", "manuela", "password", "Zero81");

                        // Check connection
                        if ($mysqli->connect_error) {
                            die("Connection failed: " . $mysqli->connect_error);
                        }

                        // Get the available time slots
                        $sql = "SELECT delivery_time, COUNT(*) as order_count
                                FROM orders
                                WHERE DATE(created_at) = CURDATE()
                                GROUP BY delivery_time";

                        $result = $mysqli->query($sql);

                        // Initialize all time slots as available
                        foreach (range(18, 22) as $hour) {
                            foreach ([0, 30] as $minute) {
                                $startTime = sprintf("%02d:%02d", $hour, $minute);
                                $endHour = $hour;
                                $endMinute = $minute + 30;
                                if ($endMinute >= 60) {
                                    $endHour += 1; // Roll over to the next hour
                                    $endMinute = 0; // Reset minutes to 00
                                }
                                $endTime = sprintf("%02d:%02d", $endHour, $endMinute);
                                $timeSlot = "$startTime-$endTime";
                                $availableTimeSlots[$timeSlot] = true;
                            }
                        }

                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                if ($row['order_count'] >= 4) {
                                    $availableTimeSlots[$row['delivery_time']] = false;
                                }
                            }
                        }

                        // Close the connection
                        $mysqli->close();
                    @endphp

                    @foreach (range(18, 22) as $hour)
                        @foreach ([0, 30] as $minute)
                            @php
                                // Calculate start time
                                $startTime = sprintf("%02d:%02d", $hour, $minute);

                                // Calculate end time
                                $endHour = $hour;
                                $endMinute = $minute + 30;
                                if ($endMinute >= 60) {
                                    $endHour += 1; // Roll over to the next hour
                                    $endMinute = 0; // Reset minutes to 00
                                }
                                $endTime = sprintf("%02d:%02d", $endHour, $endMinute);

                                // Format the time slot
                                $timeSlot = "$startTime-$endTime";
                            @endphp
                            <input type="radio" class="btn-check" name="delivery_time" id="delivery_time_{{ $timeSlot }}" value="{{ $timeSlot }}" {{ old('delivery_time') == $timeSlot ? 'checked' : '' }} {{ !$availableTimeSlots[$timeSlot] ? 'disabled' : '' }} required>
                            <label class="btn btn-outline-primary time-slot-label" for="delivery_time_{{ $timeSlot }}">{{ $timeSlot }}{{ !$availableTimeSlots[$timeSlot] ? ' (Non disponibile)' : '' }}</label>
                        @endforeach
                    @endforeach
                </div>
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

        <!-- Email del cliente -->
        <div class="mb-3">
            <label for="email" class="form-label">📧 Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="email@example.com" required>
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
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const timeSlotLabels = document.querySelectorAll('.time-slot-label');
        const timeSlotContainer = document.getElementById('time-slot-container');

        timeSlotLabels.forEach(label => {
            label.addEventListener('click', function () {
                // Hide all labels except the selected one
                timeSlotLabels.forEach(otherLabel => {
                    if (otherLabel !== label) {
                        otherLabel.style.display = 'none';
                    }
                });

                // Optional: Add a "Change" button to reset the selection
                if (!document.getElementById('change-time-button')) {
                    const changeButton = document.createElement('button');
                    changeButton.id = 'change-time-button';
                    changeButton.className = 'btn btn-secondary mt-2';
                    changeButton.textContent = 'Cambia orario';
                    changeButton.addEventListener('click', function () {
                        // Show all labels again
                        timeSlotLabels.forEach(otherLabel => {
                            otherLabel.style.display = 'inline-block';
                        });
                        // Remove the "Change" button
                        changeButton.remove();
                        // Uncheck the selected radio button
                        document.querySelector('input[name="delivery_time"]:checked').checked = false;
                    });
                    timeSlotContainer.appendChild(changeButton);
                }
            });
        });
    });
</script>

</body>
</html>
