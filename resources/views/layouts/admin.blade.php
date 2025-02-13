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
        }

        .sidebar {
            width: 250px;
            background-color: #1e1e1e;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
            margin-bottom: 10px;
            background: #ff4500;
            text-align: center;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #d03a00;
        }

        .content {
            flex: 1;
            padding: 20px;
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
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="{{ url('/admin') }}">Dashboard</a>
        <a href="{{ url('/admin/reservations') }}">Gestione Prenotazioni</a> <!-- 🔥 Aggiunto -->
        <a href="{{ url('/admin/orders') }}">Gestione Ordini</a>

        <!-- Form di logout con metodo POST -->
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-danger logout">Logout</button>
        </form>
    </div>

    <div class="content">
        @yield('content')
    </div>
</body>
</html>
