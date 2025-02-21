<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">

    <style>
        body {
            color: #fff;
            font-family: Lexend, sans-serif;
            display: flex;
            height: 100vh;
            margin: 0;
        }

        .left-section, .right-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .left-section {
            background-color: #222;
        }

        .right-section {
            background-color: #333;
        }

        .register-container {
            background-color: #333; /* Box scuro */
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
            max-width: 400px;
            width: 100%;
            text-align: center;
            animation: fadeIn 2s ease-out;
        }

        .register-container h1 {
            margin-bottom: 20px;
            font-size: 28px;
            font-weight: bold;
            color: #F8C471; /* Giallo arancio */
        }

        .form-label {
            display: block;
            text-align: left;
            color: #fff;
            margin-bottom: 0.5rem; /* Adjust spacing between label and input */
        }

        .form-control {
            background-color: #444;
            border: 1px solid #555;
            color: #fff;
        }

        .form-control:focus {
            background-color: #555;
            border-color: #A20021;
            color: #fff;
        }

        .btn-register {
            background-color: #A20021; /* Giallo arancio */
            border: none;
            color: white;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            border-radius: 5px;
            transition: 0.3s;
        }

        .btn-register:hover {
            background-color: #E67E22; /* Arancione più scuro */
        }

        .alert-danger {
            background-color: #C0392B;
            color: #fff;
            border: none;
        }

        .login-link {
            margin-top: 20px; /* Space above the login link */
            color: #white;
            text-decoration: italic;
            text-align: left;
        }

        .image-container {
            max-width: 100%;
            height: auto;
        }

        .title-container {
            margin-bottom: 20px;
            text-align: center;
        }

        .title-container h1 {
            font-size: 28px;
            font-weight: bold;
            color: #white; /* Giallo arancio */
        }

        .image-container {
            width: 100%;
            height: 100vh; /* Altezza dell'intera finestra */   
            background-size: cover; /* Adatta l'immagine ai bordi mantenendo le proporzioni */
            background-position: center; /* Centra l'immagine */
            background-repeat: no-repeat; /* Evita la ripetizione dell'immagine */
        }
    </style>
</head>
<body>

    <div class="left-section">
        <div class="title-container">
            <h1>Crea un account</h1>
        </div>
        <div class="register-container fade-in">
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nome</label>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Indirizzo email</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password-confirm" class="form-label">Conferma Password</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn btn-register">Registrati</button>
            </form>

            <div class="login-link">
                <p>Hai già un account? <a href="{{ route('login') }}">Accedi qui</a>.</p>
            </div>
        </div>
    </div>

    <div class="right-section">
        <img src="{{ asset('img/login/div-login.png') }}" alt="Image" class="image-container">
    </div>
</body>
</html>
        