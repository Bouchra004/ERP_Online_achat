<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Client;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::with('client', 'agent')->latest()->paginate(25);
        $commandesAujourdhui = Commande::with('client')
            ->whereDate('date_livraison_estimee', today())
            ->get();
        return view('agent.commandes.index', compact('commandes', 'commandesAujourdhui'));
    }

    public function create(Client $client)
    {
        return view('agent.commandes.create', compact('client'));
    }

    public function createGeneral()
    {
        return view('agent.commandes.create-general');
    }

    public function store(Request $request, Client $client)
    {
        $request->validate([
            'description'      => ['required', 'string'],
            'montant_total'    => ['required', 'numeric', 'min:0'],
            'mode_paiement'    => ['required', 'in:immediat,reception'],
            'mode_expedition'  => ['nullable', 'in:aerien,maritime'],
            'document_pdf'     => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'numero_pdf'       => ['nullable', 'string', 'unique:commandes,numero_pdf'],
        ]);

        $numero = 'CMD-' . date('Y') . '-' . str_pad(Commande::count() + 1, 6, '0', STR_PAD_LEFT);

        $cheminPdf = null;
        if ($request->hasFile('document_pdf')) {
            $cheminPdf = $request->file('document_pdf')->store('commandes', 'public');
        }

        $commande = Commande::create([
            'numero'           => $numero,
            'numero_pdf'       => $request->numero_pdf,
            'client_id'        => $client->id,
            'agent_id'         => auth()->id(),
            'description'      => $request->description,
            'montant_total'    => $request->montant_total,
            'mode_paiement'    => $request->mode_paiement,
            'mode_expedition'  => $request->mode_expedition,
            'document_pdf'     => $cheminPdf,
        ]);

        if ($commande->mode_expedition) {
            $commande->update(['date_livraison_estimee' => $commande->calculerDateLivraison()]);
        }

        return redirect()->route('agent.clients.show', $client)
                         ->with('success', 'Commande enregistree avec succes.');
    }

    public function storeGeneral(Request $request)
    {
        $request->validate([
            'client_nom'        => ['required', 'string', 'max:255'],
            'telephone'         => ['required', 'string', 'max:20'],
            'description'       => ['required', 'string'],
            'montant_total'     => ['required', 'numeric', 'min:0'],
            'mode_paiement'     => ['required', 'in:immediat,reception'],
            'mode_expedition'   => ['nullable', 'in:aerien,maritime'],
            'document_pdf'      => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'numero_pdf'        => ['nullable', 'string', 'unique:commandes,numero_pdf'],
        ]);

        $client = Client::where('telephone', $request->telephone)->first();

        if (!$client) {
            $client = Client::create([
                'nom'       => $request->client_nom,
                'telephone' => $request->telephone,
                'type'      => 'particulier',
                'categorie' => 'standard',
                'statut'    => 'actif',
            ]);
        }

        $numero = 'CMD-' . date('Y') . '-' . str_pad(Commande::count() + 1, 6, '0', STR_PAD_LEFT);

        $cheminPdf = null;
        if ($request->hasFile('document_pdf')) {
            $cheminPdf = $request->file('document_pdf')->store('commandes', 'public');
        }

        $commande = Commande::create([
            'numero'           => $numero,
            'numero_pdf'       => $request->numero_pdf,
            'client_id'        => $client->id,
            'agent_id'         => auth()->id(),
            'description'      => $request->description,
            'montant_total'    => $request->montant_total,
            'mode_paiement'    => $request->mode_paiement,
            'mode_expedition'  => $request->mode_expedition,
            'document_pdf'     => $cheminPdf,
        ]);

        if ($commande->mode_expedition) {
            $commande->update(['date_livraison_estimee' => $commande->calculerDateLivraison()]);
        }

        return redirect()->route('agent.commandes.show', $commande)
                         ->with('success', 'Commande enregistree. Client identifie ou cree automatiquement.');
    }

    public function show(Commande $commande)
    {
        $commande->load('client', 'agent');
        return view('agent.commandes.show', compact('commande'));
    }

    public function edit(Commande $commande)
    {
        return view('agent.commandes.edit', compact('commande'));
    }

    public function update(Request $request, Commande $commande)
    {
        $request->validate([
            'statut'           => ['required', 'in:en_attente,confirmee,en_traitement,expediee,livree,annulee'],
            'mode_expedition'  => ['nullable', 'in:aerien,maritime'],
        ]);

        $commande->update($request->only(['statut', 'mode_expedition']));

        if ($commande->mode_expedition) {
            $dateLivraison = $commande->calculerDateLivraison();
            $commande->update(['date_livraison_estimee' => $dateLivraison]);
        }

        return redirect()->route('agent.commandes.show', $commande)
                         ->with('success', 'Commande mise a jour.');
    }

    public function destroy(Commande $commande)
    {
        $commande->delete();
        return redirect()->route('agent.commandes.index')
                         ->with('success', 'Commande supprimee.');
    }
}