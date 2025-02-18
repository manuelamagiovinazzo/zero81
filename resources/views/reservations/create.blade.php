<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prenota un Tavolo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/back_button.css') }}">

    <!-- Aggiungi il CSS di flatpickr -->
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Lexend', sans-serif;
            background-color: #222; /* Sfondo scuro */
            color: #fff; /* Testo bianco */
            margin: 0;
            min-height: 100vh; /* Ensure body takes at least the full viewport height */
            display: flex;
            flex-direction: column; /* Stack header, content, and footer vertically */
            padding-top: 100px; /* Add padding to avoid header overlap */
            overflow-x: hidden; /* Rimuove lo scroll orizzontale */
        }

        .text-center {
            font-size: 5rem;
            font-family: Sour Gummy;
            border-bottom: 1px solid;
            margin-top: -20px;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 1);
        }
    </style>
</head>
<body>
@include('/header_footer/header')
@include('header_footer/back_button')
    <div class="container my-5">
        <h1 class="text-center text-danger">Prenota un Tavolo</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('reservations.store') }}" method="POST" class="mt-4">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">👤 Nome</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">📞 Telefono</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="reservation_time" class="form-label">🕒 Data e Ora</label>
                <!-- Campo per selezionare data e ora -->
                <input type="text" name="reservation_time" id="reservation_time" class="form-control" placeholder="Seleziona data e ora" required>
            </div>

            <div class="mb-3">
                <label for="guests" class="form-label">👥 Numero di Persone</label>
                <input type="number" name="guests" class="form-control" min="1" required>
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Note (opzionale)</label>
                <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-danger w-100">Prenota Ora</button>
        </form>
    </div>
    @include('/header_footer/footer')

    <!-- Aggiungi il JS di flatpickr -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        // Inizializza flatpickr per il campo di selezione data e ora
        flatpickr("#reservation_time", {
            enableTime: true,
            dateFormat: "Y-m-d H:i", 
            time_24hr: true,
            minDate: "today",
            minuteIncrement: 15,
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
