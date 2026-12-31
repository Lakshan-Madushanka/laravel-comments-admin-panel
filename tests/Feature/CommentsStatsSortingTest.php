<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use LakM\Commenter\Models\Comment;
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

    if (! Schema::hasColumn('comments', 'is_pinned')) {
        Schema::table('comments', function (Blueprint $table) {
            $table->boolean('is_pinned')->default(false)->index();
        });
    }

    config(['comments-admin-panel.commentable_models' => [Post::class]]);
});

function createCommentWithStats(Post $post, User $owner, string $text, int $repliesCount, int $reactionsCount, bool $approved = true): Comment
{
    /** @var Comment $comment */
    $comment = $post->comments()->create([
        'text' => $text,
        'approved' => $approved,
    ]);

    for ($i = 1; $i <= $repliesCount; $i++) {
        $comment->replies()->create([
            'text' => "Reply {$i} on {$text}",
            'approved' => true,
        ]);
    }

    for ($i = 1; $i <= $reactionsCount; $i++) {
        $comment->reactions()->create([
            'owner_type' => $owner::class,
            'owner_id' => $owner->getKey(),
            'type' => 'like',
        ]);
    }

    return $comment;
}

it('sorts comments by replies_count descending when sort=replies', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $zero = createCommentWithStats($post, $this->user, 'Zero Replies', 0, 0);
    $five = createCommentWithStats($post, $this->user, 'Five Replies', 5, 0);
    $twoFirst = createCommentWithStats($post, $this->user, 'Two Replies First', 2, 0);
    $twoSecond = createCommentWithStats($post, $this->user, 'Two Replies Second', 2, 0);

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.show', [
        'modelName' => $modelKey,
        'id' => $post->getKey(),
        'sort' => 'replies',
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.comments.index')
        ->assertViewHas('sort', 'replies')
        ->assertViewHas('direction', 'desc')
        ->assertSee('aria-sort="descending"', false)
        ->assertSee(route('admin.models.comments.show', [
            'modelName' => $modelKey,
            'id' => $post->getKey(),
            'sort' => 'replies',
            'direction' => 'asc',
        ]), false);

    $orderedIds = $response->viewData('comments')->pluck('id')->all();

    expect($orderedIds)->toBe([
        $five->id,
        $twoFirst->id,
        $twoSecond->id,
        $zero->id,
    ]);
});

it('sorts comments by replies_count ascending when sort=replies and direction=asc', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $five = createCommentWithStats($post, $this->user, 'Five Replies', 5, 0);
    $zero = createCommentWithStats($post, $this->user, 'Zero Replies', 0, 0);
    $twoFirst = createCommentWithStats($post, $this->user, 'Two Replies First', 2, 0);
    $twoSecond = createCommentWithStats($post, $this->user, 'Two Replies Second', 2, 0);

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.show', [
        'modelName' => $modelKey,
        'id' => $post->getKey(),
        'sort' => 'replies',
        'direction' => 'asc',
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.comments.index')
        ->assertViewHas('sort', 'replies')
        ->assertViewHas('direction', 'asc')
        ->assertSee('aria-sort="ascending"', false)
        ->assertSee(route('admin.models.comments.show', [
            'modelName' => $modelKey,
            'id' => $post->getKey(),
            'sort' => 'replies',
            'direction' => 'desc',
        ]), false);

    $orderedIds = $response->viewData('comments')->pluck('id')->all();

    expect($orderedIds)->toBe([
        $zero->id,
        $twoFirst->id,
        $twoSecond->id,
        $five->id,
    ]);
});

it('sorts comments by reactions_count descending when sort=reactions', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $zero = createCommentWithStats($post, $this->user, 'Zero Reactions', 0, 0);
    $four = createCommentWithStats($post, $this->user, 'Four Reactions', 0, 4);
    $oneFirst = createCommentWithStats($post, $this->user, 'One Reaction First', 0, 1);
    $oneSecond = createCommentWithStats($post, $this->user, 'One Reaction Second', 0, 1);

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.show', [
        'modelName' => $modelKey,
        'id' => $post->getKey(),
        'sort' => 'reactions',
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.comments.index')
        ->assertViewHas('sort', 'reactions')
        ->assertViewHas('direction', 'desc')
        ->assertSee('aria-sort="descending"', false)
        ->assertSee(route('admin.models.comments.show', [
            'modelName' => $modelKey,
            'id' => $post->getKey(),
            'sort' => 'reactions',
            'direction' => 'asc',
        ]), false);

    $orderedIds = $response->viewData('comments')->pluck('id')->all();

    expect($orderedIds)->toBe([
        $four->id,
        $oneFirst->id,
        $oneSecond->id,
        $zero->id,
    ]);
});

it('sorts comments by reactions_count ascending when sort=reactions and direction=asc', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $four = createCommentWithStats($post, $this->user, 'Four Reactions', 0, 4);
    $zero = createCommentWithStats($post, $this->user, 'Zero Reactions', 0, 0);
    $oneFirst = createCommentWithStats($post, $this->user, 'One Reaction First', 0, 1);
    $oneSecond = createCommentWithStats($post, $this->user, 'One Reaction Second', 0, 1);

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.show', [
        'modelName' => $modelKey,
        'id' => $post->getKey(),
        'sort' => 'reactions',
        'direction' => 'asc',
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.comments.index')
        ->assertViewHas('sort', 'reactions')
        ->assertViewHas('direction', 'asc')
        ->assertSee('aria-sort="ascending"', false)
        ->assertSee(route('admin.models.comments.show', [
            'modelName' => $modelKey,
            'id' => $post->getKey(),
            'sort' => 'reactions',
            'direction' => 'desc',
        ]), false);

    $orderedIds = $response->viewData('comments')->pluck('id')->all();

    expect($orderedIds)->toBe([
        $zero->id,
        $oneFirst->id,
        $oneSecond->id,
        $four->id,
    ]);
});

it('sorts comments by created_at descending by default', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $oldest = createCommentWithStats($post, $this->user, 'Oldest', 0, 0);
    $oldest->forceFill(['created_at' => now()->subDays(3)])->save();
    $newest = createCommentWithStats($post, $this->user, 'Newest', 0, 0);
    $newest->forceFill(['created_at' => now()->subDay()])->save();
    $middle = createCommentWithStats($post, $this->user, 'Middle', 0, 0);
    $middle->forceFill(['created_at' => now()->subDays(2)])->save();

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.show', [
        'modelName' => $modelKey,
        'id' => $post->getKey(),
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.comments.index')
        ->assertViewHas('sort', 'created_at')
        ->assertViewHas('direction', 'desc')
        ->assertSee('aria-sort="descending"', false)
        ->assertSee(route('admin.models.comments.show', [
            'modelName' => $modelKey,
            'id' => $post->getKey(),
            'sort' => 'created_at',
            'direction' => 'asc',
        ]), false);

    expect($response->viewData('comments')->pluck('id')->all())->toBe([
        $newest->id,
        $middle->id,
        $oldest->id,
    ]);
});

it('sorts comments by created_at ascending when sort=created_at and direction=asc', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $newest = createCommentWithStats($post, $this->user, 'Newest', 0, 0);
    $newest->forceFill(['created_at' => now()->subDay()])->save();
    $oldest = createCommentWithStats($post, $this->user, 'Oldest', 0, 0);
    $oldest->forceFill(['created_at' => now()->subDays(3)])->save();
    $middle = createCommentWithStats($post, $this->user, 'Middle', 0, 0);
    $middle->forceFill(['created_at' => now()->subDays(2)])->save();

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.show', [
        'modelName' => $modelKey,
        'id' => $post->getKey(),
        'sort' => 'created_at',
        'direction' => 'asc',
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.comments.index')
        ->assertViewHas('sort', 'created_at')
        ->assertViewHas('direction', 'asc')
        ->assertSee('aria-sort="ascending"', false)
        ->assertSee(route('admin.models.comments.show', [
            'modelName' => $modelKey,
            'id' => $post->getKey(),
            'sort' => 'created_at',
            'direction' => 'desc',
        ]), false);

    expect($response->viewData('comments')->pluck('id')->all())->toBe([
        $oldest->id,
        $middle->id,
        $newest->id,
    ]);
});

it('falls back to created_at desc for invalid sort and desc for invalid direction', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $low = createCommentWithStats($post, $this->user, 'Low Replies', 1, 0);
    $low->forceFill(['created_at' => now()->subDays(2)])->save();
    $high = createCommentWithStats($post, $this->user, 'High Replies', 3, 0);
    $high->forceFill(['created_at' => now()->subDay()])->save();

    $modelKey = CommentableModels::keyFor(Post::class);

    get(route('admin.models.comments.show', [
        'modelName' => $modelKey,
        'id' => $post->getKey(),
        'sort' => 'invalid',
    ]))
        ->assertOk()
        ->assertViewHas('sort', 'created_at')
        ->assertViewHas('direction', 'desc')
        ->assertSee('aria-sort="descending"', false);

    $response = get(route('admin.models.comments.show', [
        'modelName' => $modelKey,
        'id' => $post->getKey(),
        'sort' => 'replies',
        'direction' => 'invalid',
    ]))
        ->assertOk()
        ->assertViewHas('sort', 'replies')
        ->assertViewHas('direction', 'desc')
        ->assertSee('aria-sort="descending"', false);

    expect($response->viewData('comments')->pluck('id')->all())->toBe([
        $high->id,
        $low->id,
    ]);
});

it('preserves search and status filters when sorting comments', function () {
    $post = Post::create(['title' => 'Sample Post']);
    $lowApproved = createCommentWithStats($post, $this->user, 'Match one', 1, 0, true);
    $highApproved = createCommentWithStats($post, $this->user, 'Match two', 4, 0, true);
    createCommentWithStats($post, $this->user, 'Match pending', 10, 0, false);
    createCommentWithStats($post, $this->user, 'Other comment', 8, 0, true);

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.show', [
        'modelName' => $modelKey,
        'id' => $post->getKey(),
        'q' => 'Match',
        'status' => 'approved',
        'sort' => 'replies',
        'direction' => 'desc',
    ]))
        ->assertOk()
        ->assertSee('<input type="hidden" name="sort" value="replies">', false)
        ->assertSee('<input type="hidden" name="direction" value="desc">', false)
        ->assertSee(route('admin.models.comments.show', [
            'modelName' => $modelKey,
            'id' => $post->getKey(),
            'q' => 'Match',
            'status' => 'approved',
            'sort' => 'replies',
            'direction' => 'asc',
        ]), false);

    expect($response->viewData('comments')->pluck('id')->all())->toBe([
        $highApproved->id,
        $lowApproved->id,
    ]);
});
