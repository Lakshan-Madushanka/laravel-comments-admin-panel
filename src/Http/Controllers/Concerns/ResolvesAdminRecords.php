<?php

namespace LakM\CommentsAdminPanel\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Model;
use LakM\Commenter\Contracts\CommentableContract;
use LakM\Commenter\Models\Comment;
use LakM\Commenter\Models\Reply;
use LakM\CommentsAdminPanel\Support\CommentableModels;

trait ResolvesAdminRecords
{
    /**
     * @return Model&CommentableContract
     */
    protected function resolveCommentable(string $modelKey, mixed $id): Model
    {
        $class = CommentableModels::resolveClass($modelKey);
        $record = $class::query()->find($id);

        if (! $record instanceof Model) {
            abort(404);
        }

        return $record;
    }

    protected function ensureCommentBelongsTo(Comment $comment, Model $record): void
    {
        abort_unless(
            $comment->commentable_type === $record->getMorphClass()
                && (string) $comment->commentable_id === (string) $record->getKey(),
            404
        );
    }

    protected function ensureReplyBelongsTo(Reply $reply, Comment $comment): void
    {
        abort_unless(
            $reply->reply_type === $comment->getMorphClass()
                && (string) $reply->reply_id === (string) $comment->getKey(),
            404
        );
    }
}
