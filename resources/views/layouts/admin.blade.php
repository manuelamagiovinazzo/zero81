<!-- resources/views/layouts/admin.blade.php -->
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            height: 100vh;
            background-color: #121212;
            color: white;
            font-family: Arial, sans-serif;
            justify-content: center; /* Centra il contenuto orizzontalmente */
            align-items: center; /* Centra il contenuto verticalmente */
        }

        .content {
            width: 100%; /* Rende il contenuto più largo */
            max-width: 900px; /* Imposta una larghezza massima per non allargare troppo */
            padding: 30px;
            background-color: #222;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .logout {
            margin-top: auto;
            background: red;
        }

        .logout:hover {
            background: darkred;
        }
    </style>
</head>
<body>
    <!-- Contenuto principale -->
    <div class="content">
        @yield('content')

        <!-- Form di logout -->
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-danger logout">Logout</button>
        </form>
    </div>
</body>
</html>

