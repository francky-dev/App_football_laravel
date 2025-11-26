@extends('layout.base')

@section('content')
<style>
.form-container {
    max-width: 700px;
    margin: 50px auto;
    background: #f1f5f9;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.form-group {
    margin-bottom: 15px;
}
label {
    font-weight: bold;
}
input {
    width: 100%;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
button {
    background-color: #1d4ed8;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    display: block;
    margin: 0 auto;
}
</style>

<div class="form-container">
    <h2>Modifier le Match</h2>
    <form action="{{ route('matches.update', $match->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="home_team">Équipe A</label>
            <input type="text" name="home_team" value="{{ old('home_team', $match->home_team) }}" required>
        </div>

        <div class="form-group">
            <label for="away_team">Équipe B</label>
            <input type="text" name="away_team" value="{{ old('away_team', $match->away_team) }}" required>
        </div>

        <div class="form-group">
            <label for="match_date">Date du Match</label>
            <input type="date" name="match_date" value="{{ old('match_date', \Carbon\Carbon::parse($match->match_date)->format('Y-m-d')) }}" required>
        </div>

        <div class="form-group">
            <label for="location">Lieu</label>
            <input type="text" name="location" value="{{ old('location', $match->location) }}" required>
        </div>

        <button type="submit">Mettre à jour</button>
    </form>
</div>
@endsection
