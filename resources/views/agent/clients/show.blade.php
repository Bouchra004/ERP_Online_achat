<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche Client — {{ $client->nom }}</title>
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

    <div class="max-w-3xl mx-auto px-4 py-10">

        <h1 class="text-[28px] font-bold text-gray-900 mb-6">Fiche Client</h1>

        @php
            $rappelUrgent = $client->interactions->where('date_rappel', '<=', now())->whereNotNull('date_rappel')->first();
        @endphp

        @if($rappelUrgent)
            <div class="bg-red-50 border border-red-300 rounded-sm p-4 mb-6">
                <p class="text-[14px] font-semibold text-red-700">
                    Rappel prevu le {{ $rappelUrgent->date_rappel->format('d/m/Y') }}
                </p>
                <p class="text-[14px] text-gray-700 mt-1">{{ $rappelUrgent->contenu }}</p>
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-sm mb-6 text-[16px]">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded border border-gray-200 p-6 mb-6">
            <h2 class="text-red-700 font-semibold text-[20px] border-b border-gray-200 pb-3 mb-4">
                Informations personnelles
            </h2>

            <div class="divide-y divide-gray-100">
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Nom complet</span>
                    <span class="text-[16px] text-gray-900">{{ $client->nom }}</span>
                </div>
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Telephone</span>
                    <span class="text-[16px] text-gray-900">{{ $client->telephone ?? '-' }}</span>
                </div>
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Type</span>
                    <span class="text-[16px] text-gray-900">{{ ucfirst($client->type) }}</span>
                </div>
                <div class="flex py-3 items-center">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Categorie client</span>
                    @if($client->categorie === 'vip')
                        <span class="px-3 py-1 rounded-sm text-xs font-semibold bg-yellow-100 text-yellow-800">VIP</span>
                    @elseif($client->categorie === 'prospect')
                        <span class="px-3 py-1 rounded-sm text-xs font-semibold bg-orange-100 text-orange-800">Prospect</span>
                    @elseif($client->categorie === 'inactif')
                        <span class="px-3 py-1 rounded-sm text-xs font-semibold bg-gray-100 text-gray-600">Inactif</span>
                    @else
                        <span class="px-3 py-1 rounded-sm text-xs font-semibold bg-red-100 text-red-800">Standard</span>
                    @endif
                </div>
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Source d'acquisition</span>
                    <span class="text-[16px] text-gray-900">{{ $client->source ?? '-' }}</span>
                </div>
                <div class="flex py-3 items-center">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Statut</span>
                    @if($client->statut === 'actif')
                        <span class="px-3 py-1 rounded-sm text-xs font-semibold bg-green-100 text-green-800">Actif</span>
                    @else
                        <span class="px-3 py-1 rounded-sm text-xs font-semibold bg-red-100 text-red-800">Suspendu</span>
                    @endif
                </div>
                <div class="flex py-3">
                    <span class="w-52 text-[14px] font-medium text-gray-500">Inscrit le</span>
                    <span class="text-[16px] text-gray-900">{{ $client->created_at->format('d/m/Y a H:i') }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded border border-gray-200 p-6 mb-6">
            <h2 class="text-red-700 font-semibold text-[20px] border-b border-gray-200 pb-3 mb-4">
                Etiquettes
            </h2>

            <div class="flex flex-wrap gap-2 mb-4">
                @forelse($client->tags as $tag)
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-sm text-xs font-semibold bg-{{ $tag->couleur }}-100 text-{{ $tag->couleur }}-800">
                        {{ $tag->nom }}
                        <form method="POST" action="{{ route('agent.clients.tags.destroy', [$client, $tag]) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">x</button>
                        </form>
                    </span>
                @empty
                    <span class="text-gray-400 text-[14px]">Aucune etiquette pour ce client.</span>
                @endforelse
            </div>

            <form method="POST" action="{{ route('agent.clients.tags.store', $client) }}" class="flex gap-2">
                @csrf
                <select name="tag_id" class="border border-gray-300 rounded-sm px-3 py-2 text-[14px] flex-1">
                    <option value="">-- Choisir une etiquette --</option>
                    @foreach($allTags as $tag)
                        <option value="{{ $tag->id }}">{{ $tag->nom }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-[14px] rounded-sm hover:bg-gray-700">
                    Ajouter
                </button>
            </form>
        </div>

        <div class="bg-white rounded border border-gray-200 p-6 mb-6">
            <div class="flex items-center justify-between border-b border-gray-200 pb-3 mb-4">
                <h2 class="text-red-700 font-semibold text-[20px]">
                    Commandes
                </h2>
                <a href="{{ route('agent.clients.commandes.create', $client) }}" class="px-3 py-1 bg-red-700 text-white text-[14px] rounded-sm hover:bg-red-600">
                    Nouvelle commande
                </a>
            </div>

            <div class="space-y-3">
                @forelse($client->commandes as $commande)
                    <div class="border border-gray-200 rounded-sm p-4 flex items-center justify-between">
                        <div>
                            <span class="text-[14px] font-medium text-gray-900">{{ $commande->numero }}</span>
                            <span class="text-[14px] text-gray-500 ml-3">{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</span>
                            <span class="text-xs text-gray-400 ml-3">{{ $commande->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-1 rounded-sm text-xs font-semibold bg-gray-900 text-white">
                                {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
                            </span>
                            <a href="{{ route('agent.commandes.show', $commande) }}" class="text-[14px] text-red-700 hover:underline">
                                Voir
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400 text-[14px] text-center py-4">Aucune commande pour ce client.</p>
                @endforelse
            </div>
        </div>

        <div class="flex gap-3 mb-6">
            <a href="{{ route('agent.clients.edit', $client) }}"
               class="px-4 py-2 bg-red-700 text-white text-[14px] rounded-sm hover:bg-red-600">
                Modifier
            </a>
            <a href="{{ route('agent.clients.index') }}"
               class="px-4 py-2 bg-gray-900 text-white text-[14px] rounded-sm hover:bg-gray-700">
                Retour a la liste
            </a>
        </div>

        @php
            $types = [
                'appel' => 'Appel',
                'email' => 'Email',
                'whatsapp' => 'WhatsApp',
                'reunion' => 'Reunion',
                'note' => 'Note interne'
            ];

            $resultats = [
                'positif' => 'Positif',
                'neutre' => 'Neutre',
                'negatif' => 'Negatif',
                'sans_reponse' => 'Sans reponse'
            ];

            $inputClass = "w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px] focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none";
        @endphp

        <form method="POST" action="{{ route('agent.clients.interactions.store', $client) }}" class="bg-white p-6 rounded border border-gray-200 mb-6">
            @csrf

            <div class="border-b border-gray-200 pb-4 mb-6">
                <h2 class="text-[20px] font-semibold text-gray-800">Nouvelle interaction</h2>
                <p class="text-[14px] text-gray-500">Consignez le dernier echange avec le client.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="type" class="text-[14px] font-medium text-gray-700">Type de contact</label>
                    <select name="type" id="type" class="{{ $inputClass }}" required>
                        <option value="">-- Choisir un type --</option>
                        @foreach($types as $value => $label)
                            <option value="{{ $value }}" {{ old('type') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="resultat" class="text-[14px] font-medium text-gray-700">Issue de l'echange</label>
                    <select name="resultat" id="resultat" class="{{ $inputClass }}">
                        <option value="">-- Selectionner l'issue --</option>
                        @foreach($resultats as $value => $label)
                            <option value="{{ $value }}" {{ old('resultat') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label for="contenu" class="text-[14px] font-medium text-gray-700">Notes et details</label>
                <textarea
                    name="contenu"
                    id="contenu"
                    rows="4"
                    placeholder="Qu'est-ce qui s'est dit durant cet echange ?"
                    class="{{ $inputClass }}"
                    required
                >{{ old('contenu') }}</textarea>
            </div>

            <div class="mb-6 bg-gray-50 p-4 rounded-sm border border-gray-200">
                <label for="date_rappel" class="text-[14px] font-medium text-gray-700 block">Planifier un rappel</label>
                <input
                    type="date"
                    name="date_rappel"
                    id="date_rappel"
                    min="{{ date('Y-m-d') }}"
                    value="{{ old('date_rappel') }}"
                    class="max-w-xs {{ $inputClass }}"
                >
            </div>

            <div class="flex items-center justify-end gap-3">
                <button type="submit" class="bg-red-700 text-white px-5 py-2 text-[14px] font-medium rounded-sm hover:bg-red-800">
                    Enregistrer l'interaction
                </button>
            </div>
        </form>

        <div class="bg-white rounded border border-gray-200 p-6">
            <h2 class="text-red-700 font-semibold text-[20px] border-b border-gray-200 pb-3 mb-4">
                Historique des interactions
            </h2>

            <div class="space-y-3">
                @forelse($client->interactions as $interaction)
                    <div class="border border-gray-200 rounded-sm p-4">
                        <div class="flex justify-between items-start mb-2">
                            <span class="px-2 py-1 rounded-sm text-xs font-semibold bg-gray-900 text-white">
                                {{ ucfirst($interaction->type) }}
                            </span>
                            <span class="text-xs text-gray-400">
                                {{ $interaction->created_at->format('d/m/Y a H:i') }}
                                — par {{ $interaction->agent->name }}
                            </span>
                        </div>
                        <p class="text-gray-800 text-[14px] mb-2">{{ $interaction->contenu }}</p>
                        @if($interaction->resultat)
                            <span class="text-xs text-gray-500">Resultat :
                                <strong>{{ ucfirst(str_replace('_', ' ', $interaction->resultat)) }}</strong>
                            </span>
                        @endif
                        @if($interaction->date_rappel)
                            <p class="text-xs text-red-600 mt-1">
                                Rappel prevu le {{ $interaction->date_rappel->format('d/m/Y') }}
                            </p>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-400 text-[14px] text-center py-4">Aucune interaction enregistree pour ce client.</p>
                @endforelse
            </div>
        </div>

    </div>

</body>
</html>