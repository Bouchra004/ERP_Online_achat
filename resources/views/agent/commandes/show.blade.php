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
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Deconnexion</button>
            </form>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-4 py-10">

        <h1 class="text-[28px] font-bold text-gray-900 mb-6">Commande {{ $commande->numero }}</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-sm mb-6 text-[16px]">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded border border-gray-200 p-6 mb-6">
            <h2 class="text-red-700 font-semibold text-[20px] border-b border-gray-200 pb-3 mb-4">
                Details
            </h2>

            <div class="divide-y divide-gray-100">
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Client</span>
                    <span class="text-[16px] text-gray-900">{{ $commande->client->nom }}</span>
                </div>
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
                    <span class="text-[16px] text-gray-900">{{ $commande->mode_paiement === 'immediat' ? 'Immediat' : 'A la reception' }}</span>
                </div>
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Mode d'expedition</span>
                    <span class="text-[16px] text-gray-900">{{ $commande->mode_expedition ? ucfirst($commande->mode_expedition) : '-' }}</span>
                </div>
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Agent</span>
                    <span class="text-[16px] text-gray-900">{{ $commande->agent->name }}</span>
                </div>
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Date</span>
                    <span class="text-[16px] text-gray-900">{{ $commande->created_at->format('d/m/Y a H:i') }}</span>
                </div>
                @if($commande->document_pdf)
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Document</span>
                    <a href="{{ Storage::url($commande->document_pdf) }}" target="_blank" class="text-[16px] text-red-700 hover:underline">
                        Voir le PDF
                    </a>
                </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded border border-gray-200 p-6 mb-6">
            <h2 class="text-red-700 font-semibold text-[20px] border-b border-gray-200 pb-3 mb-4">
                Suivi de la commande
            </h2>

            @php
                $etapes = [
                    'en_attente' => 'En attente',
                    'confirmee' => 'Confirmee',
                    'en_traitement' => 'En traitement',
                    'expediee' => 'Expediee',
                    'livree' => 'Livree',
                ];
                $ordre = array_keys($etapes);
                $positionActuelle = array_search($commande->statut, $ordre);
            @endphp

            @if($commande->statut === 'annulee')
                <div class="bg-red-50 border border-red-300 rounded-sm p-3 mb-4">
                    <span class="text-[14px] font-semibold text-red-700">Commande annulee</span>
                </div>
            @endif

            <div class="space-y-2 mb-6">
                @foreach($etapes as $valeur => $label)
                    @php
                        $position = array_search($valeur, $ordre);
                        $estCochee = $positionActuelle !== false && $position <= $positionActuelle;
                    @endphp
                    <form method="POST" action="{{ route('agent.commandes.update', $commande) }}" class="flex items-center gap-3">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="mode_expedition" value="{{ $commande->mode_expedition }}">
                        <input type="hidden" name="statut" value="{{ $valeur }}">
                        <button type="submit" class="w-5 h-5 border border-gray-400 rounded-sm flex items-center justify-center text-xs {{ $estCochee ? 'bg-gray-900 text-white' : 'bg-white text-transparent' }}">
                            x
                        </button>
                        <span class="text-[14px] {{ $estCochee ? 'text-gray-900 font-medium' : 'text-gray-400' }}">
                            {{ $label }}
                        </span>
                    </form>
                @endforeach
            </div>

            <form method="POST" action="{{ route('agent.commandes.update', $commande) }}" class="border-t border-gray-200 pt-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="statut" value="annulee">
                <input type="hidden" name="mode_expedition" value="{{ $commande->mode_expedition }}">
                <button type="submit" class="text-[14px] text-red-700 hover:underline">
                    Annuler cette commande
                </button>
            </form>

            <div class="border-t border-gray-200 pt-4 mt-4">
                <form method="POST" action="{{ route('agent.commandes.update', $commande) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="statut" value="{{ $commande->statut }}">

                    <div class="mb-4">
                        <label for="mode_expedition" class="text-[14px] font-medium text-gray-700">Mode d'expedition</label>
                        <select name="mode_expedition" id="mode_expedition" class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]">
                            <option value="">-- A definir --</option>
                            <option value="aerien" {{ $commande->mode_expedition === 'aerien' ? 'selected' : '' }}>Aerien</option>
                            <option value="maritime" {{ $commande->mode_expedition === 'maritime' ? 'selected' : '' }}>Maritime</option>
                        </select>
                    </div>

                    <button type="submit" class="px-4 py-2 bg-red-700 text-white text-[14px] rounded-sm hover:bg-red-600">
                        Mettre a jour expedition
                    </button>
                </form>
            </div>
        </div>

        <a href="{{ route('agent.clients.show', $commande->client) }}" class="px-4 py-2 bg-gray-900 text-white text-[14px] rounded-sm hover:bg-gray-700">
            Retour a la fiche client
        </a>

    </div>

</body>
</html>