<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conferma Ordine - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center">Conferma Ordine</h1>

        <!-- Dettagli ordine -->
        <h4>Dettagli dell'ordine:</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Pizza</th>
                    <th>Prezzo</th>
                    <th>Quantità</th>
                    <th>Totale</th>
                </tr>
            </thead>
            <tbody>
                @foreach (json_decode($order->details, true) as $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>€{{ number_format($item['price'], 2) }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>€{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h4>Totale: €{{ number_format(array_sum(array_column(json_decode($order->details, true), 'price')), 2) }}</h4>

        <!-- Selezione fascia oraria di consegna -->
        <h4>Seleziona la fascia oraria di consegna:</h4>
        <form action="{{ route('order.update', ['orderId' => $order->id]) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="delivery_time" class="form-label">Fascia Oraria</label>
                <select class="form-control" id="delivery_time" name="delivery_time" required>
                    @foreach (range(19, 23) as $hour)
                        @foreach ([0, 30] as $minute)
                            @php
                                $time = sprintf("%02d:%02d", $hour, $minute);
                            @endphp
                            <option value="{{ $time }}" {{ $order->delivery_time == $time ? 'selected' : '' }}>
                                {{ $time }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
            </div>

            <!-- Metodo di pagamento -->
            <h4>Metodo di pagamento:</h4>
            <div class="mb-3">
                <label for="payment_method" class="form-label">Metodo di pagamento</label>
                <select class="form-control" id="payment_method" name="payment_method">
                    <option value="contanti" {{ $order->payment_method == 'contanti' ? 'selected' : '' }}>Contanti</option>
                    <option value="pos" {{ $order->payment_method == 'pos' ? 'selected' : '' }}>POS</option>
                </select>
            </div>

            <!-- Indirizzo di consegna -->
            <div class="mb-3">
                <label for="delivery_address" class="form-label">Indirizzo di Consegna</label>
                <input type="text" class="form-control" id="delivery_address" name="delivery_address" value="{{ $order->address }}" required>
            </div>

            <button type="submit" class="btn btn-success">Conferma Ordine</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>