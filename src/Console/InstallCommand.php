<?php

namespace LakM\CommentsAdminPanel\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallCommand extends Command
{
    protected const ASSETS_PATH = 'vendor/lakm/comments-admin-panel';

    protected $signature = 'commenter-admin-panel:install
                            {--force : Overwrite existing published assets without prompting}';

    protected $description = 'This will install the package';

    public function handle(): int
    {
        $this->info("❤️ Commenter Admin Panel installer");

        $configStatus = $this->publishConfigs();
        $assetsStatus = $this->publishAssets();

        $this->showStatus($configStatus, $assetsStatus);
        $this->askSupport();

        return self::SUCCESS;
    }

    private function publishConfigs(): PublishStatus
    {
        if (File::exists(config_path('comments-admin-panel.php'))) {
            return PublishStatus::Skipped;
        }

        $this->callSilent('vendor:publish', ['--tag' => 'comments-admin-panel-config']);

        return PublishStatus::Published;
    }

    private function publishAssets(): PublishStatus
    {
        $assetsPath = public_path(self::ASSETS_PATH);

        if (! File::isDirectory($assetsPath)) {
            $this->callSilent('vendor:publish', ['--tag' => 'comments-admin-panel-assets']);

            return PublishStatus::Published;
        }

        $overwrite = $this->option('force') || $this->confirm(
            "The assets directory [{$this->displayPath($assetsPath)}] already exists. Overwrite it?",
            false,
        );

        if (! $overwrite) {
            return PublishStatus::Skipped;
        }

        $this->callSilent('vendor:publish', [
            '--tag' => 'comments-admin-panel-assets',
            '--force' => true,
        ]);

        return PublishStatus::Overwritten;
    }

    private function showStatus(PublishStatus $configStatus, PublishStatus $assetsStatus): void
    {
        $this->newLine();

        $this->components->twoColumnDetail('Config', $configStatus->label());
        $this->components->twoColumnDetail('Assets', $assetsStatus->label());

        if ($assetsStatus === PublishStatus::Skipped) {
            $this->warn('Assets were not overwritten. Re-run with --force to overwrite existing assets.');
        }

        $this->newLine();

        $this->info('Installation completed successfully');
    }

    private function displayPath(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $base = rtrim(str_replace('\\', '/', base_path()), '/').'/';

        return str_starts_with($path, $base) ? substr($path, strlen($base)) : $path;
    }

    private function askSupport(): void
    {
        $this->newLine();

        $wantsToSupport = $this->confirm(
            '<options=bold>❤️ Wanna encourage us by starring it on GitHub?</>',
            true,
        );

        $link = 'https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel';

        if ($wantsToSupport === true) {
            if (PHP_OS_FAMILY == 'Darwin') {
                exec('open ' . $link);
            }
            if (PHP_OS_FAMILY == 'Windows') {
                exec('start ' . $link);
            }
            if (PHP_OS_FAMILY == 'Linux') {
                exec('xdg-open ' . $link);
            }
        }
    }
}
