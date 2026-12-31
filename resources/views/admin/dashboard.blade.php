@php
    use Illuminate\Support\Str;

    $hasPending = $stats['pending'] > 0;
@endphp

<x-comments-admin-panel::layouts.admin title="Admin Panel">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Moderation</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Admin Panel</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600">
                @auth
                    Signed in as <span class="font-medium text-slate-900">{{ auth()->user()->name }}</span>.
                @endauth
                Review, approve, pin and edit comments across every commentable model.
            </p>
        </div>

        <div class="flex shrink-0 items-center">
            @if ($hasPending)
                <span class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800">
                    <span class="size-2 rounded-full bg-amber-500"></span>
                    {{ $stats['pending'] }} {{ Str::plural('comment', $stats['pending']) }} awaiting review
                </span>
            @else
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800">
                    <span class="size-2 rounded-full bg-emerald-500"></span>
                    All comments reviewed
                </span>
            @endif
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-slate-300">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Comments</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums tracking-tight text-slate-900">{{ number_format($stats['comments']) }}</p>
                </div>
                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-700">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-xs text-slate-500">Top-level comments across all models</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-slate-300">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Replies</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums tracking-tight text-slate-900">{{ number_format($stats['replies']) }}</p>
                </div>
                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-xs text-slate-500">Threaded responses attached to comments</p>
        </div>

        <div @class([
            'rounded-2xl border p-5 shadow-sm transition',
            'border-amber-200 bg-amber-50/40 hover:border-amber-300' => $hasPending,
            'border-slate-200 bg-white hover:border-slate-300' => ! $hasPending,
        ])>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p @class([
                        'text-xs font-semibold uppercase tracking-wider',
                        'text-amber-800' => $hasPending,
                        'text-slate-500' => ! $hasPending,
                    ])>
                        Pending approval
                    </p>
                    <p @class([
                        'mt-2 text-3xl font-bold tabular-nums tracking-tight',
                        'text-amber-900' => $hasPending,
                        'text-slate-900' => ! $hasPending,
                    ])>
                        {{ number_format($stats['pending']) }}
                    </p>
                </div>
                <span @class([
                    'grid size-10 shrink-0 place-items-center rounded-xl',
                    'bg-amber-100 text-amber-700' => $hasPending,
                    'bg-emerald-50 text-emerald-600' => ! $hasPending,
                ])>
                    @if ($hasPending)
                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    @else
                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    @endif
                </span>
            </div>
            <p @class([
                'mt-3 text-xs',
                'text-amber-800/80' => $hasPending,
                'text-slate-500' => ! $hasPending,
            ])>
                {{ $hasPending ? 'Comments waiting for moderator action' : 'No comments stuck in moderation' }}
            </p>
        </div>
    </div>

    <section class="mt-10">
        <div class="mb-4 flex items-end justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold tracking-tight text-slate-900">Commentable models</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    @if (config('comments-admin-panel.commentable_models'))
                        Loaded from <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-700">comments-admin-panel.commentable_models</code>.
                    @else
                        Auto-discovered from <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-700">App\Models</code>.
                    @endif
                </p>
            </div>
            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                {{ count($models) }} {{ Str::plural('model', count($models)) }}
            </span>
        </div>

        @if ($models !== [])
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($models as $model)
                    <div class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-slate-300 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-start gap-3">
                                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-slate-900/5 text-sm font-bold text-slate-700">
                                    {{ Str::upper(Str::substr($model['label'], 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <h3 class="font-semibold text-slate-900">{{ $model['label'] }}</h3>
                                    <p class="mt-0.5 truncate font-mono text-xs text-slate-500" title="{{ $model['class'] }}">{{ $model['class'] }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold tabular-nums text-slate-700">
                                {{ number_format($model['comments_count']) }} {{ Str::plural('comment', $model['comments_count']) }}
                            </span>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2 text-xs font-medium">
                            <span @class([
                                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1',
                                'bg-indigo-50 text-indigo-700' => $model['guest_mode'],
                                'bg-emerald-50 text-emerald-700' => ! $model['guest_mode'],
                            ])>
                                <span @class([
                                    'size-1.5 rounded-full',
                                    'bg-indigo-500' => $model['guest_mode'],
                                    'bg-emerald-500' => ! $model['guest_mode'],
                                ])></span>
                                {{ $model['guest_mode'] ? 'Guest mode' : 'Auth mode' }}
                            </span>
                            <span @class([
                                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1',
                                'bg-amber-50 text-amber-700' => $model['approval_required'],
                                'bg-slate-100 text-slate-600' => ! $model['approval_required'],
                            ])>
                                <span @class([
                                    'size-1.5 rounded-full',
                                    'bg-amber-500' => $model['approval_required'],
                                    'bg-slate-400' => ! $model['approval_required'],
                                ])></span>
                                {{ $model['approval_required'] ? 'Approval required' : 'Auto-publish' }}
                            </span>
                        </div>

                        <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                            <span class="text-xs text-slate-500">Browse records and their comments.</span>
                            <a
                                href="{{ route('admin.models.comments.index', ['name' => $model['key']]) }}"
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-slate-900 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-700"
                            >
                                <span>View comments</span>
                                <svg class="size-3.5 transition-transform group-hover:translate-x-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <span class="mx-auto grid size-11 place-items-center rounded-xl bg-slate-100 text-slate-400">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                    </svg>
                </span>
                <p class="mt-3 text-sm font-medium text-slate-900">No commentable models found</p>
                <p class="mt-1 text-xs text-slate-500">
                    Implement <code class="rounded bg-slate-100 px-1 py-0.5 font-mono">CommentableContract</code> on a model or register it in <code class="rounded bg-slate-100 px-1 py-0.5 font-mono">comments-admin-panel.commentable_models</code>.
                </p>
            </div>
        @endif
    </section>
</x-comments-admin-panel::layouts.admin>
