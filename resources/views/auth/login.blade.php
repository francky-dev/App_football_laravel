@extends('layout.base')

@section('content')
<style>
    body {
    font-family: Arial, sans-serif;
    background-color: #f9fafb;
    margin: 0;
    padding: 0;
}

/* Conteneur de la page */
.login-container {
    max-width: 400px;
    margin: 70px auto;
    background: #ffffff;
    padding: 30px 40px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.login-container h1 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 24px;
}

/* Formulaire */
.login-form {
    display: flex;
    flex-direction: column;
}

.login-form label {
    margin-bottom: 5px;
    font-weight: 600;
}

.login-form input {
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #d1d5db;
    border-radius: 5px;
    font-size: 14px;
}

/* Bouton */
.login-form button {
    padding: 12px;
    background-color: #1d4ed8;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s ease;
}

.login-form button:hover {
    background-color: #2563eb;
}

/* Pied de formulaire */
.form-footer {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 15px;
}

.form-footer a {
    font-size: 0.9em;
    color: #1d4ed8;
    text-decoration: none;
}

.form-footer a:hover {
    text-decoration: underline;
}

/* Erreurs */
.alert {
    background-color: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fca5a5;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 20px;
}

</style>
<div class="login-container">
    <h1>Connexion</h1>

    @if ($errors->any())
        <div class="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="login-form">
        @csrf

        <label for="email">Adresse e-mail</label>
        <input type="email" name="email" id="email" placeholder="exemple@mail.com" value="{{ old('email') }}" required>

        <label for="password">Mot de passe</label>
        <input type="password" name="password" id="password" placeholder="********" required>

        <div class="form-footer">
            <a href="#">Mot de passe oublié ?</a>
        </div>

        <button type="submit">Se connecter</button>
    </form>
</div>
@endsection
