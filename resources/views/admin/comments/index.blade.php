@php
    use Illuminate\Support\Str;

    $recordTitle = $record->title ?? $record->name ?? 'Record #'.$record->getKey();
    $hasFilters = $search !== '' || $status !== 'all';
    $activeSort = in_array($sort ?? 'created_at', ['replies', 'reactions', 'created_at'], true) ? ($sort ?? 'created_at') : 'created_at';
    $sortDirection = ($direction ?? 'desc') === 'asc' ? 'asc' : 'desc';
    $filterParams = array_filter([
        'modelName' => $modelKey,
        'id' => $record->getKey(),
        'q' => $search !== '' ? $search : null,
        'status' => $status !== 'all' ? $status : null,
    ], static fn ($value) => $value !== null);
    $sortUrl = static function (string $column) use ($filterParams, $activeSort, $sortDirection): string {
        $nextDirection = ($activeSort === $column && $sortDirection === 'desc') ? 'asc' : 'desc';

        return route('admin.models.comments.show', array_merge($filterParams, [
            'sort' => $column,
            'direction' => $nextDirection,
        ]));
    };
@endphp

<x-comments-admin-panel::layouts.admin :title="'Comments · '.$recordTitle">
    <nav class="mb-5 flex flex-wrap items-center gap-1.5 text-xs text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('admin.comments.dashboard') }}" class="font-medium text-slate-600 transition hover:text-slate-900">Admin Panel</a>
        <svg class="size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
        </svg>
        <a href="{{ route('admin.models.comments.index', ['name' => $modelKey]) }}" class="font-medium text-slate-600 transition hover:text-slate-900">{{ $modelLabel }}</a>
        <svg class="size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
        </svg>
        <span class="font-medium text-slate-900">{{ $recordTitle }}</span>
    </nav>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Comments on {{ $recordTitle }}</h1>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold tabular-nums text-slate-700">
                    {{ number_format($comments->total()) }} {{ Str::plural('result', $comments->total()) }}
                </span>
            </div>
            <p class="mt-1.5 text-sm text-slate-600">
                {{ $modelLabel }} <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-xs text-slate-600">#{{ $record->getKey() }}</span>
                · Approve, pin, edit or remove comments on this record.
            </p>
        </div>

        <a
            href="{{ route('admin.models.comments.index', ['name' => $modelKey]) }}"
            class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-slate-900 sm:self-auto"
        >
            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            All {{ strtolower($modelLabel) }}
        </a>
    </div>

    <form
        method="GET"
        action="{{ route('admin.models.comments.show', ['modelName' => $modelKey, 'id' => $record->getKey()]) }}"
        class="mb-6 flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"
    >
        @if ($activeSort !== null)
            <input type="hidden" name="sort" value="{{ $activeSort }}">
            <input type="hidden" name="direction" value="{{ $sortDirection }}">
        @endif
        <div class="min-w-52 flex-1">
            <label for="q" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Search text</label>
            <div class="relative mt-1.5">
                <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Search comments..."
                    class="block w-full rounded-lg border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200"
                >
            </div>
        </div>

        <div class="min-w-36">
            <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Status</label>
            <select
                id="status"
                name="status"
                class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200"
            >
                <option value="all" @selected($status === 'all')>All statuses</option>
                <option value="approved" @selected($status === 'approved')>Approved</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="pinned" @selected($status === 'pinned')>Pinned</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                Filter
            </button>

            @if ($hasFilters)
                <a
                    href="{{ route('admin.models.comments.show', ['modelName' => $modelKey, 'id' => $record->getKey()]) }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
                >
                    Clear
                </a>
            @endif
        </div>
    </form>

    @if ($comments->isNotEmpty())
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-semibold">Comment</th>
                            <th scope="col" class="px-4 py-3.5 font-semibold">Author</th>
                            <th
                                scope="col"
                                class="px-4 py-3.5 font-semibold"
                                @if (in_array($activeSort, ['replies', 'reactions'], true))
                                    aria-sort="{{ $sortDirection === 'asc' ? 'ascending' : 'descending' }}"
                                @endif
                            >
                                <div class="flex flex-col gap-1">
                                    <span>Stats</span>
                                    <div class="flex items-center gap-1 text-[10px] font-medium normal-case tracking-normal">
                                        <a
                                            href="{{ $sortUrl('replies') }}"
                                            @class([
                                                'inline-flex items-center gap-0.5 transition hover:text-slate-900',
                                                'font-semibold text-slate-900' => $activeSort === 'replies',
                                                'text-slate-500' => $activeSort !== 'replies',
                                            ])
                                            title="Sort by replies count ({{ $activeSort === 'replies' && $sortDirection === 'desc' ? 'ascending' : 'descending' }})"
                                        >
                                            <span>🗨</span>
                                            @if ($activeSort === 'replies')
                                                <svg class="size-3 text-slate-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                    @if ($sortDirection === 'asc')
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                                                    @else
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                                    @endif
                                                </svg>
                                            @endif
                                        </a>
                                        <span class="text-slate-300" aria-hidden="true">·</span>
                                        <a
                                            href="{{ $sortUrl('reactions') }}"
                                            @class([
                                                'inline-flex items-center gap-0.5 transition hover:text-slate-900',
                                                'font-semibold text-slate-900' => $activeSort === 'reactions',
                                                'text-slate-500' => $activeSort !== 'reactions',
                                            ])
                                            title="Sort by reactions count ({{ $activeSort === 'reactions' && $sortDirection === 'desc' ? 'ascending' : 'descending' }})"
                                        >
                                            <span>💥</span>
                                            @if ($activeSort === 'reactions')
                                                <svg class="size-3 text-slate-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                    @if ($sortDirection === 'asc')
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                                                    @else
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                                    @endif
                                                </svg>
                                            @endif
                                        </a>
                                    </div>
                                </div>
                            </th>
                            <th scope="col" class="px-4 py-3.5 font-semibold">Status</th>
                            <th
                                scope="col"
                                class="px-4 py-3.5 font-semibold"
                                @if ($activeSort === 'created_at')
                                    aria-sort="{{ $sortDirection === 'asc' ? 'ascending' : 'descending' }}"
                                @endif
                            >
                                <a
                                    href="{{ $sortUrl('created_at') }}"
                                    @class([
                                        'inline-flex items-center gap-1 transition hover:text-slate-900',
                                        'text-slate-900' => $activeSort === 'created_at',
                                    ])
                                    title="Sort by created date ({{ $activeSort === 'created_at' && $sortDirection === 'desc' ? 'ascending' : 'descending' }})"
                                >
                                    <span>Created</span>
                                    @if ($activeSort === 'created_at')
                                        <svg class="size-3.5 text-slate-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            @if ($sortDirection === 'asc')
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                            @endif
                                        </svg>
                                    @endif
                                </a>
                            </th>
                            <th scope="col" class="px-5 py-3.5 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($comments as $comment)
                            <tr @class([
                                'align-top transition hover:bg-slate-50/80',
                                'bg-blue-50/20' => $comment->is_pinned,
                            ])>
                                <td class="max-w-sm px-5 py-4">
                                    <div class="mb-1 flex items-center gap-2">
                                        <span class="font-mono text-[11px] font-medium text-slate-400">#{{ $comment->getKey() }}</span>
                                    </div>
                                    <p class="leading-relaxed text-slate-800">{{ Str::limit(strip_tags($comment->text), 140) }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    @include('comments-admin-panel::admin.partials.author', ['message' => $comment])
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-600">
                                    <div class="flex flex-col gap-1 tabular-nums">
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242" />
                                            </svg>
                                            {{ number_format($comment->replies_count) }} {{ Str::plural('reply', $comment->replies_count) }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                            </svg>
                                            {{ number_format($comment->reactions_count) }} {{ Str::plural('reaction', $comment->reactions_count) }}
                                        </span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <div class="flex flex-col items-start gap-1.5 text-xs font-semibold">
                                        <span @class([
                                            'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5',
                                            'bg-emerald-50 text-emerald-700' => $comment->approved,
                                            'bg-amber-50 text-amber-700' => ! $comment->approved,
                                        ])>
                                            <span @class([
                                                'size-1.5 rounded-full',
                                                'bg-emerald-500' => $comment->approved,
                                                'bg-amber-500' => ! $comment->approved,
                                            ])></span>
                                            {{ $comment->approved ? 'Approved' : 'Pending' }}
                                        </span>
                                        @if ($comment->is_pinned)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-2.5 py-0.5 text-blue-700">
                                                <span class="size-1.5 rounded-full bg-blue-500"></span>
                                                Pinned
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-500">
                                    {{ $comment->created_at?->diffForHumans() }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center justify-end gap-1.5">
                                        <form
                                            method="POST"
                                            action="{{ route('admin.comments.toggle-approval', ['modelName' => $modelKey, 'modelId' => $record->getKey(), 'comment' => $comment->getKey()]) }}"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                @class([
                                                    'rounded-lg border px-2.5 py-1 text-xs font-semibold transition',
                                                    'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' => ! $comment->approved,
                                                    'border-slate-200 bg-white text-slate-700 hover:bg-slate-100' => $comment->approved,
                                                ])
                                            >
                                                {{ $comment->approved ? 'Unapprove' : 'Approve' }}
                                            </button>
                                        </form>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.comments.toggle-pin', ['modelName' => $modelKey, 'modelId' => $record->getKey(), 'comment' => $comment->getKey()]) }}"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                @class([
                                                    'rounded-lg border px-2.5 py-1 text-xs font-semibold transition',
                                                    'border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100' => $comment->is_pinned,
                                                    'border-slate-200 bg-white text-slate-700 hover:bg-slate-100' => ! $comment->is_pinned,
                                                ])
                                            >
                                                {{ $comment->is_pinned ? 'Unpin' : 'Pin' }}
                                            </button>
                                        </form>

                                        <a
                                            href="{{ route('admin.comments.replies.index', ['modelName' => $modelKey, 'modelId' => $record->getKey(), 'comment' => $comment->getKey()]) }}"
                                            class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 transition hover:bg-slate-100"
                                        >
                                            Replies ({{ $comment->replies_count }})
                                        </a>

                                        <a
                                            href="{{ route('admin.comments.edit', ['modelName' => $modelKey, 'modelId' => $record->getKey(), 'comment' => $comment->getKey()]) }}"
                                            class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 transition hover:bg-slate-100"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.comments.destroy', ['modelName' => $modelKey, 'modelId' => $record->getKey(), 'comment' => $comment->getKey()]) }}"
                                            onsubmit="return confirm('Delete this comment and all of its replies?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-red-200 bg-white px-2.5 py-1 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($comments->hasPages())
                <div class="border-t border-slate-200 bg-slate-50/50 px-5 py-3">
                    {{ $comments->links('comments-admin-panel::admin.partials.pagination') }}
                </div>
            @endif
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
            <span class="mx-auto grid size-11 place-items-center rounded-xl bg-slate-100 text-slate-400">
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                </svg>
            </span>
            <p class="mt-3 text-sm font-medium text-slate-900">
                {{ $hasFilters ? 'No comments match the current filters' : 'No comments yet' }}
            </p>
            <p class="mt-1 text-xs text-slate-500">
                {{ $hasFilters ? 'Try clearing your search or selecting a different status.' : 'Comments posted on this record will appear here for moderation.' }}
            </p>
            @if ($hasFilters)
                <a
                    href="{{ route('admin.models.comments.show', ['modelName' => $modelKey, 'id' => $record->getKey()]) }}"
                    class="mt-4 inline-flex items-center rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Clear filters
                </a>
            @endif
        </div>
    @endif
</x-comments-admin-panel::layouts.admin>
