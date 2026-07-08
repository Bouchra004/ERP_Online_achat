<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversation — {{ $conversation->client->nom ?? $conversation->numero_whatsapp }}</title>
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

        <a href="{{ route('agent.conversations.index') }}" class="text-[14px] text-red-700 hover:underline mb-4 inline-block">
            &larr; Retour aux conversations
        </a>

        <div class="bg-white rounded border border-gray-200 p-6 mb-6">
            <h1 class="text-[20px] font-semibold text-gray-900">
                {{ $conversation->client->nom ?? ($conversation->nom_contact ?? 'Contact inconnu') }}
            </h1>
            <p class="text-[14px] text-gray-500 mt-1">{{ $conversation->numero_whatsapp }}</p>

            @if($conversation->client)
                <a href="{{ route('agent.clients.show', $conversation->client) }}" class="text-[14px] text-red-700 hover:underline mt-2 inline-block">
                    Voir la fiche client
                </a>
            @else
                <p class="text-[14px] text-orange-600 mt-2">Aucun client associe a ce numero.</p>
            @endif
        </div>

        <div class="bg-white rounded border border-gray-200 p-6 mb-4">
            <div class="space-y-4 max-h-[500px] overflow-y-auto">
                @forelse($conversation->messagesAll as $message)
                    <div class="flex {{ $message->sender_type === 'agent' ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-xs {{ $message->sender_type === 'agent' ? 'bg-red-700 text-white' : 'bg-gray-100 text-gray-900' }} rounded-sm px-4 py-2">

                            @if($message->type === 'texte' || !$message->media_url)
                                <p class="text-[14px]">{{ $message->contenu }}</p>
                            @elseif($message->type === 'image')
                                <img src="{{ $message->media_url }}" alt="Image" class="rounded-sm max-w-full mb-1">
                                @if($message->contenu)
                                    <p class="text-[14px]">{{ $message->contenu }}</p>
                                @endif
                            @elseif($message->type === 'video')
                                <video src="{{ $message->media_url }}" controls class="rounded-sm max-w-full mb-1"></video>
                            @elseif($message->type === 'audio')
                                <audio src="{{ $message->media_url }}" controls class="max-w-full"></audio>
                            @elseif($message->type === 'document')
                                <a href="{{ $message->media_url }}" target="_blank" class="text-[14px] underline">
                                    Document joint
                                </a>
                            @endif

                            <p class="text-[11px] mt-1 {{ $message->sender_type === 'agent' ? 'text-red-100' : 'text-gray-400' }}">
                                {{ $message->created_at->format('d/m H:i') }}
                                @if($message->sender_type === 'agent' && $message->agent)
                                    — {{ $message->agent->name }}
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400 text-[14px] text-center py-6">Aucun message dans cette conversation.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded border border-gray-200 p-4">
            <form method="POST" action="{{ route('agent.conversations.messages.store', $conversation) }}" class="flex gap-2">
                @csrf
                <input type="text" name="contenu" required
                       placeholder="Ecrire un message..."
                       class="flex-1 border border-gray-300 rounded-sm px-3 py-2 text-[14px] focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                <button type="submit"
                        class="px-5 py-2 bg-red-700 text-white text-[14px] font-medium rounded-sm hover:bg-red-800">
                    Envoyer
                </button>
            </form>
        </div>

    </div>

</body>
</html>