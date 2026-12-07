@props(['title' => 'Administration'])

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} — Admin {{ $company['name'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper-50 text-ink-800">
    @auth('admin')
        <header class="bg-white border-b border-ink-100">
            <nav class="container mx-auto flex flex-wrap items-center justify-between gap-4 py-4" aria-label="Navigation administration">
                <div class="flex items-center gap-8">
                    <a href="{{ route('admin.jobs.index') }}" class="leading-tight">
                        <x-brand-name />
                        <span class="block text-[10px] uppercase tracking-[0.22em] text-ink-400">Administration</span>
                    </a>
                    <ul class="flex items-center gap-6 text-sm text-ink-600">
                        <li><a href="{{ route('admin.jobs.index') }}" @class(['hover:text-ink-900', 'text-ink-900 font-semibold' => request()->routeIs('admin.jobs.*')])>Offres d’emploi</a></li>
                        <li><a href="{{ route('admin.admins.index') }}" @class(['hover:text-ink-900', 'text-ink-900 font-semibold' => request()->routeIs('admin.admins.*')])>Administrateurs</a></li>
                        <li><a href="{{ route('recrutement') }}" class="hover:text-ink-900" target="_blank" rel="noopener">Voir le site</a></li>
                    </ul>
                </div>
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('admin.password.edit') }}" class="text-ink-500 hover:text-ink-900">{{ auth('admin')->user()->email }}</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="btn-ghost">Déconnexion</button>
                    </form>
                </div>
            </nav>
        </header>
    @endauth

    <main class="container mx-auto py-10">
        @if (session('status'))
            <div class="mb-6 rounded-lg border border-brand-500/30 bg-brand-50 px-5 py-4 text-brand-700 text-sm" role="status">
                {{ session('status') }}
            </div>
        @endif
        @error('admin')
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-5 py-4 text-red-700 text-sm" role="alert">{{ $message }}</div>
        @enderror

        {{ $slot }}
    </main>
</body>
</html>
