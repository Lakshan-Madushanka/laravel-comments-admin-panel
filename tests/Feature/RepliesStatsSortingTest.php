<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use LakM\Commenter\Models\Comment;
use LakM\Commenter\Models\Reply;
use LakM\CommentsAdminPanel\Support\CommentableModels;
use LakM\CommentsAdminPanel\Tests\Fixtures\Models\Blog\Post;
use LakM\CommentsAdminPanel\Tests\Fixtures\Models\User;

use function Pest\Laravel\get;

beforeEach(function () {
    $this->user = actAsAuth();

    if (! Schema::hasTable('posts')) {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->timestamps();
        });
    }

    if (! Schema::hasTable('reactions')) {
        Schema::create('reactions', function (Blueprint $table) {
            $table->id();
            $table->morphs('owner');
            $table->foreignIdFor(Comment::class);
            $table->string('type');
            $table->timestamps();
        });
    }

    config(['comments-admin-panel.commentable_models' => [Post::class]]);
});

function createReplyWithReactions(Comment $comment, User $owner, string $text, int $reactionsCount): Reply
{
    /** @var Reply $reply */
    $reply = $comment->replies()->create([
        'text' => $text,
        'approved' => true,
    ]);

    for ($i = 1; $i <= $reactionsCount; $i++) {
        $reply->reactions()->create([
            'owner_type' => $owner::class,
            'owner_id' => $owner->getKey(),
            'type' => 'like',
        ]);
    }

    return $reply;
}

it('sorts replies by reactions_count descending when sort=reactions', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $comment = $post->comments()->create(['text' => 'Parent comment', 'approved' => true]);

    $zero = createReplyWithReactions($comment, $this->user, 'Zero Reactions', 0);
    $five = createReplyWithReactions($comment, $this->user, 'Five Reactions', 5);
    $twoFirst = createReplyWithReactions($comment, $this->user, 'Two Reactions First', 2);
    $twoSecond = createReplyWithReactions($comment, $this->user, 'Two Reactions Second', 2);

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.comments.replies.index', [
        'modelName' => $modelKey,
        'modelId' => $post->getKey(),
        'comment' => $comment->getKey(),
        'sort' => 'reactions',
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.replies.index')
        ->assertViewHas('sort', 'reactions')
        ->assertViewHas('direction', 'desc')
        ->assertSee('aria-sort="descending"', false)
        ->assertSee(route('admin.comments.replies.index', [
            'modelName' => $modelKey,
            'modelId' => $post->getKey(),
            'comment' => $comment->getKey(),
            'sort' => 'reactions',
            'direction' => 'asc',
        ]), false);

    $orderedIds = $response->viewData('replies')->pluck('id')->all();

    expect($orderedIds)->toBe([
        $five->id,
        $twoFirst->id,
        $twoSecond->id,
        $zero->id,
    ]);
});

it('sorts replies by reactions_count ascending when sort=reactions and direction=asc', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $comment = $post->comments()->create(['text' => 'Parent comment', 'approved' => true]);

    $five = createReplyWithReactions($comment, $this->user, 'Five Reactions', 5);
    $zero = createReplyWithReactions($comment, $this->user, 'Zero Reactions', 0);
    $twoFirst = createReplyWithReactions($comment, $this->user, 'Two Reactions First', 2);
    $twoSecond = createReplyWithReactions($comment, $this->user, 'Two Reactions Second', 2);

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.comments.replies.index', [
        'modelName' => $modelKey,
        'modelId' => $post->getKey(),
        'comment' => $comment->getKey(),
        'sort' => 'reactions',
        'direction' => 'asc',
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.replies.index')
        ->assertViewHas('sort', 'reactions')
        ->assertViewHas('direction', 'asc')
        ->assertSee('aria-sort="ascending"', false)
        ->assertSee(route('admin.comments.replies.index', [
            'modelName' => $modelKey,
            'modelId' => $post->getKey(),
            'comment' => $comment->getKey(),
            'sort' => 'reactions',
            'direction' => 'desc',
        ]), false);

    $orderedIds = $response->viewData('replies')->pluck('id')->all();

    expect($orderedIds)->toBe([
        $zero->id,
        $twoFirst->id,
        $twoSecond->id,
        $five->id,
    ]);
});

it('sorts replies by created_at descending by default', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $comment = $post->comments()->create(['text' => 'Parent comment', 'approved' => true]);

    $oldest = createReplyWithReactions($comment, $this->user, 'Oldest', 0);
    $oldest->forceFill(['created_at' => now()->subDays(3)])->save();
    $newest = createReplyWithReactions($comment, $this->user, 'Newest', 0);
    $newest->forceFill(['created_at' => now()->subDay()])->save();
    $middle = createReplyWithReactions($comment, $this->user, 'Middle', 0);
    $middle->forceFill(['created_at' => now()->subDays(2)])->save();

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.comments.replies.index', [
        'modelName' => $modelKey,
        'modelId' => $post->getKey(),
        'comment' => $comment->getKey(),
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.replies.index')
        ->assertViewHas('sort', 'created_at')
        ->assertViewHas('direction', 'desc')
        ->assertSee('aria-sort="descending"', false)
        ->assertSee(route('admin.comments.replies.index', [
            'modelName' => $modelKey,
            'modelId' => $post->getKey(),
            'comment' => $comment->getKey(),
            'sort' => 'created_at',
            'direction' => 'asc',
        ]), false);

    expect($response->viewData('replies')->pluck('id')->all())->toBe([
        $newest->id,
        $middle->id,
        $oldest->id,
    ]);
});

it('sorts replies by created_at ascending when sort=created_at and direction=asc', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $comment = $post->comments()->create(['text' => 'Parent comment', 'approved' => true]);

    $newest = createReplyWithReactions($comment, $this->user, 'Newest', 0);
    $newest->forceFill(['created_at' => now()->subDay()])->save();
    $oldest = createReplyWithReactions($comment, $this->user, 'Oldest', 0);
    $oldest->forceFill(['created_at' => now()->subDays(3)])->save();
    $middle = createReplyWithReactions($comment, $this->user, 'Middle', 0);
    $middle->forceFill(['created_at' => now()->subDays(2)])->save();

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.comments.replies.index', [
        'modelName' => $modelKey,
        'modelId' => $post->getKey(),
        'comment' => $comment->getKey(),
        'sort' => 'created_at',
        'direction' => 'asc',
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.replies.index')
        ->assertViewHas('sort', 'created_at')
        ->assertViewHas('direction', 'asc')
        ->assertSee('aria-sort="ascending"', false)
        ->assertSee(route('admin.comments.replies.index', [
            'modelName' => $modelKey,
            'modelId' => $post->getKey(),
            'comment' => $comment->getKey(),
            'sort' => 'created_at',
            'direction' => 'desc',
        ]), false);

    expect($response->viewData('replies')->pluck('id')->all())->toBe([
        $oldest->id,
        $middle->id,
        $newest->id,
    ]);
});

it('falls back to created_at desc for invalid sort and desc for invalid direction on replies', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $comment = $post->comments()->create(['text' => 'Parent comment', 'approved' => true]);

    $low = createReplyWithReactions($comment, $this->user, 'Low Reactions', 1);
    $low->forceFill(['created_at' => now()->subDays(2)])->save();
    $high = createReplyWithReactions($comment, $this->user, 'High Reactions', 3);
    $high->forceFill(['created_at' => now()->subDay()])->save();

    $modelKey = CommentableModels::keyFor(Post::class);

    get(route('admin.comments.replies.index', [
        'modelName' => $modelKey,
        'modelId' => $post->getKey(),
        'comment' => $comment->getKey(),
        'sort' => 'invalid',
    ]))
        ->assertOk()
        ->assertViewHas('sort', 'created_at')
        ->assertViewHas('direction', 'desc')
        ->assertSee('aria-sort="descending"', false);

    $response = get(route('admin.comments.replies.index', [
        'modelName' => $modelKey,
        'modelId' => $post->getKey(),
        'comment' => $comment->getKey(),
        'sort' => 'reactions',
        'direction' => 'invalid',
    ]))
        ->assertOk()
        ->assertViewHas('sort', 'reactions')
        ->assertViewHas('direction', 'desc')
        ->assertSee('aria-sort="descending"', false);

    expect($response->viewData('replies')->pluck('id')->all())->toBe([
        $high->id,
        $low->id,
    ]);
});
