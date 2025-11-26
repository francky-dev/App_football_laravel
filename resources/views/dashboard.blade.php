@extends('layout.base')

@section('content')
<style>
    body {
        background-color: #f8fafc;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .dashboard-container {
        max-width: 700px;
        margin: 60px auto;
        padding: 30px;
        background: #f0f4f8;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        text-align: center;
        color: #333;
    }

    .dashboard-container h1 {
        margin-bottom: 20px;
        font-weight: 700;
    }

    .dashboard-container p {
        font-size: 18px;
        margin-bottom: 30px;
    }

    .dashboard-links {
        margin-top: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }

    .btn-home,
    .logout-button {
        display: inline-block;
        padding: 12px 25px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 16px;
        text-decoration: none;
        transition: background-color 0.3s ease;
        width: 80%;
        max-width: 300px;
    }

    .btn-home {
        background-color: #1d4ed8;
        color: white;
    }

    .btn-home:hover {
        background-color: #2563eb;
    }

    .logout-button {
        background-color: #e74c3c;
        color: white;
        cursor: pointer;
    }

    .logout-button:hover {
        background-color: #c0392b;
    }

    .logout-form {
        margin-top: 30px;
        display: flex;
        justify-content: center;
    }

</style>

<div class="dashboard-container">
    <h1>Bienvenue sur le tableau de bord</h1>
    <p>Gérez vos équipes, joueurs, et plus encore depuis cette interface.</p>

    <div class="dashboard-links">
        <a href="{{ route('teams.index') }}" class="btn-home">Gérer les équipes</a>
        <a href="{{ route('players.index') }}" class="btn-home">Gérer les joueurs</a>
        <a href="{{ route('home') }}" class="btn-home">Retour à l'accueil</a>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit" class="logout-button">Se déconnecter</button>
    </form>
</div>
@endsection
