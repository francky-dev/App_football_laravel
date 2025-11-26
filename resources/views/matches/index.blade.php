@extends('layout.base')

@section('content')
<style>
    .match-container {
        max-width: 900px;
        margin: 50px auto;
        background: #f7f9fc;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .match-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .match-header h1 {
        font-size: 24px;
    }
    .add-button {
        background-color: #16a34a;
        color: #fff;
        padding: 10px 15px;
        border-radius: 5px;
        text-decoration: none;
    }
    .match-table {
        width: 100%;
        border-collapse: collapse;
    }
    .match-table th, .match-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }
    .match-table th {
        background-color: #1d4ed8;
        color: #fff;
    }
    .btn {
        padding: 6px 12px;
        border: none;
        border-radius: 4px;
        color: #fff;
        text-decoration: none;
    }
    .btn-edit {
        background-color: #f59e0b;
    }
    .btn-delete {
        background-color: #dc2626;
    }
</style>

<div class="match-container">
    <div class="match-header">
        <h1>Liste des Matchs</h1>
        <a href="{{ route('matches.create') }}" class="add-button">Ajouter un Match</a>
    </div>

    <table class="match-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Équipe A</th>
                <th>Équipe B</th>
                <th>Date</th>
                <th>Lieu</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($matches as $match)
            <tr>
                <td>{{ $match->id }}</td>
                <td>{{ $match->home_team }}</td>
                <td>{{ $match->away_team }}</td>
                <td>{{ \Carbon\Carbon::parse($match->match_date)->format('d/m/Y H:i') }}</td>
                <td>{{ $match->location }}</td>
                <td>
                    <a href="{{ route('matches.edit', $match->id) }}" class="btn btn-edit">Modifier</a>
                    <form action="{{ route('matches.destroy', $match->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-delete" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
