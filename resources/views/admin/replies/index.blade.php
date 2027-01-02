@php
    use Illuminate\Support\Str;

    $recordTitle = $record->title ?? $record->name ?? 'Record #'.$record->getKey();
    $activeSort = in_array($sort ?? 'created_at', ['reactions', 'created_at'], true) ? ($sort ?? 'created_at') : 'created_at';
    $sortDirection = ($direction ?? 'desc') === 'asc' ? 'asc' : 'desc';
    $sortUrl = static function (string $column) use ($modelKey, $record, $comment, $activeSort, $sortDirection): string {
        $nextDirection = ($activeSort === $column && $sortDirection === 'desc') ? 'asc' : 'desc';

        return route('admin.comments.replies.index', [
            'modelName' => $modelKey,
            'modelId' => $record->getKey(),
            'comment' => $comment->getKey(),
            'sort' => $column,
            'direction' => $nextDirection,
        ]);
    };
@endphp

<x-comments-admin-panel::layouts.admin :title="'Replies · '.$recordTitle">
    <nav class="mb-4 flex flex-wrap items-center gap-2 text-xs text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('admin.comments.dashboard') }}" class="font-medium text-slate-700 hover:text-slate-900">Admin Panel</a>
        <span>/</span>
        <a href="{{ route('admin.models.comments.index', ['name' => $modelKey]) }}" class="font-medium text-slate-700 hover:text-slate-900">{{ $modelLabel }}</a>
        <span>/</span>
        <a href="{{ route('admin.models.comments.show', ['modelName' => $modelKey, 'id' => $record->getKey()]) }}" class="font-medium text-slate-700 hover:text-slate-900">{{ $recordTitle }}</a>
        <span>/</span>
        <span>Comment #{{ $comment->getKey() }}</span>
    </nav>

    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Replies to comment #{{ $comment->getKey() }}</h1>
            <p class="mt-1 max-w-2xl text-sm text-slate-600">{{ Str::limit(strip_tags($comment->text), 180) }}</p>
        </div>
        <a
            href="{{ route('admin.models.comments.show', ['modelName' => $modelKey, 'id' => $record->getKey()]) }}"
            class="text-sm font-medium text-slate-600 underline decoration-slate-300 underline-offset-4 hover:text-slate-900"
        >
            Back to comments
        </a>
    </div>

    @if ($replies->isNotEmpty())
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold">ID</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Reply</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Author</th>
                            <th
                                scope="col"
                                class="px-4 py-3 font-semibold"
                                @if ($activeSort === 'reactions')
                                    aria-sort="{{ $sortDirection === 'asc' ? 'ascending' : 'descending' }}"
                                @endif
                            >
                                <div class="flex flex-col gap-1">
                                    <span>Stats</span>
                                    <div class="flex items-center gap-2 text-[10px] font-medium normal-case tracking-normal">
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
                            <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                            <th
                                scope="col"
                                class="px-4 py-3 font-semibold"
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
                            <th scope="col" class="px-4 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($replies as $reply)
                            <tr class="align-top hover:bg-slate-50">
                                <td class="px-4 py-3 text-slate-600">#{{ $reply->getKey() }}</td>
                                <td class="max-w-xs px-4 py-3">
                                    <p class="text-slate-800">{{ Str::limit(strip_tags($reply->text), 120) }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    @include('comments-admin-panel::admin.partials.author', ['message' => $reply])
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-600">
                                    <span class="inline-flex items-center gap-1.5 tabular-nums">
                                        <svg class="size-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                        </svg>
                                        {{ number_format($reply->reactions_count) }} {{ Str::plural('reaction', $reply->reactions_count) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span @class([
                                        'rounded-full px-2 py-0.5 text-xs font-semibold',
                                        'bg-emerald-50 text-emerald-700' => $reply->approved,
                                        'bg-amber-50 text-amber-700' => ! $reply->approved,
                                    ])>
                                        {{ $reply->approved ? 'Approved' : 'Pending' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">
                                    {{ $reply->created_at?->diffForHumans() }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-1.5">
                                        <form
                                            method="POST"
                                            action="{{ route('admin.comments.replies.toggle-approval', ['modelName' => $modelKey, 'modelId' => $record->getKey(), 'comment' => $comment->getKey(), 'reply' => $reply->getKey()]) }}"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-md border border-slate-200 bg-white px-2 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-100">
                                                {{ $reply->approved ? 'Unapprove' : 'Approve' }}
                                            </button>
                                        </form>

                                        <a
                                            href="{{ route('admin.comments.replies.edit', ['modelName' => $modelKey, 'modelId' => $record->getKey(), 'comment' => $comment->getKey(), 'reply' => $reply->getKey()]) }}"
                                            class="rounded-md border border-slate-200 bg-white px-2 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-100"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.comments.replies.destroy', ['modelName' => $modelKey, 'modelId' => $record->getKey(), 'comment' => $comment->getKey(), 'reply' => $reply->getKey()]) }}"
                                            onsubmit="return confirm('Delete this reply?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md border border-red-200 bg-white px-2 py-1 text-xs font-medium text-red-600 transition hover:bg-red-50">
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

            @if ($replies->hasPages())
                <div class="border-t border-slate-200 bg-slate-50/50 px-4 py-3">
                    {{ $replies->links('comments-admin-panel::admin.partials.pagination') }}
                </div>
            @endif
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
            This comment has no replies yet.
        </div>
    @endif
</x-comments-admin-panel::layouts.admin>
