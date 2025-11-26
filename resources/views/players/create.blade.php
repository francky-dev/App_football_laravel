@extends('layout.base')

@section('content')
<div class="create-player-container">
    <h1>Ajouter un joueur</h1>

    @if ($errors->any())
        <div class="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('players.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="team_id">Équipe</label>
        <select name="team_id" id="team_id" required>
            <option value="">-- Choisir une équipe --</option>
            @foreach ($teams as $team)
                <option value="{{ $team->id }}">{{ $team->name }}</option>
            @endforeach
        </select>

        <label for="name">Nom du joueur</label>
        <input type="text" id="name" name="name" required>

        <label for="position">Poste</label>
        <input type="text" id="position" name="position" placeholder="Ex: Attaquant, Gardien…">

        <label for="photo">Photo</label>
        <input type="file" id="photo" name="photo" accept="image/*">

        <button type="submit">Ajouter</button>
    </form>
</div>

<style>
.create-player-container {
    max-width: 500px;
    margin: 40px auto;
    padding: 30px;
    background: #f9f9f9;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.create-player-container label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
}

.create-player-container input[type="text"],
.create-player-container input[type="file"],
.create-player-container select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
    box-sizing: border-box;
}

.create-player-container button {
    margin-top: 20px;
    width: 100%;
    padding: 12px;
    background-color: #28a745;
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.create-player-container button:hover {
    background-color: #218838;
}

.alert {
    background-color: #ffd4d4;
    padding: 10px;
    border: 1px solid red;
    margin-bottom: 20px;
    border-radius: 5px;
}

.alert ul {
    margin: 0;
    padding-left: 20px;
}
</style>
@endsection
