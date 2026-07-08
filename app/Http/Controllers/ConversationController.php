<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index()
    {
        $conversations = Conversation::with(['client', 'messages'])
            ->orderByDesc('dernier_message_at')
            ->paginate(20);

        return view('agent.conversations.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $conversation->load(['client', 'messagesAll.agent']);

        // Marquer la conversation comme lue des qu'un agent l'ouvre
        if (!$conversation->lu) {
            $conversation->update(['lu' => true]);
        }

        return view('agent.conversations.show', compact('conversation'));
    }

    public function sendMessage(Request $request, Conversation $conversation)
    {
        $validated = $request->validate([
            'contenu' => ['required', 'string', 'max:4096'],
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'agent_id'        => auth()->id(),
            'sender_type'     => 'agent',
            'type'            => 'texte',
            'contenu'         => $validated['contenu'],
            'statut'          => 'envoye',
        ]);

        $conversation->update([
            'dernier_message_at' => now(),
        ]);

        // NOTE : l'envoi reel via l'API Meta WhatsApp sera branche ici
        // une fois le compte developpeur Meta valide.
        // Ex : WhatsAppService::envoyerMessage($conversation->numero_whatsapp, $validated['contenu']);

        return back()->with('success', 'Message envoye.');
    }
}