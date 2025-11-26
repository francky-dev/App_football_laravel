@extends('layout.base')

@section('content')
<style>
    /* Container global */
form {
  max-width: 500px;
  margin: 30px auto;
  padding: 25px;
  background-color: #f9f9f9;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgb(0 0 0 / 0.1);
  font-family: Arial, sans-serif;
}

/* Titres */
h1 {
  text-align: center;
  color: #222;
  margin-bottom: 20px;
}

/* Labels */
label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #555;
}

/* Champs texte et textarea */
input[type="text"],
textarea,
input[type="file"] {
  width: 100%;
  padding: 10px 12px;
  margin-bottom: 18px;
  border: 1.5px solid #ccc;
  border-radius: 5px;
  font-size: 16px;
  transition: border-color 0.3s ease;
  box-sizing: border-box;
}

/* Focus */
input[type="text"]:focus,
textarea:focus,
input[type="file"]:focus {
  border-color: #007bff;
  outline: none;
}

/* Textarea */
textarea {
  min-height: 120px;
  resize: vertical;
  font-family: Arial, sans-serif;
}

/* Image logo */
img {
  display: block;
  max-width: 120px;
  height: auto;
  margin-bottom: 15px;
  border-radius: 6px;
  box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
}

/* Bouton */
button {
  display: block;
  width: 100%;
  padding: 12px;
  background-color: #007bff;
  border: none;
  border-radius: 6px;
  color: white;
  font-size: 18px;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.25s ease;
  margin-top: 10px;
}

button:hover {
  background-color: #0056b3;
}

</style>
<h1>Modifier l'équipe : {{ $team->name }}</h1>

<form action="{{ route('teams.update', $team->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label for="name">Nom</label>
    <input type="text" name="name" id="name" value="{{ old('name', $team->name) }}" required>

    <label for="logo">Logo actuel</label><br>
    @if ($team->logo)
        <img src="{{ asset('img/' . $team->logo) }}" alt="Logo {{ $team->name }}" style="width: 120px; height: auto;">
    @else
        <p>Aucun logo</p>
    @endif

    <label for="logo">Changer le logo (optionnel)</label>
    <input type="file" name="logo" id="logo" accept="image/*">

    <label for="description">Description</label>
    <textarea name="description" id="description">{{ old('description', $team->description) }}</textarea>

    <button type="submit">Mettre à jour</button>
</form>
@endsection
