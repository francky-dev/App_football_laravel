@extends('layout.base')

@section('content')
<style>
    .edit-player-container {
        max-width: 600px;
        margin: 40px auto;
        padding: 30px;
        background: #f9f9f9;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .edit-player-container h1 {
        text-align: center;
        margin-bottom: 25px;
    }

    .edit-player-container label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
    }

    .edit-player-container input[type="text"],
    .edit-player-container input[type="file"] {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    .edit-player-container button {
        margin-top: 20px;
        width: 100%;
        padding: 12px;
        background-color: #007BFF;
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .edit-player-container button:hover {
        background-color: #0056b3;
    }

    .current-photo {
        margin-top: 15px;
        text-align: center;
    }

    .current-photo img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #ccc;
    }

    .back-link {
        display: block;
        margin-top: 20px;
        text-align: center;
        color: #555;
        text-decoration: none;
    }

    .back-link:hover {
        text-decoration: underline;
    }
</style>

<div class="edit-player-container">
    <h1>Modifier le joueur</h1>

    @if ($errors->any())
        <div class="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('players.update', $player->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="name">Nom du joueur</label>
        <input type="text" id="name" name="name" value="{{ old('name', $player->name) }}" required>

        <label for="position">Poste</label>
        <input type="text" id="position" name="position" value="{{ old('position', $player->position) }}" required>

        <label for="photo">Photo</label>
        <input type="file" id="photo" name="photo" accept="image/*">

        @if ($player->photo)
            <div class="current-photo">
                <p>Photo actuelle :</p>
                <img src="{{ asset('img/players/' . $player->photo) }}" alt="Photo de {{ $player->name }}">
            </div>
        @endif

        <button type="submit">Enregistrer les modifications</button>
    </form>

    <a href="{{ route('teams.show', $player->team_id) }}" class="back-link">← Retour à l’équipe</a>
</div>
@endsection
