<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use LakM\CommentsAdminPanel\Support\CommentableModels;
use LakM\CommentsAdminPanel\Tests\Fixtures\Models\Blog\Post;

use function Pest\Laravel\get;

beforeEach(function () {
    actAsAuth();

    if (! Schema::hasTable('posts')) {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->timestamps();
        });
    }

    config(['comments-admin-panel.commentable_models' => [Post::class]]);
});

function createPostWithComments(string $title, int $commentsCount, ?Carbon $lastCreatedAt = null): Post
{
    $post = Post::create(['title' => $title]);

    for ($i = 1; $i <= $commentsCount; $i++) {
        $comment = $post->comments()->create([
            'text' => "Comment {$i} on {$title}",
            'approved' => true,
        ]);

        if ($lastCreatedAt !== null) {
            $timestamp = $i === $commentsCount
                ? $lastCreatedAt
                : $lastCreatedAt->copy()->subMinutes($commentsCount - $i);

            $comment->forceFill([
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ])->saveQuietly();
        }
    }

    return $post;
}

it('sorts records by last comment timestamp descending by default and renders local-time elements', function () {
    $noComments = createPostWithComments('No Comments', 0);
    $older = createPostWithComments('Older Comment', 1, Carbon::parse('2026-01-10 08:00:00', 'UTC'));
    $newest = createPostWithComments('Newest Comment', 2, Carbon::parse('2026-05-20 14:30:00', 'UTC'));
    $middle = createPostWithComments('Middle Comment', 1, Carbon::parse('2026-03-15 10:15:00', 'UTC'));

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.index', ['name' => $modelKey]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.model-comments')
        ->assertViewHas('sort', 'last_comment')
        ->assertViewHas('direction', 'desc')
        ->assertSee('aria-sort="descending"', false)
        ->assertSee(route('admin.models.comments.index', ['name' => $modelKey, 'sort' => 'last_comment', 'direction' => 'asc']), false)
        ->assertSee('data-local-time', false)
        ->assertSee('datetime="'.Carbon::parse('2026-05-20 14:30:00', 'UTC')->toIso8601String().'"', false)
        ->assertSee('&mdash;', false);

    $orderedIds = $response->viewData('records')->pluck('id')->all();

    expect($orderedIds)->toBe([
        $newest->id,
        $middle->id,
        $older->id,
        $noComments->id,
    ]);
});

it('sorts records by last comment timestamp ascending when direction=asc', function () {
    $newest = createPostWithComments('Newest Comment', 1, Carbon::parse('2026-05-20 14:30:00', 'UTC'));
    $older = createPostWithComments('Older Comment', 1, Carbon::parse('2026-01-10 08:00:00', 'UTC'));
    $middle = createPostWithComments('Middle Comment', 1, Carbon::parse('2026-03-15 10:15:00', 'UTC'));

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.index', ['name' => $modelKey, 'sort' => 'last_comment', 'direction' => 'asc']))
        ->assertOk()
        ->assertViewHas('sort', 'last_comment')
        ->assertViewHas('direction', 'asc')
        ->assertSee('aria-sort="ascending"', false)
        ->assertSee(route('admin.models.comments.index', ['name' => $modelKey, 'sort' => 'last_comment', 'direction' => 'desc']), false);

    $orderedIds = $response->viewData('records')->pluck('id')->all();

    expect($orderedIds)->toBe([
        $older->id,
        $middle->id,
        $newest->id,
    ]);
});

it('sorts records by comments_count descending when sort=comments_count', function () {
    $zero = createPostWithComments('Zero Comments', 0);
    $five = createPostWithComments('Five Comments', 5);
    $twoFirst = createPostWithComments('Two Comments First', 2);
    $twoSecond = createPostWithComments('Two Comments Second', 2);

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.index', ['name' => $modelKey, 'sort' => 'comments_count']))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.model-comments')
        ->assertViewHas('sort', 'comments_count')
        ->assertViewHas('direction', 'desc')
        ->assertSee('aria-sort="descending"', false)
        ->assertSee(route('admin.models.comments.index', ['name' => $modelKey, 'sort' => 'comments_count', 'direction' => 'asc']), false);

    $orderedIds = $response->viewData('records')->pluck('id')->all();

    expect($orderedIds)->toBe([
        $five->id,
        $twoFirst->id,
        $twoSecond->id,
        $zero->id,
    ]);
});

it('sorts records by comments_count ascending when sort=comments_count and direction=asc', function () {
    $five = createPostWithComments('Five Comments', 5);
    $zero = createPostWithComments('Zero Comments', 0);
    $twoFirst = createPostWithComments('Two Comments First', 2);
    $twoSecond = createPostWithComments('Two Comments Second', 2);

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.index', ['name' => $modelKey, 'sort' => 'comments_count', 'direction' => 'asc']))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.model-comments')
        ->assertViewHas('sort', 'comments_count')
        ->assertViewHas('direction', 'asc')
        ->assertSee('aria-sort="ascending"', false)
        ->assertSee(route('admin.models.comments.index', ['name' => $modelKey, 'sort' => 'comments_count', 'direction' => 'desc']), false);

    $orderedIds = $response->viewData('records')->pluck('id')->all();

    expect($orderedIds)->toBe([
        $zero->id,
        $twoFirst->id,
        $twoSecond->id,
        $five->id,
    ]);
});

it('falls back to descending last_comment order for invalid sort and direction values', function () {
    $older = createPostWithComments('Older Comment', 1, Carbon::parse('2026-01-10 08:00:00', 'UTC'));
    $newest = createPostWithComments('Newest Comment', 1, Carbon::parse('2026-05-20 14:30:00', 'UTC'));

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.index', ['name' => $modelKey, 'sort' => 'unknown', 'direction' => 'invalid']))
        ->assertOk()
        ->assertViewHas('sort', 'last_comment')
        ->assertViewHas('direction', 'desc')
        ->assertSee('aria-sort="descending"', false);

    $orderedIds = $response->viewData('records')->pluck('id')->all();

    expect($orderedIds)->toBe([
        $newest->id,
        $older->id,
    ]);
});

it('uses id ascending as a tiebreaker for identical last comment timestamps', function () {
    $timestamp = Carbon::parse('2026-06-01 12:00:00', 'UTC');
    $first = createPostWithComments('First Post', 1, $timestamp);
    $second = createPostWithComments('Second Post', 1, $timestamp);

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.index', ['name' => $modelKey, 'sort' => 'last_comment', 'direction' => 'desc']))
        ->assertOk()
        ->assertSee('aria-sort="none"', false)
        ->assertSee('Intl.DateTimeFormat', false);

    $orderedIds = $response->viewData('records')->pluck('id')->all();

    expect($orderedIds)->toBe([
        $first->id,
        $second->id,
    ]);
});

it('renders empty state without table when no records exist', function () {
    $modelKey = CommentableModels::keyFor(Post::class);

    get(route('admin.models.comments.index', ['name' => $modelKey, 'sort' => 'last_comment', 'direction' => 'asc']))
        ->assertOk()
        ->assertSee('No posts records yet')
        ->assertDontSee('data-local-time', false);
});
