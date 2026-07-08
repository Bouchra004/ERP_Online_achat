<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau Client</title>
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

        <h1 class="text-[28px] font-bold text-gray-900 mb-6">Nouveau client</h1>

        @if($errors->any())
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded-sm mb-6 text-[14px]">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded border border-gray-200 p-6">

            <form method="POST" action="{{ route('agent.clients.storeNew') }}">
                @csrf

                <div class="mb-4">
                    <label for="nom" class="text-[14px] font-medium text-gray-700">Nom complet</label>
                    <input type="text" id="nom" name="nom" required
                           value="{{ old('nom') }}"
                           class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]">
                </div>

                <div class="mb-4">
                    <label for="telephone" class="text-[14px] font-medium text-gray-700">Telephone</label>
                    <input type="text" id="telephone" name="telephone"
                           value="{{ old('telephone') }}"
                           placeholder="+226 XX XX XX XX"
                           class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]">
                </div>

                <div class="mb-4">
                    <label for="type" class="text-[14px] font-medium text-gray-700">Type</label>
                    <select id="type" name="type"
                            class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]">
                        <option value="particulier" {{ old('type') == 'particulier' ? 'selected' : '' }}>Particulier</option>
                        <option value="entreprise" {{ old('type') == 'entreprise' ? 'selected' : '' }}>Entreprise</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="categorie" class="text-[14px] font-medium text-gray-700">Categorie client</label>
                    <select id="categorie" name="categorie"
                            class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]">
                        <option value="standard" {{ old('categorie') == 'standard' ? 'selected' : '' }}>Standard</option>
                        <option value="vip" {{ old('categorie') == 'vip' ? 'selected' : '' }}>VIP</option>
                        <option value="prospect" {{ old('categorie') == 'prospect' ? 'selected' : '' }}>Prospect</option>
                        <option value="inactif" {{ old('categorie') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label for="source" class="text-[14px] font-medium text-gray-700">Source d'acquisition</label>
                    <input type="text" id="source" name="source"
                           value="{{ old('source') }}"
                           placeholder="Ex : reseaux sociaux, bouche a oreille..."
                           class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]">
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                            class="px-4 py-2 bg-red-700 text-white text-[14px] rounded-sm hover:bg-red-600">
                        Creer le client
                    </button>
                    <a href="{{ route('agent.clients.index') }}"
                       class="px-4 py-2 bg-gray-900 text-white text-[14px] rounded-sm hover:bg-gray-700">
                        Annuler
                    </a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>