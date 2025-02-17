<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Prenotazioni - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #222;
            color: #fff;
            padding-top: 5%;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        /* Applica il font Sour Gummy solo al titolo */
        h1 {
            font-family: 'Sour Gummy', sans-serif;
            text-align: center;
            margin-bottom: 30px;
            font-size: 3rem;
            color: red;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 1);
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
            text-align: center;
        }

        .content {
            width: 100%;
            max-width: 900px;
            padding: 30px;
            background-color: #222;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .logout {
            margin-top: auto;
            background: red;
        }

        .logout:hover {
            background: darkred;
        }
    </style>
</head>
<body>

<div class="content">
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

