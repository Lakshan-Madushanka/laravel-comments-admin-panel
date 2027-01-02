<?php

namespace LakM\CommentsAdminPanel\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use LakM\Commenter\Models\Comment;
use LakM\Commenter\Purifier;
use LakM\CommentsAdminPanel\Http\Controllers\Concerns\ResolvesAdminRecords;
use LakM\CommentsAdminPanel\Support\CommentableModels;

class CommentController extends Controller
{
    use ResolvesAdminRecords;

    public function index(Request $request, string $modelName, mixed $id): View
    {
        $record = $this->resolveCommentable($modelName, $id);
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');
        $sort = match ($request->query('sort')) {
            'replies', 'reactions', 'created_at' => $request->query('sort'),
            default => 'created_at',
        };
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        $query = $record->comments()
            ->with('commenter')
            ->withCount(['replies', 'reactions']);

        if ($sort === 'replies') {
            $query->orderBy('replies_count', $direction)->orderBy('id');
        } elseif ($sort === 'reactions') {
            $query->orderBy('reactions_count', $direction)->orderBy('id');
        } else {
            $query->orderBy('created_at', $direction)->orderBy('id');
        }

        if ($search !== '') {
            $query->where('text', 'like', '%' . $search . '%');
        }

        if ($status === 'approved') {
            $query->where('approved', true);
        } elseif ($status === 'pending') {
            $query->where('approved', false);
        } elseif ($status === 'pinned') {
            $query->where('is_pinned', true);
        }

        $perPage = max(1, (int) config('comments-admin-panel.per_page', 15));

        return view('comments-admin-panel::admin.comments.index', [
            'modelKey' => $modelName,
            'modelLabel' => CommentableModels::labelFor($record::class),
            'record' => $record,
            'comments' => $query->paginate($perPage)->withQueryString(),
            'search' => $search,
            'status' => $status,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function edit(string $modelName, mixed $modelId, Comment $comment): View
    {
        $record = $this->resolveCommentable($modelName, $modelId);
        $this->ensureCommentBelongsTo($comment, $record);

        return view('comments-admin-panel::admin.comments.edit', [
            'modelKey' => $modelName,
            'modelLabel' => CommentableModels::labelFor($record::class),
            'record' => $record,
            'comment' => $comment,
        ]);
    }

    public function update(Request $request, string $modelName, mixed $modelId, Comment $comment): RedirectResponse
    {
        $record = $this->resolveCommentable($modelName, $modelId);
        $this->ensureCommentBelongsTo($comment, $record);

        $validated = $request->validate([
            'text' => ['required', 'string', 'max:65535'],
            'approved' => ['sometimes', 'boolean'],
        ]);

        $text = Purifier::clean($validated['text']);

        $comment->update([
            'text' => is_string($text) ? $text : $validated['text'],
            'approved' => $request->boolean('approved'),
        ]);

        return redirect()
            ->route('admin.models.comments.show', ['modelName' => $modelName, 'id' => $record->getKey()])
            ->with('status', 'Comment updated successfully.');
    }

    public function destroy(string $modelName, mixed $modelId, Comment $comment): RedirectResponse
    {
        $record = $this->resolveCommentable($modelName, $modelId);
        $this->ensureCommentBelongsTo($comment, $record);

        $comment->delete();

        return redirect()
            ->route('admin.models.comments.show', ['modelName' => $modelName, 'id' => $record->getKey()])
            ->with('status', 'Comment deleted successfully.');
    }

    public function toggleApproval(string $modelName, mixed $modelId, Comment $comment): RedirectResponse
    {
        $record = $this->resolveCommentable($modelName, $modelId);
        $this->ensureCommentBelongsTo($comment, $record);

        $comment->approved = !$comment->approved;
        $comment->save();

        return back()->with('status', $comment->approved ? 'Comment approved.' : 'Comment unapproved.');
    }

    public function togglePin(string $modelName, mixed $modelId, Comment $comment): RedirectResponse
    {
        $record = $this->resolveCommentable($modelName, $modelId);
        $this->ensureCommentBelongsTo($comment, $record);

        $pinning = !$comment->is_pinned;

        if ($pinning) {
            $record->comments()->update(['is_pinned' => false]);
        }

        $comment->is_pinned = $pinning;
        $comment->save();

        return back()->with('status', $pinning ? 'Comment pinned.' : 'Comment unpinned.');
    }
}
