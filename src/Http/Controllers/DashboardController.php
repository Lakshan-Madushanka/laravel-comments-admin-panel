<?php

namespace LakM\CommentsAdminPanel\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;
use LakM\Commenter\ModelResolver;
use LakM\CommentsAdminPanel\Repository;
use LakM\CommentsAdminPanel\Support\CommentableModels;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $models = [];

        foreach (CommentableModels::all() as $key => $class) {
            $instance = CommentableModels::resolve($key);

            $models[] = [
                'key' => $key,
                'label' => CommentableModels::labelFor($class),
                'class' => $class,
                'comments_count' => Repository::commentsCountOf($instance),
                'guest_mode' => $instance->guestModeEnabled(),
                'approval_required' => $instance->approvalRequired(),
            ];
        }

        $stats = [
            'comments' => ModelResolver::commentQuery()->whereNotNull('commentable_type')->count(),
            'replies' => ModelResolver::replyQuery()->whereNotNull('reply_type')->count(),
            'pending' => ModelResolver::commentQuery()
                ->whereNotNull('commentable_type')
                ->where('approved', false)
                ->count(),
        ];

        return view('comments-admin-panel::admin.dashboard', [
            'models' => $models,
            'stats' => $stats,
        ]);
    }
}
