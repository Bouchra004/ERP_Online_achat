<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nouvelle Commande</title>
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

        <h1 class="text-[28px] font-bold text-gray-900 mb-2">Nouvelle commande</h1>
        <p class="text-[16px] text-gray-500 mb-6">Importez le PDF pour creer ou identifier le client automatiquement.</p>

        @if($errors->any())
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded-sm mb-6 text-[14px]">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="alerte_doublon" class="bg-red-50 border border-red-300 rounded-sm p-4 mb-6" style="display:none;">
            <p id="alerte_doublon_texte" class="text-[14px] font-semibold text-red-700"></p>
        </div>

        <div class="bg-white rounded border border-gray-200 p-6 mb-6">
            <h2 class="text-[20px] font-semibold text-gray-800 mb-3">Importer le PDF de commande</h2>
            <p class="text-[14px] text-gray-500 mb-4">Selectionnez le PDF pour pre-remplir automatiquement le formulaire.</p>

            <input type="file" id="pdf_upload" accept="application/pdf"
                class="w-full border border-gray-300 rounded-sm px-3 py-2 text-[14px]">

            <p id="extraction_status" class="text-[14px] text-gray-500 mt-2"></p>
        </div>

        <div class="bg-white rounded border border-gray-200 p-6">

            <form method="POST" action="{{ route('agent.commandes.storeGeneral') }}" enctype="multipart/form-data" id="commande_form">
                @csrf
                <input type="hidden" name="numero_pdf" id="numero_pdf">

                <div class="mb-4">
                    <label for="client_nom" class="text-[14px] font-medium text-gray-700">Nom du client</label>
                    <input type="text" name="client_nom" id="client_nom" required
                        value="{{ old('client_nom') }}"
                        class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]">
                </div>

                <div class="mb-4">
                    <label for="telephone" class="text-[14px] font-medium text-gray-700">Telephone du client</label>
                    <input type="text" name="telephone" id="telephone" required
                        value="{{ old('telephone') }}"
                        class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]">
                </div>

                <div class="mb-4">
                    <label for="description" class="text-[14px] font-medium text-gray-700">Description de la commande</label>
                    <textarea name="description" id="description" rows="4" required
                        class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]"
                        placeholder="Articles commandes, quantites, details...">{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="montant_total" class="text-[14px] font-medium text-gray-700">Montant total (FCFA)</label>
                    <input type="number" name="montant_total" id="montant_total" step="0.01" required
                        value="{{ old('montant_total') }}"
                        class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]">
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="mode_paiement" class="text-[14px] font-medium text-gray-700">Mode de paiement</label>
                        <select name="mode_paiement" id="mode_paiement" required
                            class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]">
                            <option value="">-- Choisir --</option>
                            <option value="immediat">Deja paye</option>
                            <option value="reception">A payer a la reception</option>
                        </select>
                    </div>

                    <div>
                        <label for="mode_expedition" class="text-[14px] font-medium text-gray-700">Mode d'expedition</label>
                        <select name="mode_expedition" id="mode_expedition"
                            class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]">
                            <option value="">-- A definir --</option>
                            <option value="aerien">Aerien</option>
                            <option value="maritime">Maritime</option>
                        </select>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="document_pdf_hidden" class="text-[14px] font-medium text-gray-700">Document PDF (sera joint a la commande)</label>
                    <input type="file" name="document_pdf" id="document_pdf_hidden" accept="application/pdf"
                        class="w-full mt-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px]">
                </div>

                <div class="flex gap-3">
                    <button type="submit" id="submit_btn" class="px-4 py-2 bg-red-700 text-white text-[14px] rounded-sm hover:bg-red-600">
                        Enregistrer la commande
                    </button>
                    <a href="{{ route('agent.commandes.index') }}" class="px-4 py-2 bg-gray-900 text-white text-[14px] rounded-sm hover:bg-gray-700">
                        Annuler
                    </a>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.getElementById('pdf_upload').addEventListener('change', async function(e) {
            const file = e.target.files[0];
            if (!file) return;

            const status = document.getElementById('extraction_status');
            const alerte = document.getElementById('alerte_doublon');
            const alerteTexte = document.getElementById('alerte_doublon_texte');
            const submitBtn = document.getElementById('submit_btn');

            alerte.style.display = 'none';
            submitBtn.disabled = false;
            status.textContent = 'Extraction en cours...';

            const formData = new FormData();
            formData.append('document_pdf', file);

            try {
                const response = await fetch('{{ route('agent.pdf.extract') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const data = await response.json();

                if (data.erreur) {
                    alerteTexte.textContent = data.message;
                    alerte.style.display = 'block';
                    submitBtn.disabled = true;
                    status.textContent = '';
                    return;
                }

                if (data.numero_commande) document.getElementById('numero_pdf').value = data.numero_commande;
                if (data.client_nom) document.getElementById('client_nom').value = data.client_nom;
                if (data.telephone) document.getElementById('telephone').value = data.telephone;
                if (data.description) document.getElementById('description').value = data.description;
                if (data.montant_total) document.getElementById('montant_total').value = data.montant_total;
                if (data.mode_paiement) document.getElementById('mode_paiement').value = data.mode_paiement;
                if (data.mode_expedition) document.getElementById('mode_expedition').value = data.mode_expedition;

                status.textContent = 'Donnees extraites avec succes. Verifiez avant de valider.';
                status.classList.add('text-green-700');

                const dt = new DataTransfer();
                dt.items.add(file);
                document.getElementById('document_pdf_hidden').files = dt.files;

            } catch (error) {
                status.textContent = 'Erreur lors de l extraction. Remplissez manuellement.';
                status.classList.add('text-red-700');
            }
        });
    </script>

</body>
</html>