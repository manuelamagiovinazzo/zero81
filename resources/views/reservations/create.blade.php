<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prenota un Tavolo - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center text-danger">Prenota un Tavolo 🍽️</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('reservations.store') }}" method="POST" class="mt-4">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nome</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Telefono</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="reservation_time" class="form-label">Data e Ora</label>
                <input type="datetime-local" name="reservation_time" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="guests" class="form-label">Numero di Persone</label>
                <input type="number" name="guests" class="form-control" min="1" required>
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Note (opzionale)</label>
                <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-danger w-100">Prenota Ora</button>
        </form>
    </div>
</body>
</html>
