<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordini in Corso - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #222;
            color: #fff;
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
    <div class="container my-5">
        <h1 class="text-center mb-4">📦 Ordini in Corso</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Ordine</th>
                    <th>Cliente</th>
                    <th>Indirizzo di Consegna</th>
                    <th>Telefono</th>
                    <th>Data</th>
                    <th>Fascia Oraria</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->delivery_address }}</td>
                    <td>{{ $order->phone }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $order->delivery_time }}</td>
                    <td>
                        <form action="{{ route('admin.orders.complete', $order->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-success">Completa Ordine</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>