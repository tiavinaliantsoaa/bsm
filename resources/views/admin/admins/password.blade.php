@php $field = 'mt-2 block w-full rounded-lg border-ink-200 bg-white focus:border-brand-500 focus:ring-brand-500'; @endphp

<x-layouts.admin title="Mot de passe">
    <h1 class="text-3xl font-display text-ink-900 tracking-tight">Changer mon mot de passe</h1>

    <form method="POST" action="{{ route('admin.password.update') }}" class="mt-8 rounded-2xl bg-white border border-ink-100 p-8 md:p-10 space-y-6 max-w-xl">
        <label class="block">
            <span class="text-sm font-medium text-ink-700">Mot de passe actuel *</span>
            <input type="password" name="current_password" required autocomplete="current-password" class="{{ $field }}">
            @error('current_password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </label>
        <label class="block">
            <span class="text-sm font-medium text-ink-700">Nouveau mot de passe * <span class="text-ink-400 font-normal">(12 caractères min., lettres et chiffres)</span></span>
            <input type="password" name="password" required autocomplete="new-password" class="{{ $field }}">
            @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </label>
        <label class="block">
            <span class="text-sm font-medium text-ink-700">Confirmer *</span>
            <input type="password" name="password_confirmation" required autocomplete="new-password" class="{{ $field }}">
        </label>
        <div>
            @csrf @method('PUT')
            <button type="submit" class="btn-primary">Enregistrer</button>
        </div>
    </form>
</x-layouts.admin>
