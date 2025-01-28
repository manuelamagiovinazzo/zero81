<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">Elenco Ordini</h1>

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
            <th>Dettagli</th> <!-- Aggiungi questa colonna -->
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ $order->phone }}</td>
                <td>€ {{ number_format($order->total, 2, ',', '.') }}</td>
                <td>{{ $order->payment_method }}</td>
                <td>{{ $order->delivery_address }}</td>
                <td>{{ $order->delivery_time }}</td>
                <td>{{ $order->details }}</td> <!-- Aggiungi qui per mostrare i dettagli -->
            </tr>
        @endforeach
    </tbody>
</table>

        


    </div>
</body>
</html>
