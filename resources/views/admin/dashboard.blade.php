<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin — ERP Online Achat</title>
</head>
<body>
    <h1>👑 Dashboard Administrateur</h1>
    <p>Bienvenue, {{ auth()->user()->name }} !</p>
    <p>Rôle : <strong>{{ auth()->user()->role }}</strong></p>
    <a href="/logout">Se déconnecter</a>
</body>
</html>