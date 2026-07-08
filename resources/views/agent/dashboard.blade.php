<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-red-700 text-white px-8 py-4 flex items-center justify-between">
        <span class="font-bold text-[20px]">ERP Online Achat</span>
        <div class="flex items-center gap-6 text-sm">
            <a href="{{ route('agent.dashboard') }}" class="hover:underline">Dashboard</a>
            <a href="{{ route('agent.clients.index') }}" class="hover:underline">Clients</a>
            <a href="{{ route('agent.commandes.index') }}" class="hover:underline">Commandes</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Deconnexion</button>
            </form>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-10">

        <h1 class="text-[28px] font-bold text-gray-900 mb-2">Tableau de bord</h1>
        <p class="text-[16px] text-gray-500 mb-8">Bienvenue, {{ auth()->user()->name }}</p>

        @if($stats['colis_aujourdhui'] > 0)
            <div class="bg-white border border-gray-200 rounded-sm p-4 mb-6">
                <p class="text-[14px] font-semibold text-gray-900 mb-3">
                    {{ $stats['colis_aujourdhui'] }} colis arrivant aujourd'hui
                </p>
                <div class="space-y-2">
                    @foreach($colisAujourdhui as $commande)
                        <div class="flex items-center justify-between text-[14px] border-b border-gray-100 pb-2">
                            <span class="text-gray-900">{{ $commande->numero }} — {{ $commande->client->nom }}</span>
                            <a href="{{ route('agent.commandes.show', $commande) }}" class="text-red-700 hover:underline">
                                Voir
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

            <div class="bg-white rounded border border-gray-200 p-6">
                <p class="text-[14px] text-gray-500 mb-1">Total clients</p>
                <p class="text-[28px] font-bold text-gray-900">{{ $stats['total_clients'] }}</p>
            </div>

            <div class="bg-white rounded border border-gray-200 p-6">
                <p class="text-[14px] text-gray-500 mb-1">Total commandes</p>
                <p class="text-[28px] font-bold text-gray-900">{{ $stats['total_commandes'] }}</p>
            </div>

            <div class="bg-white rounded border border-gray-200 p-6">
                <p class="text-[14px] text-gray-500 mb-1">Montant total</p>
                <p class="text-[28px] font-bold text-gray-900">{{ number_format($stats['montant_total'], 0, ',', ' ') }} FCFA</p>
            </div>

            <div class="bg-white rounded border border-gray-200 p-6">
                <p class="text-[14px] text-gray-500 mb-1">Commandes en attente</p>
                <p class="text-[28px] font-bold text-red-700">{{ $stats['commandes_en_attente'] }}</p>
            </div>

            <div class="bg-white rounded border border-gray-200 p-6">
                <p class="text-[14px] text-gray-500 mb-1">Commandes livrees</p>
                <p class="text-[28px] font-bold text-green-700">{{ $stats['commandes_livrees'] }}</p>
            </div>

            <div class="bg-white rounded border border-gray-200 p-6">
                <p class="text-[14px] text-gray-500 mb-1">Colis arrivant aujourd'hui</p>
                <p class="text-[28px] font-bold text-gray-900">{{ $stats['colis_aujourdhui'] }}</p>
            </div>

        </div>

        <div class="flex gap-3">
            <a href="{{ route('agent.clients.index') }}" class="px-4 py-2 bg-red-700 text-white text-[14px] rounded-sm hover:bg-red-600">
                Voir les clients
            </a>
            <a href="{{ route('agent.commandes.index') }}" class="px-4 py-2 bg-gray-900 text-white text-[14px] rounded-sm hover:bg-gray-700">
                Voir les commandes
            </a>
        </div>

    </div>

</body>
</html>