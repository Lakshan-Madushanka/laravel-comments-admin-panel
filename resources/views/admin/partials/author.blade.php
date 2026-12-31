@php
    $commenter = $message->commenter;
    $isGuest = $message->commenter_type === \LakM\Commenter\Models\Guest::class;
    $authorName = $commenter?->name ?: config('commenter.replace_null_name', '?');
    $isAdmin = ! $isGuest && $commenter && method_exists($commenter, 'canAccessAdminPanel') && $commenter->canAccessAdminPanel();
@endphp

<div class="leading-tight">
    <div class="font-medium text-slate-800">{{ $authorName }}</div>
    <div class="mt-0.5 text-xs text-slate-500">
        {{ $isGuest ? 'Guest' : 'Member' }}
        @if ($isAdmin)
            <span class="ms-1 rounded bg-amber-100 px-1.5 py-0.5 font-semibold text-amber-800">Admin</span>
        @endif
    </div>
</div>
