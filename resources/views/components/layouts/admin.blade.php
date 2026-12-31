@props([
    'title' => 'Admin Panel',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} - Comments Admin</title>

    {{
        Vite::useHotFile('vendor/lakm/comments-admin-panel/comments-admin-panel.hot')
            ->useBuildDirectory('vendor/lakm/comments-admin-panel/build')
            ->withEntryPoints(['resources/js/app.js'])
    }}
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-900 antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('admin.comments.dashboard') }}" class="flex items-center gap-2 font-semibold tracking-tight text-slate-900">
                <span class="grid size-8 place-items-center rounded-lg bg-slate-900 text-sm font-bold text-white">C</span>
                <span>Comments <span class="font-normal text-slate-500">Admin</span></span>
            </a>

            <nav class="flex items-center gap-2 text-sm font-medium" aria-label="Admin navigation">
                <a
                    href="{{ route('admin.comments.dashboard') }}"
                    @class([
                        'rounded-lg px-3 py-1.5 transition',
                        'bg-slate-900 text-white' => request()->routeIs('admin.comments.dashboard'),
                        'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! request()->routeIs('admin.comments.dashboard'),
                    ])
                >
                    Dashboard
                </a>
                <a
                    href="/"
                    class="rounded-lg px-3 py-1.5 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
                >
                    Back to site
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
