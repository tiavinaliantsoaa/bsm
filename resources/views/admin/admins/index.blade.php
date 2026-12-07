<x-layouts.admin title="Administrateurs">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Accès</p>
            <h1 class="mt-2 text-3xl font-display text-ink-900 tracking-tight">Administrateurs</h1>
        </div>
        <a href="{{ route('admin.admins.create') }}" class="btn-primary">Ajouter un administrateur</a>
    </div>

    <div class="mt-8 overflow-x-auto rounded-2xl bg-white border border-ink-100">
        <table class="w-full text-sm">
            <thead class="text-left text-ink-400 border-b border-ink-100">
                <tr>
                    <th class="px-6 py-4 font-medium">Nom</th>
                    <th class="px-6 py-4 font-medium">E-mail</th>
                    <th class="px-6 py-4 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($admins as $admin)
                    <tr class="border-t border-ink-100">
                        <td class="px-6 py-4 text-ink-900">{{ $admin['name'] }}</td>
                        <td class="px-6 py-4 text-ink-600">{{ $admin['email'] }}</td>
                        <td class="px-6 py-4 text-right">
                            @if ((int) $admin['_id'] === $currentId)
                                <a href="{{ route('admin.password.edit') }}" class="text-brand-600 hover:underline">Changer mon mot de passe</a>
                            @else
                                <form method="POST" action="{{ route('admin.admins.destroy', $admin['_id']) }}"
                                      onsubmit="return confirm('Retirer l’accès de cet administrateur ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.admin>
