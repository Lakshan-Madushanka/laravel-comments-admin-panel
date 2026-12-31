<?php

namespace LakM\CommentsAdminPanel\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;
use LakM\CommentsAdminPanel\Support\CommentableModels;

class ModelCommentController extends Controller
{
    public function __invoke(string $name): View
    {
        $class = CommentableModels::resolveClass($name);

        $records = $class::query()
            ->withCount('comments')
            ->orderByDesc('comments_count')
            ->orderBy('id')
            ->get();

        return view('comments-admin-panel::admin.model-comments', [
            'modelKey' => $name,
            'modelLabel' => CommentableModels::labelFor($class),
            'modelClass' => $class,
            'records' => $records,
        ]);
    }
}
