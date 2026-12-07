@php
    $editing = isset($job['id']);
    $field = 'mt-2 block w-full rounded-lg border-ink-200 bg-white focus:border-brand-500 focus:ring-brand-500';
@endphp

<x-layouts.admin :title="$editing ? 'Modifier l’offre' : 'Nouvelle offre'">
    <a href="{{ route('admin.jobs.index') }}" class="text-sm text-ink-500 hover:text-ink-900">← Retour aux offres</a>
    <h1 class="mt-4 text-3xl font-display text-ink-900 tracking-tight">{{ $editing ? 'Modifier l’offre' : 'Nouvelle offre' }}</h1>

    <form method="POST"
          action="{{ $editing ? route('admin.jobs.update', $job['id']) : route('admin.jobs.store') }}"
          class="mt-8 rounded-2xl bg-white border border-ink-100 p-8 md:p-10 space-y-6 max-w-4xl">
        <label class="block">
            <span class="text-sm font-medium text-ink-700">Intitulé du poste *</span>
            <input type="text" name="title" required maxlength="150" value="{{ old('title', $job['title']) }}" class="{{ $field }}">
            @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </label>

        <div class="grid sm:grid-cols-2 gap-6">
            <label class="block">
                <span class="text-sm font-medium text-ink-700">Pôle *</span>
                <input type="text" name="pole" required maxlength="120" value="{{ old('pole', $job['pole']) }}" class="{{ $field }}">
                @error('pole')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </label>
            <label class="block">
                <span class="text-sm font-medium text-ink-700">Lieu *</span>
                <input type="text" name="location" required maxlength="120" value="{{ old('location', $job['location']) }}" class="{{ $field }}">
                @error('location')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </label>
            <label class="block">
                <span class="text-sm font-medium text-ink-700">Contrat *</span>
                <input type="text" name="contract" required maxlength="40" list="contracts" value="{{ old('contract', $job['contract']) }}" class="{{ $field }}">
                <datalist id="contracts"><option value="CDI"><option value="CDD"><option value="Stage"><option value="Freelance"></datalist>
                @error('contract')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </label>
            <label class="block">
                <span class="text-sm font-medium text-ink-700">Temps de travail *</span>
                <input type="text" name="schedule" required maxlength="60" list="schedules" value="{{ old('schedule', $job['schedule']) }}" class="{{ $field }}">
                <datalist id="schedules"><option value="Temps plein"><option value="Temps partiel"></datalist>
                @error('schedule')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </label>
        </div>

        <label class="block">
            <span class="text-sm font-medium text-ink-700">Accroche *</span>
            <textarea name="lead" rows="2" required maxlength="500" class="{{ $field }}">{{ old('lead', $job['lead']) }}</textarea>
            @error('lead')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </label>

        <div class="grid md:grid-cols-2 gap-6">
            <label class="block">
                <span class="text-sm font-medium text-ink-700">Missions * <span class="text-ink-400 font-normal">(une par ligne)</span></span>
                <textarea name="missions" rows="6" required class="{{ $field }}">{{ old('missions', implode("\n", $job['missions'])) }}</textarea>
                @error('missions')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </label>
            <label class="block">
                <span class="text-sm font-medium text-ink-700">Profil recherché * <span class="text-ink-400 font-normal">(une ligne par critère)</span></span>
                <textarea name="profile" rows="6" required class="{{ $field }}">{{ old('profile', implode("\n", $job['profile'])) }}</textarea>
                @error('profile')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </label>
        </div>

        <label class="flex items-center gap-3">
            <input type="hidden" name="open" value="0">
            <input type="checkbox" name="open" value="1" @checked(old('open', $job['open'])) class="rounded border-ink-200 text-brand-600 focus:ring-brand-500">
            <span class="text-sm text-ink-700">Publier l’offre sur la page Recrutement</span>
        </label>

        <div class="flex items-center gap-4 pt-2">
            @csrf
            @if ($editing) @method('PUT') @endif
            <button type="submit" class="btn-primary">{{ $editing ? 'Enregistrer' : 'Créer l’offre' }}</button>
            <a href="{{ route('admin.jobs.index') }}" class="btn-ghost">Annuler</a>
        </div>
    </form>
</x-layouts.admin>
