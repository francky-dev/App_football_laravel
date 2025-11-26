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
    .form-container h2 {
        text-align: center;
        margin-bottom: 20px;
    }
    .form-group {
        margin-bottom: 15px;
    }
    label {
        font-weight: bold;
    }
    input, select {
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
    <h2>Ajouter un Match</h2>
    <form action="{{ route('matches.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="team_a">Équipe A</label>
            <input type="text" name="team_a" required>
        </div>
        <div class="form-group">
            <label for="team_b">Équipe B</label>
            <input type="text" name="team_b" required>
        </div>
        <div class="form-group">
            <label for="match_date">Date du Match</label>
            <input type="date" name="match_date" required>
        </div>
        <div class="form-group">
            <label for="location">Lieu</label>
            <input type="text" name="location" required>
        </div>
        <button type="submit">Enregistrer</button>
    </form>
</div>
@endsection
