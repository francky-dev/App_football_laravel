@extends('layout.base')

@section('content')


<h1>Parcourir toutes <br/> les équipes</h1>
<p style="text-align: center;">Parcourez la liste de toutes les équipes du championnat de Le nom d’un championnat fictif</p>

<div class="container">
    <h2>Les équipes</h2>

    <div class="team-grid">
        @foreach ($teams as $team)
            <div class="team-card">
                <img 
                    src="{{ asset('img/' . $team->logo) }}" 
                    alt="Logo de {{ $team->name }}" 
                    class="team-logo {{ $team->name === 'PSG' ? 'logo-psg' : '' }}">

                <h3>{{ $team->name }}</h3>

                <p>{{ Str::limit($team->description, 80) }}</p>

                <a href="{{ route('teams.show', $team->id) }}" class="team-btn">Détail d'équipe</a>
            </div>
        @endforeach
    </div>

    <!-- Lien pour ajouter une équipe -->
    
</div>
@endsection
