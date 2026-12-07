@php $field = 'mt-2 block w-full rounded-lg border-ink-200 bg-white focus:border-brand-500 focus:ring-brand-500'; @endphp

<x-layouts.admin title="Ajouter un administrateur">
    <a href="{{ route('admin.admins.index') }}" class="text-sm text-ink-500 hover:text-ink-900">← Retour</a>
    <h1 class="mt-4 text-3xl font-display text-ink-900 tracking-tight">Ajouter un administrateur</h1>

    <form method="POST" action="{{ route('admin.admins.store') }}" class="mt-8 rounded-2xl bg-white border border-ink-100 p-8 md:p-10 space-y-6 max-w-xl">
        <label class="block">
            <span class="text-sm font-medium text-ink-700">Nom *</span>
            <input type="text" name="name" required maxlength="120" value="{{ old('name') }}" class="{{ $field }}">
            @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </label>
        <label class="block">
            <span class="text-sm font-medium text-ink-700">E-mail *</span>
            <input type="email" name="email" required maxlength="180" value="{{ old('email') }}" autocomplete="off" class="{{ $field }}">
            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </label>
        <label class="block">
            <span class="text-sm font-medium text-ink-700">Mot de passe * <span class="text-ink-400 font-normal">(12 caractères min., lettres et chiffres)</span></span>
            <input type="password" name="password" required autocomplete="new-password" class="{{ $field }}">
            @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </label>
        <label class="block">
            <span class="text-sm font-medium text-ink-700">Confirmer le mot de passe *</span>
            <input type="password" name="password_confirmation" required autocomplete="new-password" class="{{ $field }}">
        </label>
        <div>
            @csrf
            <button type="submit" class="btn-primary">Ajouter</button>
        </div>
    </form>
</x-layouts.admin>
