<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->paginate(25);
        return view('agent.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('agent.clients.create');
    }

    public function storeNew(Request $request)
    {
        $request->validate([
            'nom'       => ['required', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'type'      => ['required', 'in:particulier,entreprise'],
            'categorie' => ['required', 'in:standard,vip,prospect,inactif'],
            'source'    => ['nullable', 'string', 'max:100'],
        ]);

        $client = Client::create([
            'nom'       => $request->nom,
            'telephone' => $request->telephone,
            'type'      => $request->type,
            'categorie' => $request->categorie,
            'source'    => $request->source,
            'statut'    => 'actif',
        ]);

        return redirect()->route('agent.clients.show', $client)
                         ->with('success', 'Client cree avec succes.');
    }

    public function show(Client $client)
    {
        $client->load('interactions.agent', 'tags', 'commandes');
        $allTags = \App\Models\Tag::all();
        return view('agent.clients.show', compact('client', 'allTags'));
    }

    public function edit(Client $client)
    {
        return view('agent.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'nom'       => ['required', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'type'      => ['required', 'in:particulier,entreprise'],
            'categorie' => ['required', 'in:standard,vip,prospect,inactif'],
            'source'    => ['nullable', 'string', 'max:100'],
            'statut'    => ['required', 'in:actif,suspendu'],
        ]);

        $client->update($request->only([
            'nom', 'telephone', 'type', 'categorie', 'source', 'statut'
        ]));

        return redirect()->route('agent.clients.show', $client)
                         ->with('success', 'Fiche client mise a jour avec succes.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('agent.clients.index')
                         ->with('success', 'Client supprime avec succes.');
    }
}