<x-comments-admin-panel::layouts.admin :title="$title ?? 'Admin Panel'">
    @isset($header)
        <header class="mb-6">{{ $header }}</header>
    @endisset

    {{ $slot }}
</x-comments-admin-panel::layouts.admin>
