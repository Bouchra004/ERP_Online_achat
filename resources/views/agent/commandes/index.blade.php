<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes</title>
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

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-[28px] font-bold text-gray-900">Commandes</h1>
            <a href="{{ route('agent.commandes.create') }}" class="px-4 py-2 bg-red-700 text-white text-[14px] rounded-sm hover:bg-red-600">
                Nouvelle commande
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-sm mb-6 text-[16px]">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-900 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left text-[14px]">Numero</th>
                        <th class="px-4 py-3 text-left text-[14px]">Client</th>
                        <th class="px-4 py-3 text-left text-[14px]">Montant</th>
                        <th class="px-4 py-3 text-left text-[14px]">Paiement</th>
                        <th class="px-4 py-3 text-left text-[14px]">Statut</th>
                        <th class="px-4 py-3 text-left text-[14px]">Date</th>
                        <th class="px-4 py-3 text-left text-[14px]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($commandes as $commande)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-[14px] font-medium text-gray-900">{{ $commande->numero }}</td>
                        <td class="px-4 py-3 text-[14px] text-gray-600">{{ $commande->client->nom }}</td>
                        <td class="px-4 py-3 text-[14px] text-gray-600">{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</td>
                        <td class="px-4 py-3 text-[14px] text-gray-600">{{ $commande->mode_paiement === 'immediat' ? 'Deja paye' : 'A la reception' }}</td>
                        <td class="px-4 py-3 text-[14px]">
                            <span class="px-2 py-1 rounded-sm text-xs font-semibold bg-gray-900 text-white">
                                {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-[14px] text-gray-500">{{ $commande->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-[14px]">
                            <a href="{{ route('agent.commandes.show', $commande) }}" class="px-3 py-1 bg-gray-900 text-white text-[14px] rounded-sm hover:bg-gray-700">
                                Voir
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-400 text-[14px]">
                            Aucune commande enregistree.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $commandes->links() }}
        </div>

    </div>

</body>
</html>