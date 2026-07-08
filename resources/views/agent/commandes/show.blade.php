<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande {{ $commande->numero }}</title>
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
            <a href="{{ route('agent.conversations.index') }}" class="hover:underline">Conversations</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Deconnexion</button>
            </form>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto px-4 py-10">

        <h1 class="text-[28px] font-bold text-gray-900 mb-2">Commande {{ $commande->numero }}</h1>
        <p class="text-[16px] text-gray-500 mb-6">
            Client :
            <a href="{{ route('agent.clients.show', $commande->client) }}" class="text-red-700 hover:underline">
                {{ $commande->client->nom }}
            </a>
        </p>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-sm mb-6 text-[16px]">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded border border-gray-200 p-6 mb-6">
            <h2 class="text-red-700 font-semibold text-[20px] border-b border-gray-200 pb-3 mb-4">
                Details de la commande
            </h2>

            <div class="divide-y divide-gray-100">
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Numero</span>
                    <span class="text-[16px] text-gray-900">{{ $commande->numero }}</span>
                </div>
                @if($commande->numero_pdf)
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Numero PDF</span>
                    <span class="text-[16px] text-gray-900">{{ $commande->numero_pdf }}</span>
                </div>
                @endif
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Description</span>
                    <span class="text-[16px] text-gray-900">{{ $commande->description }}</span>
                </div>
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Montant total</span>
                    <span class="text-[16px] text-gray-900">{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Mode de paiement</span>
                    <span class="text-[16px] text-gray-900">
                        {{ $commande->mode_paiement === 'immediat' ? 'Immediat' : 'A la reception' }}
                    </span>
                </div>
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Mode d'expedition</span>
                    <span class="text-[16px] text-gray-900">
                        {{ $commande->mode_expedition ? ucfirst($commande->mode_expedition) : '-' }}
                    </span>
                </div>
                @if($commande->date_livraison_estimee)
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Livraison estimee</span>
                    <span class="text-[16px] text-gray-900">
                        {{ $commande->date_livraison_estimee->format('d/m/Y') }}
                    </span>
                </div>
                @endif
                <div class="flex py-3 items-center">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Statut</span>
                    @php
                        $couleurs = [
                            'en_attente'     => 'bg-gray-100 text-gray-700',
                            'confirmee'      => 'bg-blue-100 text-blue-800',
                            'en_traitement'  => 'bg-orange-100 text-orange-800',
                            'expediee'       => 'bg-purple-100 text-purple-800',
                            'livree'         => 'bg-green-100 text-green-800',
                            'annulee'        => 'bg-red-100 text-red-800',
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-sm text-xs font-semibold {{ $couleurs[$commande->statut] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
                    </span>
                </div>
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Enregistree par</span>
                    <span class="text-[16px] text-gray-900">{{ $commande->agent->name ?? '-' }}</span>
                </div>
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Creee le</span>
                    <span class="text-[16px] text-gray-900">{{ $commande->created_at->format('d/m/Y a H:i') }}</span>
                </div>
                @if($commande->document_pdf)
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Document PDF</span>
                    <a href="{{ asset('storage/' . $commande->document_pdf) }}" target="_blank" class="text-[16px] text-red-700 hover:underline">
                        Voir le document
                    </a>
                </div>
                @endif
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('agent.commandes.edit', $commande) }}"
               class="px-4 py-2 bg-red-700 text-white text-[14px] rounded-sm hover:bg-red-600">
                Modifier
            </a>
            <a href="{{ route('agent.clients.show', $commande->client) }}"
               class="px-4 py-2 bg-gray-900 text-white text-[14px] rounded-sm hover:bg-gray-700">
                Retour au client
            </a>
        </div>

    </div>

</body>
</html>