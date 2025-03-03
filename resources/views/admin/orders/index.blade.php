<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Ordini - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #222;
            color: #fff;
        }
        .table {
            background-color: #333;
            color: #fff;
        }
        .table th {
            background-color: white;
        }
        .table td {
            vertical-align: middle;
        }
        .order-details {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .order-details li {
            background-color: #555;
            padding: 5px;
            border-radius: 5px;
            margin-bottom: 3px;
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">📦 Gestione Ordini</h1>
        
        <!-- Barra di ricerca -->
         <form action="{{ route('admin.orders.index') }}" method="GET" class="mb-3 d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Cerca per ID o cliente" value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">Cerca</button>
        </form>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Telefono</th>
                    <th>Totale</th>
                    <th>Metodo di Pagamento</th>
                    <th>Indirizzo di Consegna</th>
                    <th>Fascia Oraria</th>
                    <th>Dettagli</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->name }}</td>
                        <td>{{ $order->phone }}</td>
                        <td>€ {{ number_format((float) $order->total, 2, ',', '.') }}</td>
                        <td>{{ ucfirst($order->payment_method) }}</td>
                        <td>{{ $order->delivery_address }}</td>
                        <td>{{ $order->delivery_time }}</td>
                        <td>
                            @php
                                // Assicura che details sia un array (decodifica se necessario)
                                $details = is_string($order->details) ? json_decode($order->details, true) : $order->details;
                            @endphp

                            @if(is_array($details) && count($details) > 0)
                                <ul class="order-details">
                                    @foreach($details as $item)
                                        <li>{{ $item['name'] }} x{{ $item['quantity'] }}</li>
                                    @endforeach
                                </ul>
                            @else
                                Nessun dettaglio disponibile
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
