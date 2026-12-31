<?php

namespace LakM\CommentsAdminPanel;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use LakM\CommentsAdminPanel\Console\InstallCommand;

class CommentsAdminPanelServiceProvider extends ServiceProvider
{
    public const MANIFEST_PATH = __DIR__ . '/../public/build/manifest.json';

    public function boot(): void
    {
        $this->loadRoutes();
        $this->setViews();
        $this->setComponents();
        $this->setBladeDirectives();
        $this->registerCommands();
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/comments-admin-panel.php', 'comments-admin-panel');

        $this->configPublishing();
    }

    protected function loadRoutes(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
    }

    protected function setViews(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'comments-admin-panel');
    }

    protected function setComponents(): void
    {
        Blade::anonymousComponentPath(__DIR__ . '/../resources/views/components', 'comments-admin-panel');
        Blade::componentNamespace('LakM\\Comments\\AdminPanel\\Views\\Components', 'comments-admin-panel');
    }

    protected function setBladeDirectives(): void
    {
        Blade::directive('commentsAdminPanelStyles', function () {
            $url = $this->getStyleUrl();
            return "<link rel='stylesheet' href='{$url}'>";
        });
    }

    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallCommand::class,
            ]);
        }
    }

    public function configPublishing(): void
    {
        $this->publishes([
            __DIR__ . '/../config/comments-admin-panel.php' => config_path('comments-admin-panel.php')
        ], 'comments-admin-panel-config');

        $this->publishes([
            __DIR__ . '/../public/vendor/lakm/comments-admin-panel' => public_path('vendor/lakm/comments-admin-panel')
        ], 'comments-admin-panel-assets');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/comments-admin-panel')
        ], 'comments-admin-panel-resources');
    }

    protected function getStyleUrl(): string
    {
        $stylePath = $this->getManifestData()['resources/js/app.js']['css'][0];

        return asset("vendor/lakm/comments-admin-panel/build/{$stylePath}");
    }

    protected function getManifestData(): array
    {
        return json_decode(file_get_contents(self::MANIFEST_PATH), true);
    }
}
