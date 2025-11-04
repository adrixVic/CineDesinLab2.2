<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Desinlab Cine')</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #1a001f;
            color: white;
            margin: 0;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #4b0082;
            padding: 15px 40px;
        }
        header .logo {
            display: flex;
            align-items: center;
        }
        header .logo img {
            width: 60px;
            margin-right: 10px;
            border-radius: 50%;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: 600;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .user-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-actions a {
            color: white;
            font-weight: bold;
            text-decoration: none;
        }
        footer {
            text-align: center;
            padding: 20px;
            background-color: #2e003e;
            color: #ccc;
            font-size: 0.9em;
            margin-top: 40px;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 30px;
        }
        .movie-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        .movie-card {
            background-color: #2e004f;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.4);
            transition: transform 0.2s ease;
        }
        .movie-card:hover {
            transform: scale(1.03);
        }
        .movie-card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }
        .movie-info {
            padding: 15px;
        }
        .movie-info h3 {
            margin: 0;
            font-size: 1.3em;
            color: #d6b6ff;
        }
        .schedules {
            margin: 10px 0;
        }
        .schedules span {
            background: #6a0dad;
            padding: 6px 10px;
            margin: 3px;
            border-radius: 8px;
            display: inline-block;
        }
        .buy-btn {
            background-color: #b300ff;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 15px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
        }
        .buy-btn:hover {
            background-color: #da36ff;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Popcorn_time_logo.png/120px-Popcorn_time_logo.png" alt="Cine Logo">
        </div>
        <nav>
            <a href="{{ url('/app') }}">Inicio</a>
            <a href="{{ url('/cartelera') }}">Cartelera</a>
            <a href="#">Horarios</a>
        </nav>
        <div class="user-actions">
            <a href="{{ url('/login') }}"> Login</a>
            <a href="{{ url('/register') }}"> Registrarse</a>
        </div>
    </header>

    @yield('content')

    <footer>
        © {{ date('Y') }} Desinlab Cine. Todos los derechos reservados.
    </footer>
</body>
</html>
