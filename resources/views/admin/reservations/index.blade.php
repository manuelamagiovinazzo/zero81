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
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            margin: 0;
        }

        .content {
            width: 100%;
            max-width: 900px;
            padding: 20px;
            box-sizing: border-box;
        }

        .table {
            background-color: #2b2b2b;
            color: #fff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #444;
        }

        .table thead th {
            background-color: #444;
            color: #fff;
            border-bottom: 3px solid #555;
            text-align: center;
            padding: 12px;
        }

        .table tbody tr {
            transition: background-color 0.3s ease-in-out;
        }

        .table tbody tr:hover {
            background-color: #3d3d3d;
        }

        .table td {
            vertical-align: middle;
            text-align: center;
            padding: 10px;
            border-color: #555;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
            transition: background-color 0.3s ease-in-out, transform 0.2s;
        }

        .btn-success:hover {
            background-color: #218838;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="content">
    <h1 class="text-center">🍽️ Gestione Prenotazioni</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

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
