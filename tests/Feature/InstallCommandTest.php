<?php

use Illuminate\Support\Facades\File;

use function Pest\Laravel\artisan;

beforeEach(function () {
    $this->assetsPath = public_path('vendor/lakm/comments-admin-panel');
    $this->configFile = config_path('comments-admin-panel.php');

    File::deleteDirectory($this->assetsPath);
    File::delete($this->configFile);
});

afterEach(function () {
    File::deleteDirectory($this->assetsPath);
    File::delete($this->configFile);
});

it('publishes config and assets on a fresh install', function () {
    artisan('commenter-admin-panel:install')
        ->expectsConfirmation('<options=bold>❤️ Wanna encourage us by starring it on GitHub?</>', 'no')
        ->expectsOutputToContain('Config')
        ->expectsOutputToContain('PUBLISHED')
        ->expectsOutputToContain('Assets')
        ->assertExitCode(0);

    expect(File::exists($this->configFile))->toBeTrue()
        ->and(File::exists($this->assetsPath . DIRECTORY_SEPARATOR . 'build' . DIRECTORY_SEPARATOR . 'manifest.json'))->toBeTrue();
});

it('asks before overwriting existing assets and reports skipped when declined', function () {
    File::ensureDirectoryExists($this->assetsPath);
    File::put($this->assetsPath . DIRECTORY_SEPARATOR . 'custom.txt', 'keep me');

    artisan('commenter-admin-panel:install')
        ->expectsConfirmation(
            'The assets directory [public/vendor/lakm/comments-admin-panel] already exists. Overwrite it?',
            'no'
        )
        ->expectsConfirmation('<options=bold>❤️ Wanna encourage us by starring it on GitHub?</>', 'no')
        ->expectsOutputToContain('SKIPPED')
        ->assertExitCode(0);

    expect(File::get($this->assetsPath . DIRECTORY_SEPARATOR . 'custom.txt'))->toBe('keep me')
        ->and(File::exists($this->assetsPath . DIRECTORY_SEPARATOR . 'build' . DIRECTORY_SEPARATOR . 'manifest.json'))->toBeFalse()
        ->and(File::exists($this->configFile))->toBeTrue();
});

it('overwrites existing assets when the user agrees', function () {
    File::ensureDirectoryExists($this->assetsPath . DIRECTORY_SEPARATOR . 'build');
    File::put($this->assetsPath . DIRECTORY_SEPARATOR . 'build' . DIRECTORY_SEPARATOR . 'manifest.json', 'old manifest');

    artisan('commenter-admin-panel:install')
        ->expectsConfirmation(
            'The assets directory [public/vendor/lakm/comments-admin-panel] already exists. Overwrite it?',
            'yes'
        )
        ->expectsConfirmation('<options=bold>❤️ Wanna encourage us by starring it on GitHub?</>', 'no')
        ->expectsOutputToContain('OVERWRITTEN')
        ->assertExitCode(0);

    expect(File::get($this->assetsPath . DIRECTORY_SEPARATOR . 'build' . DIRECTORY_SEPARATOR . 'manifest.json'))
        ->toBe(File::get(__DIR__ . '/../../public/vendor/lakm/comments-admin-panel/build/manifest.json'));
});

it('overwrites existing assets without prompting when force is passed', function () {
    File::ensureDirectoryExists($this->assetsPath . DIRECTORY_SEPARATOR . 'build');
    File::put($this->assetsPath . DIRECTORY_SEPARATOR . 'build' . DIRECTORY_SEPARATOR . 'manifest.json', 'old manifest');

    artisan('commenter-admin-panel:install', ['--force' => true])
        ->expectsConfirmation('<options=bold>❤️ Wanna encourage us by starring it on GitHub?</>', 'no')
        ->expectsOutputToContain('OVERWRITTEN')
        ->assertExitCode(0);

    expect(File::get($this->assetsPath . DIRECTORY_SEPARATOR . 'build' . DIRECTORY_SEPARATOR . 'manifest.json'))
        ->toBe(File::get(__DIR__ . '/../../public/vendor/lakm/comments-admin-panel/build/manifest.json'));
});

it('reports config as skipped when the config file already exists', function () {
    File::put($this->configFile, '<?php return ["enabled" => true];');

    artisan('commenter-admin-panel:install')
        ->expectsConfirmation('<options=bold>❤️ Wanna encourage us by starring it on GitHub?</>', 'no')
        ->expectsOutputToContain('SKIPPED')
        ->expectsOutputToContain('PUBLISHED')
        ->assertExitCode(0);

    expect(File::get($this->configFile))->toBe('<?php return ["enabled" => true];')
        ->and(File::exists($this->assetsPath . DIRECTORY_SEPARATOR . 'build' . DIRECTORY_SEPARATOR . 'manifest.json'))->toBeTrue();
});
