<?php

namespace LakM\CommentsAdminPanel\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use LakM\Commenter\Models\Comment;
use LakM\Commenter\Models\Reply;
use LakM\Commenter\Purifier;
use LakM\CommentsAdminPanel\Http\Controllers\Concerns\ResolvesAdminRecords;
use LakM\CommentsAdminPanel\Support\CommentableModels;

class ReplyController extends Controller
{
    use ResolvesAdminRecords;

    public function index(Request $request, string $modelName, mixed $modelId, Comment $comment): View
    {
        $record = $this->resolveCommentable($modelName, $modelId);
        $this->ensureCommentBelongsTo($comment, $record);

        $sort = match ($request->query('sort')) {
            'reactions', 'created_at' => $request->query('sort'),
            default => 'created_at',
        };
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        $query = $comment->replies()
            ->with('commenter')
            ->withCount('reactions');

        if ($sort === 'reactions') {
            $query->orderBy('reactions_count', $direction)->orderBy('id');
        } else {
            $query->orderBy('created_at', $direction)->orderBy('id');
        }

        $perPage = max(1, (int) config('comments-admin-panel.per_page', 15));

        return view('comments-admin-panel::admin.replies.index', [
            'modelKey' => $modelName,
            'modelLabel' => CommentableModels::labelFor($record::class),
            'record' => $record,
            'comment' => $comment,
            'replies' => $query->paginate($perPage)->withQueryString(),
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function edit(string $modelName, mixed $modelId, Comment $comment, Reply $reply): View
    {
        $record = $this->resolveCommentable($modelName, $modelId);
        $this->ensureCommentBelongsTo($comment, $record);
        $this->ensureReplyBelongsTo($reply, $comment);

        return view('comments-admin-panel::admin.replies.edit', [
            'modelKey' => $modelName,
            'modelLabel' => CommentableModels::labelFor($record::class),
            'record' => $record,
            'comment' => $comment,
            'reply' => $reply,
        ]);
    }

    public function update(Request $request, string $modelName, mixed $modelId, Comment $comment, Reply $reply): RedirectResponse
    {
        $record = $this->resolveCommentable($modelName, $modelId);
        $this->ensureCommentBelongsTo($comment, $record);
        $this->ensureReplyBelongsTo($reply, $comment);

        $validated = $request->validate([
            'text' => ['required', 'string', 'max:65535'],
            'approved' => ['sometimes', 'boolean'],
        ]);

        $text = Purifier::clean($validated['text']);

        $reply->update([
            'text' => is_string($text) ? $text : $validated['text'],
            'approved' => $request->boolean('approved'),
        ]);

        return redirect()
            ->route('admin.comments.replies.index', [
                'modelName' => $modelName,
                'modelId' => $record->getKey(),
                'comment' => $comment->getKey(),
            ])
            ->with('status', 'Reply updated successfully.');
    }

    public function destroy(string $modelName, mixed $modelId, Comment $comment, Reply $reply): RedirectResponse
    {
        $record = $this->resolveCommentable($modelName, $modelId);
        $this->ensureCommentBelongsTo($comment, $record);
        $this->ensureReplyBelongsTo($reply, $comment);

        $reply->delete();

        return redirect()
            ->route('admin.comments.replies.index', [
                'modelName' => $modelName,
                'modelId' => $record->getKey(),
                'comment' => $comment->getKey(),
            ])
            ->with('status', 'Reply deleted successfully.');
    }

    public function toggleApproval(string $modelName, mixed $modelId, Comment $comment, Reply $reply): RedirectResponse
    {
        $record = $this->resolveCommentable($modelName, $modelId);
        $this->ensureCommentBelongsTo($comment, $record);
        $this->ensureReplyBelongsTo($reply, $comment);

        $reply->approved = ! $reply->approved;
        $reply->save();

        return back()->with('status', $reply->approved ? 'Reply approved.' : 'Reply unapproved.');
    }
}
