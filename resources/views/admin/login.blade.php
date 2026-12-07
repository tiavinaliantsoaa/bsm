<x-layouts.admin title="Connexion">
    <div class="max-w-md mx-auto mt-16 rounded-2xl bg-white border border-ink-100 p-8 md:p-10">
        <x-brand-name />
        <h1 class="mt-6 text-2xl font-display text-ink-900 tracking-tight">Espace administration</h1>
        <p class="mt-2 text-ink-500 text-sm">Connectez-vous pour gérer les offres d’emploi.</p>

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="mt-8 space-y-5">
            <label class="block">
                <span class="text-sm font-medium text-ink-700">E-mail</span>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="mt-2 block w-full rounded-lg border-ink-200 bg-white focus:border-brand-500 focus:ring-brand-500">
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </label>
            <label class="block">
                <span class="text-sm font-medium text-ink-700">Mot de passe</span>
                <input type="password" name="password" required autocomplete="current-password"
                       class="mt-2 block w-full rounded-lg border-ink-200 bg-white focus:border-brand-500 focus:ring-brand-500">
                @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </label>
            <div>
                @csrf
                <button type="submit" class="btn-primary w-full justify-center">Se connecter</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
