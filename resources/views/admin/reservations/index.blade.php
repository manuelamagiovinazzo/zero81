<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Prenotazioni - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center text-danger">Gestione Prenotazioni 🍽️</h1>

        <table class="table table-dark table-hover mt-4">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Telefono</th>
                    <th>Data & Ora</th>
                    <th>Persone</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reservations as $reservation)
                    <tr>
                        <td>{{ $reservation->name }}</td>
                        <td>{{ $reservation->phone }}</td>
                        <td>{{ date('d/m/Y H:i', strtotime($reservation->reservation_time)) }}</td>
                        <td>{{ $reservation->guests }}</td>
                        <td>{{ $reservation->notes ?? 'Nessuna' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
