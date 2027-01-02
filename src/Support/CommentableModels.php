<?php

namespace LakM\CommentsAdminPanel\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use LakM\Commenter\Contracts\CommentableContract;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

class CommentableModels
{
    /**
     * Get every commentable model keyed by its URL-friendly name.
     *
     * @return array<string, class-string<Model&CommentableContract>>
     */
    public static function all(?string $modelPath = null, string $modelNamespace = '', string $modelRootNamespace = ''): array
    {
        $models = [];

        foreach (self::discover($modelPath, $modelNamespace, $modelRootNamespace) as $class) {
            $models[self::keyFor($class, $modelNamespace ?: 'App\\Models\\')] = $class;
        }

        ksort($models);

        return $models;
    }

    /**
     * Resolve a commentable model class from its URL-friendly key.
     *
     * @return class-string<Model&CommentableContract>
     */
    public static function resolveClass(string $key): string
    {
        $models = self::all();

        if (!isset($models[$key])) {
            abort(404);
        }

        return $models[$key];
    }

    /**
     * Create a fresh instance of a commentable model from its URL-friendly key.
     *
     * @return Model&CommentableContract
     */
    public static function resolve(string $key): Model
    {
        $class = self::resolveClass($key);

        /** @var Model&CommentableContract $model */
        $model = new $class();

        return $model;
    }

    /**
     * Build the URL-friendly key for a commentable model class.
     */
    public static function keyFor(string $class, string $modelNamespace = 'App\\Models\\'): string
    {
        $namespace = Str::endsWith($modelNamespace, '\\') ? $modelNamespace : $modelNamespace . '\\';
        $relative = Str::after($class, $namespace);

        return Str::of($relative)->replace('\\', '')->kebab()->plural()->value();
    }

    /**
     * Build a human-readable label for a commentable model class.
     */
    public static function labelFor(string $class): string
    {
        return (string) Str::of(class_basename($class))->headline()->plural();
    }

    /**
     * Discover commentable models from config or by scanning App\Models.
     *
     * @return list<class-string<Model&CommentableContract>>
     */
    public static function discover(?string $modelPath = null, string $modelNamespace = '', string $modelRootNamespace = ''): array
    {
        $configured = config('comments-admin-panel.commentable_models', []);

        if (is_array($configured) && $configured !== []) {
            $classes = [];

            foreach ($configured as $class) {
                if (!is_string($class) || !class_exists($class)) {
                    continue;
                }

                if (is_subclass_of($class, Model::class) && is_subclass_of($class, CommentableContract::class)) {
                    /** @var class-string<Model&CommentableContract> $class */
                    $classes[] = $class;
                }
            }

            return array_values(array_unique($classes));
        }

        $modelsPath = $modelPath ?: app_path('Models');

        if (!is_dir($modelsPath)) {
            return [];
        }

        $namespacePrefix = $modelNamespace ?: 'App\\Models\\';
        if (!Str::endsWith($namespacePrefix, '\\')) {
            $namespacePrefix .= '\\';
        }

        $rootNamespace = $modelRootNamespace ?: Str::before($namespacePrefix, '\\');
        $rootNamespace = Str::endsWith($rootNamespace, '\\')
            ? Str::replaceLast('\\', '', $rootNamespace)
            : $rootNamespace;

        $classes = [];
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($modelsPath));

        /** @var SplFileInfo $file */
        foreach ($iterator as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }

            $relativePath = Str::of($file->getPathname())
                ->after($modelsPath . DIRECTORY_SEPARATOR)
                ->beforeLast('.php')
                ->replace(DIRECTORY_SEPARATOR, '\\')
                ->value();

            $class = $modelPath
                ? $rootNamespace . Str::of($file->getPathname())
                    ->after(app_path())
                    ->beforeLast('.php')
                    ->replace(DIRECTORY_SEPARATOR, '\\')
                    ->value()
                : $namespacePrefix . $relativePath;

            if (!class_exists($class)) {
                continue;
            }

            if (is_subclass_of($class, Model::class) && is_subclass_of($class, CommentableContract::class)) {
                /** @var class-string<Model&CommentableContract> $class */
                $classes[] = $class;
            }
        }

        return array_values(array_unique($classes));
    }
}
