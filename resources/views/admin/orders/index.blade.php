<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Ordini - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        /* Stile per i dettagli dell'ordine */
        .order-details {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .order-details li {
            background-color: #666;
            padding: 6px;
            border-radius: 5px;
            margin-bottom: 3px;
            color: #fff;
        }

        /* Barra di ricerca migliorata */
        form.d-flex {
            max-width: 500px;
            margin: 0 auto;
        }

        .form-control {
            background-color: #333;
            color: #fff;
            border: 1px solid #555;
        }

        .form-control::placeholder {
            color: #bbb;
        }

        .form-control:focus {
            background-color: #444;
            color: #fff;
            border-color: #777;
            box-shadow: none;
        }

        /* Stile per il bottone di ricerca */
        .btn-primary {
            background-color: #007bff;
            border: none;
            transition: background-color 0.3s ease-in-out, transform 0.2s;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
    </style>
    <script>
        function confirmDelete(button) {
            Swal.fire({
                title: 'Sei sicuro?',
                text: "Non potrai annullare questa operazione!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sì, rimuovi!',
                cancelButtonText: 'Annulla'
            }).then((result) => {
                if (result.isConfirmed) {
                    button.closest('form').submit();
                }
            })
        }
    </script>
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
                    <th>Azioni</th>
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
                        <td>
                            <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="delete-order-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger" onclick="confirmDelete(this)">Rimuovi</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
