<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Effettua un Ordine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
    <div class="container my-5">
        <h1 class="text-center">Effettua un Ordine</h1>
        <form action="{{ route('orders.store') }}" method="POST" class="mt-4">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nome</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Il tuo nome" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Telefono</label>
                <input type="text" class="form-control" id="phone" name="phone" placeholder="Il tuo numero di telefono" required>
            </div>
            <div class="mb-3">
                <label for="details" class="form-label">Dettagli dell'Ordine</label>
                <textarea class="form-control" id="details" name="details" rows="4" placeholder="Descrivi il tuo ordine" required></textarea>
            </div>
            <div class="mb-3">
                <label for="payment_method" class="form-label">Metodo di Pagamento</label>
                <select class="form-select" id="payment_method" name="payment_method" required>
                    <option value="contanti">Contanti</option>
                    <option value="pos">POS</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="delivery_address" class="form-label">Indirizzo di Consegna</label>
                <input type="text" class="form-control" id="delivery_address" name="delivery_address" placeholder="Indirizzo di consegna" required>
            </div>
            <div class="mb-3">
                <label for="delivery_time" class="form-label">Fascia Oraria di Consegna</label>
                <input type="text" class="form-control" id="delivery_time" name="delivery_time" placeholder="E.g., 18:00" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Invia Ordine</button>
        </form>
    </div>
</body>
</html>
