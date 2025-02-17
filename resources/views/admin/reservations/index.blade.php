
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Prenotazioni - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #222;
            color: #fff;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 32px;
            color: red;
        }

        .table {
            background-color: #333;
            color: #fff;
        }

        .table th {
            background-color: #444;
            color: #fff;
        }

        .table td {
            vertical-align: middle;
        }

        .reservation-details {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .reservation-details li {
            background-color: #555;
            padding: 5px;
            border-radius: 5px;
            margin-bottom: 3px;
        }

        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <h1>🍽️ Gestione Prenotazioni</h1>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tabella Prenotazioni -->
    <table class="table table-bordered table-hover">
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
