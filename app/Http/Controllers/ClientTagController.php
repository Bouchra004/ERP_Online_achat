<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Tag;
use Illuminate\Http\Request;

class ClientTagController extends Controller
{
    // Ajouter un tag à un client
    public function store(Request $request, Client $client)
    {
        $request->validate([
            'tag_id' => ['required', 'exists:tags,id'],
        ]);

        // attach() évite les doublons si le tag est déjà présent
        $client->tags()->syncWithoutDetaching([$request->tag_id]);

        return redirect()->route('agent.clients.show', $client)
                         ->with('success', 'Étiquette ajoutée.');
    }

    // Retirer un tag d'un client
    public function destroy(Client $client, Tag $tag)
    {
        $client->tags()->detach($tag->id);

        return redirect()->route('agent.clients.show', $client)
                         ->with('success', 'Étiquette retirée.');
    }
}