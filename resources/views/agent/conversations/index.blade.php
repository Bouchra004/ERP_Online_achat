<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversations WhatsApp</title>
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

    <div class="max-w-4xl mx-auto px-4 py-10">

        <h1 class="text-[28px] font-bold text-gray-900 mb-6">Conversations WhatsApp</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-sm mb-6 text-[16px]">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded border border-gray-200 overflow-hidden divide-y divide-gray-100">
            @forelse($conversations as $conversation)
                <a href="{{ route('agent.conversations.show', $conversation) }}"
                   class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 {{ !$conversation->lu ? 'bg-red-50' : '' }}">

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-[16px] font-semibold text-gray-900">
                                {{ $conversation->client->nom ?? ($conversation->nom_contact ?? $conversation->numero_whatsapp) }}
                            </span>
                            @if(!$conversation->lu)
                                <span class="w-2 h-2 rounded-full bg-red-600"></span>
                            @endif
                        </div>
                        <p class="text-[14px] text-gray-500 truncate max-w-md">
                            {{ $conversation->numero_whatsapp }}
                            @if($conversation->messages)
                                — {{ \Illuminate\Support\Str::limit($conversation->messages->contenu ?? 'Media', 60) }}
                            @endif
                        </p>
                    </div>

                    <div class="text-[14px] text-gray-400 whitespace-nowrap ml-4">
                        @if($conversation->dernier_message_at)
                            {{ $conversation->dernier_message_at->diffForHumans() }}
                        @endif
                    </div>
                </a>
            @empty
                <div class="px-6 py-10 text-center text-gray-400 text-[14px]">
                    Aucune conversation pour le moment.
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $conversations->links() }}
        </div>

    </div>

</body>
</html>