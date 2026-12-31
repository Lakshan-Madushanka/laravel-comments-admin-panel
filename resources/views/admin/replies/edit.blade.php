@php
    $recordTitle = $record->title ?? $record->name ?? 'Record #'.$record->getKey();
@endphp

<x-comments-admin-panel::layouts.admin :title="'Edit reply · '.$recordTitle">
    <nav class="mb-4 flex flex-wrap items-center gap-2 text-xs text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('admin.comments.dashboard') }}" class="font-medium text-slate-700 hover:text-slate-900">Admin Panel</a>
        <span>/</span>
        <a href="{{ route('admin.models.comments.index', ['name' => $modelKey]) }}" class="font-medium text-slate-700 hover:text-slate-900">{{ $modelLabel }}</a>
        <span>/</span>
        <a href="{{ route('admin.models.comments.show', ['modelName' => $modelKey, 'id' => $record->getKey()]) }}" class="font-medium text-slate-700 hover:text-slate-900">{{ $recordTitle }}</a>
        <span>/</span>
        <a href="{{ route('admin.comments.replies.index', ['modelName' => $modelKey, 'modelId' => $record->getKey(), 'comment' => $comment->getKey()]) }}" class="font-medium text-slate-700 hover:text-slate-900">Comment #{{ $comment->getKey() }}</a>
        <span>/</span>
        <span>Reply #{{ $reply->getKey() }}</span>
    </nav>

    <div class="mx-auto max-w-3xl">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit reply #{{ $reply->getKey() }}</h1>
                    <p class="mt-1 text-sm text-slate-600">Update the reply text or change its approval status.</p>
                </div>
                @include('comments-admin-panel::admin.partials.author', ['message' => $reply])
            </div>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('admin.comments.replies.update', ['modelName' => $modelKey, 'modelId' => $record->getKey(), 'comment' => $comment->getKey(), 'reply' => $reply->getKey()]) }}"
                class="mt-6 space-y-5"
            >
                @csrf
                @method('PUT')

                <div>
                    <label for="text" class="block text-sm font-medium text-slate-700">Reply text</label>
                    <textarea
                        id="text"
                        name="text"
                        rows="8"
                        required
                        class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 font-mono text-sm shadow-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200"
                    >{{ old('text', $reply->text) }}</textarea>
                </div>

                <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="hidden" name="approved" value="0">
                    <input
                        type="checkbox"
                        name="approved"
                        value="1"
                        @checked(old('approved', $reply->approved))
                        class="size-4 rounded border-slate-300 text-slate-900 focus:ring-slate-400"
                    >
                    Approved
                </label>

                <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                        Save changes
                    </button>
                    <a
                        href="{{ route('admin.comments.replies.index', ['modelName' => $modelKey, 'modelId' => $record->getKey(), 'comment' => $comment->getKey()]) }}"
                        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-comments-admin-panel::layouts.admin>
