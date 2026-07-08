<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-[19px] font-bold text-gray-900">Connexion</h1>
        <p class="text-[13px] text-gray-500 mt-1">Accedez a votre espace de gestion</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="text-[13px] font-medium text-gray-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="nom@exemple.com"
                   class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-sm text-[14px] focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-5">
            <label for="password" class="text-[13px] font-medium text-gray-700">Mot de passe</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-sm text-[14px] focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center mb-6">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded-sm border-gray-300 text-red-600 focus:ring-red-500">
                <span class="ms-2 text-[13px] text-gray-600">Se souvenir de moi</span>
            </label>
        </div>

        <button type="submit"
                class="w-full py-2.5 bg-red-700 text-white text-[14px] font-medium rounded-sm hover:bg-red-800">
            Se connecter
        </button>
    </form>
</x-guest-layout>