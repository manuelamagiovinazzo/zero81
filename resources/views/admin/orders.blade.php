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
            background-color: #444;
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

        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Indirizzo di Consegna</th>
                    <th>Telefono</th>
                    <th>Orario</th>
                    <th>Ordine</th>
                    <th>Totale</th>
                    <th>Pagamento</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->name }}</td>
                        <td>{{ $order->delivery_address }}</td>
                        <td>{{ $order->phone }}</td>
                        <td>{{ $order->delivery_time }}</td>
                        <td>
                        <td>
                        
                        @php
        $details = json_decode($order->details, true) ?? [];

        // Se il vecchio formato con ID come chiavi è presente, lo corregge automaticamente
        if (!empty($details) && isset($details[1]) && is_array($details[1])) {
            $details = array_values($details);
        }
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
                        <td>€ {{ number_format($order->total, 2, ',', '.') }}</td>
                        <td>{{ ucfirst($order->payment_method) }}</td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
