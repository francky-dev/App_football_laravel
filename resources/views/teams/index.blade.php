@extends('layout.base')

@section('content')
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        h1, h2 {
            text-align: center;
            margin-top: 20px;
            color: #333;
        }

        .container {
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .team-card {
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            text-align: center;
        }

        .team-card:hover {
            transform: translateY(-5px);
        }

        .team-logo {
            width: 100px;
            height: auto;
            margin-bottom: 10px;
        }

        .team-btn, .edit-btn, .delete-btn {
            display: inline-block;
            margin: 5px 5px 0 5px;
            padding: 8px 15px;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .edit-btn {
            background-color: #ffc107;
            color: #000;
        }

        .delete-btn {
            background-color: #dc3545;
        }

        .team-btn:hover {
            background-color: #0056b3;
        }

        .edit-btn:hover {
            background-color: #e0a800;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        .add-btn {
            display: block;
            width: fit-content;
            margin: 30px auto;
            padding: 12px 25px;
            background-color: #28a745;
            color: white;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .add-btn:hover {
            background-color: #218838;
        }
    </style>

    <h1>Parcourir toutes les équipes</h1>
    <p style="text-align: center;">Parcourez la liste de toutes les équipes du championnat de votre ligue fictive</p>

    <div class="container">
        <a href="{{ route('teams.create') }}" class="add-btn">➕ Ajouter une équipe</a>

        <div class="team-grid">
            @foreach ($teams as $team)
                <div class="team-card">
                    @if ($team->logo)
                        <img src="{{ asset('img/' . $team->logo) }}" alt="Logo de {{ $team->name }}" class="team-logo">
                    @endif

                    <h3>{{ $team->name }}</h3>
                    <p>{{ Str::limit($team->description, 80) }}</p>

                    <a href="{{ route('teams.show', $team->id) }}" class="team-btn">👁️ Voir</a>
                    <a href="{{ route('teams.edit', $team->id) }}" class="edit-btn">✏️ Modifier</a>

                    <form action="{{ route('teams.destroy', $team->id) }}" method="POST" style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endsection
