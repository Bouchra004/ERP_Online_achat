<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Client — ERP Online Achat</title>
</head>
<body>
    <h1>Espace Client</h1>
    <p>Bienvenue, {{ auth()->user()->name }} !</p>
    <p>Role : <strong>{{ auth()->user()->role }}</strong></p>
    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button type="submit">Se deconnecter</button>
    </form>
</body>
</html>