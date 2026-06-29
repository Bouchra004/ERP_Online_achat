<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Interaction;
use Illuminate\Http\Request;

class InteractionController extends Controller
{
    // Enregistrer une nouvelle interaction pour un client
    public function store(Request $request, Client $client)
    {
        $request->validate([
            'type'        => ['required', 'in:appel,email,reunion,whatsapp,note'],
            'contenu'     => ['required', 'string'],
            'resultat'    => ['nullable', 'in:positif,neutre,negatif,sans_reponse'],
            'date_rappel' => ['nullable', 'date'],
        ]);

        Interaction::create([
            'client_id'   => $client->id,
            'agent_id'    => auth()->id(),
            'type'        => $request->type,
            'contenu'     => $request->contenu,
            'resultat'    => $request->resultat,
            'date_rappel' => $request->date_rappel,
        ]);

        return redirect()->route('agent.clients.show', $client)
                         ->with('success', 'Interaction enregistrée avec succès.');
    }

    // Supprimer une interaction
    public function destroy(Interaction $interaction)
    {
        $client = $interaction->client;
        $interaction->delete();

        return redirect()->route('agent.clients.show', $client)
                         ->with('success', 'Interaction supprimée.');
    }
}

