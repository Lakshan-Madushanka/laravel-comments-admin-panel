<?php

namespace LakM\CommentsAdminPanel\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use LakM\CommentsAdminPanel\Support\CommentableModels;

class ModelCommentController extends Controller
{
    public function __invoke(Request $request, string $name): View
    {
        $class = CommentableModels::resolveClass($name);
        $sort = $request->query('sort') === 'comments_count' ? 'comments_count' : 'last_comment';
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        $sortColumn = match ($sort) {
            'comments_count' => 'comments_count',
            default => 'comments_max_created_at',
        };

        $perPage = max(1, (int) config('comments-admin-panel.per_page', 15));

        $records = $class::query()
            ->withCount('comments')
            ->withMax('comments', 'created_at')
            ->orderBy($sortColumn, $direction)
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('comments-admin-panel::admin.model-comments', [
            'modelKey' => $name,
            'modelLabel' => CommentableModels::labelFor($class),
            'modelClass' => $class,
            'records' => $records,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }
}
