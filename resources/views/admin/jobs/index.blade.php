<x-layouts.admin title="Offres d’emploi">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Recrutement</p>
            <h1 class="mt-2 text-3xl font-display text-ink-900 tracking-tight">Offres d’emploi</h1>
            <p class="mt-2 text-ink-500 text-sm">Seules les offres publiées apparaissent sur la page Recrutement.</p>
        </div>
        <a href="{{ route('admin.jobs.create') }}" class="btn-primary">Nouvelle offre</a>
    </div>

    @if (count($jobs))
        <div class="mt-8 overflow-x-auto rounded-2xl bg-white border border-ink-100">
            <table class="w-full text-sm">
                <thead class="text-left text-ink-400 border-b border-ink-100">
                    <tr>
                        <th class="px-6 py-4 font-medium">Intitulé</th>
                        <th class="px-6 py-4 font-medium">Pôle</th>
                        <th class="px-6 py-4 font-medium">Contrat</th>
                        <th class="px-6 py-4 font-medium">Statut</th>
                        <th class="px-6 py-4 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jobs as $job)
                        <tr class="border-t border-ink-100 align-middle">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-ink-900">{{ $job['title'] }}</p>
                                <p class="text-ink-400 text-xs">{{ $job['location'] }} · {{ $job['schedule'] }}</p>
                            </td>
                            <td class="px-6 py-4 text-ink-600">{{ $job['pole'] }}</td>
                            <td class="px-6 py-4 text-ink-600">{{ $job['contract'] }}</td>
                            <td class="px-6 py-4">
                                @if ($job['open'])
                                    <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">Publiée</span>
                                @else
                                    <span class="inline-flex rounded-full bg-paper-100 px-3 py-1 text-xs font-semibold text-ink-500">Brouillon</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.jobs.edit', $job['id']) }}" class="text-brand-600 hover:underline">Modifier</a>
                                    <form method="POST" action="{{ route('admin.jobs.toggle', $job['id']) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-ink-600 hover:underline">{{ $job['open'] ? 'Dépublier' : 'Publier' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.jobs.destroy', $job['id']) }}"
                                          onsubmit="return confirm('Supprimer définitivement cette offre ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="mt-8 rounded-2xl bg-white border border-ink-100 p-10 text-center">
            <p class="text-ink-500">Aucune offre pour le moment.</p>
            <a href="{{ route('admin.jobs.create') }}" class="btn-primary mt-6">Créer la première offre</a>
        </div>
    @endif
</x-layouts.admin>
