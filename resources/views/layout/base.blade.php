<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon App Foot</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon-football.png') }}">
</head>
<body>

    <nav class="navbar">
        <div class="navbar-logo">
            <a href="{{ route('home') }}">
                <img src="{{ asset('img/logofoot.png') }}" alt="Logo" class="logo">
            </a>
        </div>
        <div class="navbar-links">
            <ul>
                <li><a href="{{ route('matches.index') }}">Liste des matchs</a></li>
                <li><a href="{{ route('login') }}"><button class="btn">Se connecter</button></a></li>
                @guest
            @else
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn">Se déconnecter</button>
                    </form>
                </li>
            @endguest
            </ul>
        </div>
    </nav>
    

    @yield('content')

</body>
</html>
