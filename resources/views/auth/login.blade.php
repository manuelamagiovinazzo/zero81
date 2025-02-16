<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Zero81</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #222; /* Sfondo scuro */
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

        .login-container {
            background-color: #333; /* Box scuro */
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }

        .login-container h1 {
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

        .btn-login {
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

        .btn-login:hover {
            background-color: #E67E22; /* Arancione più scuro */
        }

        .alert-danger {
            background-color: #C0392B;
            color: #fff;
            border: none;
        }

        .register-link {
            margin-top: 20px; /* Space above the registration link */
            color: #white;
            text-decoration: italic;
            text-align: left;
        }

        .image-container {
            max-width: 100%;
            height: auto;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
            opacity: 0.8;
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
            background-repeat: no-repeat; /* Evita la ripetizione dell'immagine */ù
        }
    </style>
</head>
<body>

    <div class="left-section">
        <div class="title-container">
            <h1>Accedi o registrati</h1>
        </div>
        <div class="login-container">
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Indirizzo email</label>
                    <input type="email" name="email" class="form-control" placeholder="Email" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>

                <button type="submit" class="btn btn-login">Accedi</button>
            </form>

            <div class="register-link">
                <p>Non sei registrato? Clicca <a href="#">qui</a>.</p>
            </div>
        </div>
    </div>

    <div class="right-section">
        <img src="{{ asset('img/hero-1.jpg') }}" alt="Image" class="image-container">
    </div>

</body>
</html>
