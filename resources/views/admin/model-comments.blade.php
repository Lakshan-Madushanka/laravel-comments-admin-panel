@php
    use Illuminate\Support\Carbon;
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
                    {{ number_format($records->total()) }} {{ Str::plural('record', $records->total()) }}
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
                        @php
                            $currentSort = ($sort ?? 'last_comment') === 'comments_count' ? 'comments_count' : 'last_comment';
                            $sortDirection = ($direction ?? 'desc') === 'asc' ? 'asc' : 'desc';
                            $commentsNextDirection = $currentSort === 'comments_count' && $sortDirection === 'desc' ? 'asc' : 'desc';
                            $lastCommentNextDirection = $currentSort === 'last_comment' && $sortDirection === 'desc' ? 'asc' : 'desc';
                        @endphp
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-semibold">Record</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold">ID</th>
                            <th
                                scope="col"
                                class="px-4 py-3.5 font-semibold"
                                aria-sort="{{ $currentSort === 'comments_count' ? ($sortDirection === 'asc' ? 'ascending' : 'descending') : 'none' }}"
                            >
                                <a
                                    href="{{ route('admin.models.comments.index', ['name' => $modelKey, 'sort' => 'comments_count', 'direction' => $commentsNextDirection]) }}"
                                    @class([
                                        'inline-flex items-center gap-1 transition hover:text-slate-900',
                                        'font-bold text-slate-900' => $currentSort === 'comments_count',
                                    ])
                                    title="Sort by comments count ({{ $commentsNextDirection === 'asc' ? 'ascending' : 'descending' }})"
                                >
                                    <span>Comments</span>
                                    @if ($currentSort === 'comments_count')
                                        <svg class="size-3.5 text-slate-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            @if ($sortDirection === 'asc')
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                            @endif
                                        </svg>
                                    @else
                                        <svg class="size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15 12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                        </svg>
                                    @endif
                                </a>
                            </th>
                            <th
                                scope="col"
                                class="whitespace-nowrap px-4 py-3.5 font-semibold"
                                aria-sort="{{ $currentSort === 'last_comment' ? ($sortDirection === 'asc' ? 'ascending' : 'descending') : 'none' }}"
                            >
                                <a
                                    href="{{ route('admin.models.comments.index', ['name' => $modelKey, 'sort' => 'last_comment', 'direction' => $lastCommentNextDirection]) }}"
                                    @class([
                                        'inline-flex items-center gap-1 transition hover:text-slate-900',
                                        'font-bold text-slate-900' => $currentSort === 'last_comment',
                                    ])
                                    title="Sort by last comment timestamp ({{ $lastCommentNextDirection === 'asc' ? 'ascending' : 'descending' }})"
                                >
                                    <span>Last Comment</span>
                                    @if ($currentSort === 'last_comment')
                                        <svg class="size-3.5 text-slate-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            @if ($sortDirection === 'asc')
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                            @endif
                                        </svg>
                                    @else
                                        <svg class="size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15 12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                        </svg>
                                    @endif
                                </a>
                            </th>
                            <th scope="col" class="px-5 py-3.5 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($records as $record)
                            @php
                                $recordTitle = $record->title ?? $record->name ?? 'Record #'.$record->getKey();
                                $lastCommentAt = $record->comments_max_created_at ? Carbon::parse($record->comments_max_created_at) : null;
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
                                <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-600 tabular-nums">
                                    @if ($lastCommentAt)
                                        <time
                                            datetime="{{ $lastCommentAt->toIso8601String() }}"
                                            data-local-time
                                            title="{{ $lastCommentAt->toDayDateTimeString() }}"
                                        >{{ $lastCommentAt->format('M j, Y g:i A') }}</time>
                                    @else
                                        <span class="text-slate-400">&mdash;</span>
                                    @endif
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

            @if ($records->hasPages())
                <div class="border-t border-slate-200 bg-slate-50/50 px-5 py-3">
                    {{ $records->links('comments-admin-panel::admin.partials.pagination') }}
                </div>
            @endif
        </div>

        <script>
            document.querySelectorAll('time[data-local-time]').forEach((el) => {
                const date = new Date(el.getAttribute('datetime'));
                if (Number.isNaN(date.getTime())) {
                    return;
                }
                el.textContent = new Intl.DateTimeFormat(undefined, {
                    dateStyle: 'medium',
                    timeStyle: 'short',
                }).format(date);
                el.title = date.toString();
            });
        </script>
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
