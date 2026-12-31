<?php

use Illuminate\Support\Facades\Route;
use LakM\CommentsAdminPanel\Http\Controllers\CommentController;
use LakM\CommentsAdminPanel\Http\Controllers\DashboardController;
use LakM\CommentsAdminPanel\Http\Controllers\ModelCommentController;
use LakM\CommentsAdminPanel\Http\Controllers\ReplyController;

$prefix = config('comments-admin-panel.routes.prefix');

Route::middleware([...config('comments-admin-panel.routes.middlewares')])
    ->prefix($prefix)
    ->name('admin.')
    ->group(function () {
        Route::get('comments/dashboard', DashboardController::class)
            ->name('comments.dashboard');

        Route::get('{name}/comments', ModelCommentController::class)
            ->name('models.comments.index');

        Route::get('{modelName}/{id}/comments', [CommentController::class, 'index'])
            ->name('models.comments.show');

        Route::get('{modelName}/{modelId}/comments/{comment}/edit', [CommentController::class, 'edit'])
            ->name('comments.edit');

        Route::put('{modelName}/{modelId}/comments/{comment}', [CommentController::class, 'update'])
            ->name('comments.update');

        Route::delete('{modelName}/{modelId}/comments/{comment}', [CommentController::class, 'destroy'])
            ->name('comments.destroy');

        Route::patch('{modelName}/{modelId}/comments/{comment}/toggle-approval', [CommentController::class, 'toggleApproval'])
            ->name('comments.toggle-approval');

        Route::patch('{modelName}/{modelId}/comments/{comment}/toggle-pin', [CommentController::class, 'togglePin'])
            ->name('comments.toggle-pin');

        Route::get('{modelName}/{modelId}/comments/{comment}/replies', [ReplyController::class, 'index'])
            ->name('comments.replies.index');

        Route::get('{modelName}/{modelId}/comments/{comment}/replies/{reply}/edit', [ReplyController::class, 'edit'])
            ->name('comments.replies.edit')
            ->scopeBindings();

        Route::put('{modelName}/{modelId}/comments/{comment}/replies/{reply}', [ReplyController::class, 'update'])
            ->name('comments.replies.update')
            ->scopeBindings();

        Route::delete('{modelName}/{modelId}/comments/{comment}/replies/{reply}', [ReplyController::class, 'destroy'])
            ->name('comments.replies.destroy')
            ->scopeBindings();

        Route::patch('{modelName}/{modelId}/comments/{comment}/replies/{reply}/toggle-approval', [ReplyController::class, 'toggleApproval'])
            ->name('comments.replies.toggle-approval')
            ->scopeBindings();
    });
