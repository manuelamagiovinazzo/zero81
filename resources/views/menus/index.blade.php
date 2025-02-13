<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center">Menu di Zero81</h1>

        <!-- Mostra il messaggio di successo se presente -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Accordion per le categorie -->
        <div class="accordion" id="menuAccordion">
            @foreach ($categories as $category)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading{{ $category->id }}">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $category->id }}" aria-expanded="true" aria-controls="collapse{{ $category->id }}">
                            {{ $category->name }}
                        </button>
                    </h2>
                    <div id="collapse{{ $category->id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $category->id }}" data-bs-parent="#menuAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                @foreach ($category->menus as $item)
                                    <div class="col-md-4 my-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $item->name }}</h5>
                                                <p class="card-text">{{ $item->description }}</p>
                                                <p class="card-text"><strong>Prezzo:</strong> €{{ number_format($item->price, 2) }}</p>

                                                <!-- Aggiungi al carrello -->
                                                <form action="{{ route('cart.add', $item->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary">Aggiungi al carrello</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pulsante per visualizzare il carrello -->
        <a href="{{ route('cart.index') }}" class="btn btn-success mt-3">Visualizza Carrello (<span id="cart-count">{{ count(session('cart', [])) }}</span>)</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

