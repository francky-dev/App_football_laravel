@extends('layout.base')

@section('content')
<style>
    .team-detail-container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 30px;
        background: #f9f9f9;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .team-info {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
    }

    .team-logo {
        width: 120px;
        height: auto;
        border-radius: 10px;
    }

    .team-description {
        margin-top: 10px;
        font-size: 16px;
        color: #555;
    }

    .players-section {
        margin-top: 40px;
    }

    .players-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .player-card {
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 15px;
        text-align: center;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .player-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 10px;
    }

    .player-actions {
        margin-top: 10px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .player-actions a,
    .player-actions form button {
        font-size: 14px;
        padding: 6px 10px;
        border: none;
        text-decoration: none;
        border-radius: 5px;
        color: white;
        background-color: #28a745;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .player-actions a:hover {
        background-color: #218838;
    }

    .player-actions form button {
        background-color: #dc3545;
    }

    .player-actions form button:hover {
        background-color: #c82333;
    }

    .team-btn {
        display: inline-block;
        margin-top: 30px;
        padding: 10px 20px;
        background-color: #007BFF;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }

    .team-btn:hover {
        background-color: #0056b3;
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

<div class="team-detail-container">
    <div class="team-info">
        <img src="{{ asset('img/' . $team->logo) }}" alt="Logo de {{ $team->name }}" class="team-logo">
        <div>
            <h1>{{ $team->name }}</h1>
            <p class="team-description">{{ $team->description }}</p>
        </div>
    </div>

    <div class="players-section">
        <h2>Joueurs de l’équipe</h2>

        @if ($team->players->isEmpty())
            <p>Aucun joueur enregistré pour cette équipe.</p>
        @else
            <div class="players-grid">
                @foreach ($team->players as $player)
                    <div class="player-card">
                        <img src="{{ asset('img/players/' . ($player->photo ?? 'default.png')) }}" alt="{{ $player->name }}" class="player-photo">
                        <h4>{{ $player->name }}</h4>
                        <p>{{ $player->position }}</p>

                        <div class="player-actions">
                            <a href="{{ route('players.edit', $player->id) }}">✏️ Modifier</a>
                            <form action="{{ route('players.destroy', $player->id) }}" method="POST" onsubmit="return confirm('Supprimer ce joueur ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">🗑️ Supprimer</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    
    <a href="{{ route('home') }}" class="back-link">← Retour aux équipes</a>
</div>
@endsection
