@php
    use Illuminate\Support\Str;
@endphp

<x-comments-admin-panel::layouts.admin :title="$modelLabel.' · Admin'">
    <nav class="mb-5 flex flex-wrap items-center gap-1.5 text-xs text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('admin.comments.dashboard') }}" class="font-medium text-slate-600 transition hover:text-slate-900">Admin Panel</a>
        <svg class="size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
        </svg>
        <span class="font-medium text-slate-900">{{ $modelLabel }}</span>
    </nav>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $modelLabel }}</h1>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold tabular-nums text-slate-700">
                    {{ number_format($records->count()) }} {{ Str::plural('record', $records->count()) }}
                </span>
            </div>
            <p class="mt-1.5 text-sm text-slate-600">Select a record below to moderate its comments and replies.</p>
        </div>

        <a
            href="{{ route('admin.comments.dashboard') }}"
            class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-slate-900 sm:self-auto"
        >
            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Back to dashboard
        </a>
    </div>

    @if ($records->isNotEmpty())
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-semibold">Record</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold">ID</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold">Comments</th>
                            <th scope="col" class="px-5 py-3.5 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($records as $record)
                            @php
                                $recordTitle = $record->title ?? $record->name ?? 'Record #'.$record->getKey();
                            @endphp
                            <tr class="group transition hover:bg-slate-50/80">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-slate-900/5 text-xs font-bold text-slate-700">
                                            {{ Str::upper(Str::substr($recordTitle, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <div class="truncate font-semibold text-slate-900">{{ $recordTitle }}</div>
                                            @if (! empty($record->slug))
                                                <div class="mt-0.5 truncate font-mono text-xs text-slate-500">{{ $record->slug }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 font-mono text-xs text-slate-500">#{{ $record->getKey() }}</td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <span @class([
                                        'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold tabular-nums',
                                        'bg-slate-100 text-slate-800' => $record->comments_count > 0,
                                        'bg-slate-50 text-slate-400' => $record->comments_count === 0,
                                    ])>
                                        <svg class="size-3.5 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                                        </svg>
                                        {{ number_format($record->comments_count) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <a
                                        href="{{ route('admin.models.comments.show', ['modelName' => $modelKey, 'id' => $record->getKey()]) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-700"
                                    >
                                        <span>Moderate comments</span>
                                        <svg class="size-3.5 transition-transform group-hover:translate-x-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
            <span class="mx-auto grid size-11 place-items-center rounded-xl bg-slate-100 text-slate-400">
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                </svg>
            </span>
            <p class="mt-3 text-sm font-medium text-slate-900">No {{ strtolower($modelLabel) }} records yet</p>
            <p class="mt-1 text-xs text-slate-500">Once records exist for this model, they will appear here for moderation.</p>
        </div>
    @endif
</x-comments-admin-panel::layouts.admin>
