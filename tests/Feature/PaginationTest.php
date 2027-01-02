<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use LakM\Commenter\Models\Comment;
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

it('paginates model records table with default per_page and preserves query string', function () {
    foreach (range(1, 18) as $index) {
        Post::create(['title' => "Post {$index}"]);
    }

    $modelKey = CommentableModels::keyFor(Post::class);

    $firstPage = get(route('admin.models.comments.index', [
        'name' => $modelKey,
        'sort' => 'comments_count',
        'direction' => 'asc',
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.model-comments')
        ->assertSee('Pagination Navigation', false)
        ->assertSee('18 records', false)
        ->assertSee('sort=comments_count', false)
        ->assertSee('direction=asc', false)
        ->assertSee('page=2', false);

    $records = $firstPage->viewData('records');
    expect($records)->toBeInstanceOf(LengthAwarePaginator::class)
        ->and($records->count())->toBe(15)
        ->and($records->total())->toBe(18);

    $secondPage = get(route('admin.models.comments.index', [
        'name' => $modelKey,
        'sort' => 'comments_count',
        'direction' => 'asc',
        'page' => 2,
    ]))->assertOk();

    expect($secondPage->viewData('records')->count())->toBe(3)
        ->and($secondPage->viewData('records')->currentPage())->toBe(2);
});

it('paginates comments table respecting config per_page and preserving filters and sort', function () {
    config(['comments-admin-panel.per_page' => 5]);

    $post = Post::create(['title' => 'Sample Post']);
    foreach (range(1, 12) as $index) {
        $post->comments()->create([
            'text' => "Matching comment {$index}",
            'approved' => true,
        ]);
    }

    $modelKey = CommentableModels::keyFor(Post::class);

    $firstPage = get(route('admin.models.comments.show', [
        'modelName' => $modelKey,
        'id' => $post->getKey(),
        'q' => 'Matching',
        'status' => 'approved',
        'sort' => 'replies',
        'direction' => 'asc',
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.comments.index')
        ->assertSee('Pagination Navigation', false)
        ->assertSee('12 results', false)
        ->assertSee('q=Matching', false)
        ->assertSee('status=approved', false)
        ->assertSee('sort=replies', false)
        ->assertSee('page=2', false);

    $comments = $firstPage->viewData('comments');
    expect($comments)->toBeInstanceOf(LengthAwarePaginator::class)
        ->and($comments->count())->toBe(5)
        ->and($comments->total())->toBe(12)
        ->and($comments->lastPage())->toBe(3);

    $lastPage = get(route('admin.models.comments.show', [
        'modelName' => $modelKey,
        'id' => $post->getKey(),
        'q' => 'Matching',
        'status' => 'approved',
        'sort' => 'replies',
        'direction' => 'asc',
        'page' => 3,
    ]))->assertOk();

    expect($lastPage->viewData('comments')->count())->toBe(2)
        ->and($lastPage->viewData('comments')->currentPage())->toBe(3);
});

it('paginates replies table respecting config per_page and preserving sort', function () {
    config(['comments-admin-panel.per_page' => 4]);

    $post = Post::create(['title' => 'Sample Post']);
    $comment = $post->comments()->create([
        'text' => 'Parent comment',
        'approved' => true,
    ]);

    foreach (range(1, 9) as $index) {
        $comment->replies()->create([
            'text' => "Reply {$index}",
            'approved' => true,
        ]);
    }

    $modelKey = CommentableModels::keyFor(Post::class);

    $firstPage = get(route('admin.comments.replies.index', [
        'modelName' => $modelKey,
        'modelId' => $post->getKey(),
        'comment' => $comment->getKey(),
        'sort' => 'reactions',
        'direction' => 'asc',
    ]))
        ->assertOk()
        ->assertViewIs('comments-admin-panel::admin.replies.index')
        ->assertSee('Pagination Navigation', false)
        ->assertSee('sort=reactions', false)
        ->assertSee('direction=asc', false)
        ->assertSee('page=2', false);

    $replies = $firstPage->viewData('replies');
    expect($replies)->toBeInstanceOf(LengthAwarePaginator::class)
        ->and($replies->count())->toBe(4)
        ->and($replies->total())->toBe(9)
        ->and($replies->lastPage())->toBe(3);

    $lastPage = get(route('admin.comments.replies.index', [
        'modelName' => $modelKey,
        'modelId' => $post->getKey(),
        'comment' => $comment->getKey(),
        'sort' => 'reactions',
        'direction' => 'asc',
        'page' => 3,
    ]))->assertOk();

    expect($lastPage->viewData('replies')->count())->toBe(1)
        ->and($lastPage->viewData('replies')->currentPage())->toBe(3);
});

it('falls back to 1 when per_page config is invalid or zero', function () {
    config(['comments-admin-panel.per_page' => 0]);

    Post::create(['title' => 'First Post']);
    Post::create(['title' => 'Second Post']);

    $modelKey = CommentableModels::keyFor(Post::class);

    $response = get(route('admin.models.comments.index', ['name' => $modelKey]))
        ->assertOk();

    expect($response->viewData('records')->perPage())->toBe(1)
        ->and($response->viewData('records')->total())->toBe(2);
});

it('truncates page numbers with ellipses while showing at least 6 pages on desktop', function () {
    config(['comments-admin-panel.per_page' => 1]);

    foreach (range(1, 100) as $index) {
        Post::create(['title' => "Post {$index}"]);
    }

    $modelKey = CommentableModels::keyFor(Post::class);

    get(route('admin.models.comments.index', ['name' => $modelKey, 'page' => 50]))
        ->assertOk()
        ->assertSee('Page')
        ->assertSee('50')
        ->assertSee('aria-label="Go to page 1"', false)
        ->assertSee('aria-label="Go to page 48"', false)
        ->assertSee('aria-label="Go to page 49"', false)
        ->assertSee('aria-label="Go to page 51"', false)
        ->assertSee('aria-label="Go to page 52"', false)
        ->assertSee('aria-label="Go to page 100"', false)
        ->assertSee('&hellip;', false)
        ->assertDontSee('aria-label="Go to page 2"', false)
        ->assertDontSee('aria-label="Go to page 25"', false)
        ->assertDontSee('aria-label="Go to page 75"', false)
        ->assertDontSee('aria-label="Go to page 99"', false);

    get(route('admin.models.comments.index', ['name' => $modelKey, 'page' => 1]))
        ->assertOk()
        ->assertSee('aria-label="Go to page 2"', false)
        ->assertSee('aria-label="Go to page 3"', false)
        ->assertSee('aria-label="Go to page 4"', false)
        ->assertSee('aria-label="Go to page 5"', false)
        ->assertSee('aria-label="Go to page 100"', false)
        ->assertDontSee('aria-label="Go to page 6"', false);
});
