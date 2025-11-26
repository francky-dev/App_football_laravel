@extends('layout.base')

@section('content')
    <div class="create-team-container">
        <h1>Ajouter une nouvelle équipe</h1>

        @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label for="name">Nom de l’équipe</label>
            <input type="text" id="name" name="name" placeholder="Nom de l'équipe" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" placeholder="Une courte description..."></textarea>

            <label for="logo">Logo (image)</label>
            <input type="file" id="logo" name="logo" accept="image/*">

            <button type="submit">Créer l’équipe</button>
        </form>
    </div>

    <style>
        .create-team-container {
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            background: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .create-team-container h1 {
            text-align: center;
            margin-bottom: 25px;
        }

        .create-team-container label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .create-team-container input[type="text"],
        .create-team-container textarea,
        .create-team-container input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .create-team-container button {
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

        .create-team-container button:hover {
            background-color: #0056b3;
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
