<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateurs</title>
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
            <a href="{{ route('admin.dashboard') }}" class="hover:underline">Dashboard</a>
            <a href="{{ route('admin.utilisateurs.index') }}" class="hover:underline">Utilisateurs</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Deconnexion</button>
            </form>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-10">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-[28px] font-bold text-gray-900">Utilisateurs</h1>
            <a href="{{ route('admin.utilisateurs.create') }}" class="px-4 py-2 bg-red-700 text-white text-[14px] rounded-sm hover:bg-red-600">
                Nouvel utilisateur
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-sm mb-6 text-[16px]">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded-sm mb-6 text-[16px]">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-900 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left text-[14px]">#</th>
                        <th class="px-4 py-3 text-left text-[14px]">Nom</th>
                        <th class="px-4 py-3 text-left text-[14px]">Email</th>
                        <th class="px-4 py-3 text-left text-[14px]">Telephone</th>
                        <th class="px-4 py-3 text-left text-[14px]">Role</th>
                        <th class="px-4 py-3 text-left text-[14px]">Statut</th>
                        <th class="px-4 py-3 text-left text-[14px]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($utilisateurs as $utilisateur)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-[14px] text-gray-500">{{ $utilisateur->id }}</td>
                        <td class="px-4 py-3 text-[14px] font-medium text-gray-900">{{ $utilisateur->name }}</td>
                        <td class="px-4 py-3 text-[14px] text-gray-600">{{ $utilisateur->email }}</td>
                        <td class="px-4 py-3 text-[14px] text-gray-600">{{ $utilisateur->telephone ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-sm text-xs font-semibold {{ $utilisateur->role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($utilisateur->role) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($utilisateur->actif)
                                <span class="px-2 py-1 rounded-sm text-xs font-semibold bg-green-100 text-green-800">Actif</span>
                            @else
                                <span class="px-2 py-1 rounded-sm text-xs font-semibold bg-red-100 text-red-800">Suspendu</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('admin.utilisateurs.edit', $utilisateur) }}"
                               class="px-3 py-1 bg-red-700 text-white text-[14px] rounded-sm hover:bg-red-600">
                                Modifier
                            </a>
                            @if($utilisateur->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.utilisateurs.destroy', $utilisateur) }}" class="inline" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-gray-900 text-white text-[14px] rounded-sm hover:bg-gray-700">
                                    Supprimer
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-400 text-[14px]">
                            Aucun utilisateur trouve.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $utilisateurs->links() }}
        </div>

    </div>

</body>
</html>