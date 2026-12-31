<div align="center">

# Commenter Admin Panel

**Admin panel for the [Commenter package](https://github.com/Lakshan-Madushanka/laravel-comments)**

<img src="art/banner.svg" alt="Commenter Admin Panel" width="100%">

[Description](#description) |
[Requirements](#requirements) |
[Installation](#installation) |
[Usage](#usage) |
[Configuration](#configuration) |
[Authorization](#authorization) |
[Models Discovery](#models-discovery) |
[Routes](#routes) |
[Customization](#customization) |
[Changelog](#changelog) |
[Security](#security) |
[License](#license)

[![Tests](https://img.shields.io/github/actions/workflow/status/Lakshan-Madushanka/laravel-comments-admin-panel/tests.yml?branch=main&label=tests)](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/actions?query=workflow%3ATests+branch%3Amain)
[![Packagist Version](https://img.shields.io/packagist/v/lakm/laravel-comments-admin-panel)](https://packagist.org/packages/lakm/laravel-comments-admin-panel)
[![Total Downloads](https://img.shields.io/packagist/dt/lakm/laravel-comments-admin-panel)](https://packagist.org/packages/lakm/laravel-comments-admin-panel)
[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-11%20%7C%2012%20%7C%2013-FF2D20)](https://laravel.com/)
[![License](https://img.shields.io/github/license/Lakshan-Madushanka/laravel-comments-admin-panel)](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/blob/main/LICENSE.md)

</div>

## Description

Commenter Admin Panel is the companion package for [Commenter](https://github.com/Lakshan-Madushanka/laravel-comments). It provides a focused Livewire 4 and Filament 5 interface to review, moderate, and manage comments and replies without building custom CRUD screens.

### Highlights

- 📊 **Model dashboard** — displays every tracked commentable model with its total comments, guest mode, approval requirement, comment limits, and reply setting.
- 💬 **Comment moderation** — browse, search, filter, and sort comments; toggle approval inline; edit comment text; and delete comments.
- 🗨️ **Reply management** — review replies, toggle approval, edit reply content, and delete replies.
- ✏️ **Rich-text editing** — edit comments and replies with a Filament rich-text editor and an approval toggle.
- 🔍 **Automatic model discovery** — tracks models in `app/Models` that implement `CommentableContract`, or use an explicit list instead.
- ⚙️ **Configurable and publishable** — customize routes, middleware, views, and assets to fit your application.

### Screenshots

<p align="center">
  <img src="https://github.com/user-attachments/assets/c89a2947-2b26-42d1-96ad-2d8a3948892b" alt="Commenter Admin Panel dashboard" width="100%">
  <br><br>
  <img src="https://github.com/user-attachments/assets/75870ac1-c7bc-4985-8f56-897b453ea903" alt="Comment list" width="100%">
  <br><br>
  <img src="https://github.com/user-attachments/assets/edd5be2d-c237-4226-bcd6-5f496cba5438" alt="Comment edit form" width="100%">
</p>

## Requirements

| Requirement | Supported version |
| --- | --- |
| [PHP](https://www.php.net/) | `^8.3` |
| [Laravel](https://laravel.com/) | `^11.0 \| ^12.0 \| ^13.0` |
| [Livewire](https://livewire.laravel.com/) | `^4.0` |
| [Filament Notifications & Tables](https://filamentphp.com/) | `^5.0` |
| [Commenter](https://github.com/Lakshan-Madushanka/laravel-comments) | `*` |

> [!NOTE]
> Composer requires a current PHP 8.3+ patch release. Older patch releases excluded by `composer.json` will not be installed.

## Installation

Install the package with Composer:

```bash
composer require lakm/laravel-comments-admin-panel -W
```

Then run the installer:

```bash
php artisan commenter-admin-panel:install
```

The installer publishes the configuration file and package assets, and displays the publish status for each. If the published assets directory already exists, it asks whether to overwrite it (existing files are kept when declined). To overwrite assets non-interactively, pass `--force`:

```bash
php artisan commenter-admin-panel:install --force
```

### Optional: Publish views

To customize the panel views, publish them with:

```bash
php artisan vendor:publish --tag=comments-admin-panel-resources
```

The views are published to `resources/views/vendor/comments-admin-panel`. See [Customization](#customization) for more details.

## Usage

Open the admin panel in your browser:

```text
/admin/comments/dashboard
```

From the dashboard you can:

1. View all discovered or configured commentable models and their comment totals.
2. Select a model to see its records and comment counts.
3. Open a record's comments to search, filter, approve, edit, or delete them.
4. Open a comment's replies to review, approve, edit, or delete replies.

> [!NOTE]
> The panel reads Commenter's configuration and commentable models. Make sure Commenter is configured and your models implement `CommentableContract` before using the panel.

## Configuration

The configuration file is published as `config/comments-admin-panel.php`. If it is missing, publish it with:

```bash
php artisan vendor:publish --tag=comments-admin-panel-config
```

```php
// config/comments-admin-panel.php
<?php

use LakM\CommentsAdminPanel\Middleware\AdminPanelAccessMiddleware;

return [
    'enabled' => true,

    'routes' => [
        'middlewares' => [
            'web',
            AdminPanelAccessMiddleware::class,
        ],
        'prefix' => 'admin',
    ],

    /*
     * Commentable models (must implement CommentableContract)
     * that the admin panel should track.
     * Leave empty to enable automatic model discovery.
     */
    'commentable_models' => [],
];
```

| Option | Default | Description |
| --- | --- | --- |
| `enabled` | `true` | Enables or disables the admin panel routes. |
| `routes.prefix` | `admin` | URL prefix for all admin panel routes. |
| `routes.middlewares` | `['web', AdminPanelAccessMiddleware::class]` | Middleware applied to the admin panel routes. |
| `commentable_models` | `[]` | Explicit list of commentable models to track. Leave empty to use auto-discovery. |

> [!WARNING]
> Removing `AdminPanelAccessMiddleware` from `routes.middlewares` allows anyone to access the panel whenever `enabled` is `true`, including in production. Keep the middleware enabled in production.

## Authorization

Access is controlled by the `enabled` option and `AdminPanelAccessMiddleware`:

- Setting `'enabled' => false` makes the panel routes return a `404` response in every environment.
- Outside production, the panel is accessible without authentication as long as it is enabled.
- In production, access is denied with a `404` response unless the authenticated user implements `canAccessAdminPanel()` and it returns `true`.

The middleware checks the guard configured in `commenter.auth_guard`. When it is set to `default`, Laravel's default auth guard is used.

### Production

Before deploying to production, set `'enabled' => true` and implement `canAccessAdminPanel()` on your authenticatable model:

```php
// app/Models/User.php

public function canAccessAdminPanel(): bool
{
    // Replace with your own authorization check.
    return $this->is_admin;
}
```

> [!NOTE]
> Do not forget to set `'enabled' => true` in `config/comments-admin-panel.php`.

## Models Discovery

By default, the package recursively scans `app/Models` and tracks Eloquent models that implement `LakM\Commenter\Contracts\CommentableContract`.

To control exactly which models are tracked, define them in `commentable_models`:

```php
// config/comments-admin-panel.php

'commentable_models' => [
    App\Models\Post::class,
],
```

When the list is not empty, automatic discovery is skipped and only the listed models are tracked. Each model must implement `CommentableContract`.

## Routes

All routes are registered with the `admin.` route name prefix and use the configured URL prefix (`admin` by default).

| Method | URI | Route name |
| --- | --- | --- |
| `GET` | `/{prefix}/comments/dashboard` | `admin.comments.dashboard` |
| `GET` | `/{prefix}/{name}/comments` | `admin.models.comments.index` |
| `GET` | `/{prefix}/{modelName}/{id}/comments` | `admin.models.comments.show` |
| `GET` | `/{prefix}/{modelName}/{modelId}/comments/{comment}/edit` | `admin.comments.edit` |
| `GET` | `/{prefix}/{modelName}/{modelId}/comments/{comment}/replies` | `admin.comments.replies.index` |
| `GET` | `/{prefix}/{modelName}/{modelId}/comments/{comment}/replies/{reply}/edit` | `admin.comments.replies.edit` |

### Prefix

Change the URL prefix in `config/comments-admin-panel.php`:

```php
'routes' => [
    'prefix' => 'admin',
],
```

### Middlewares

Customize the middleware stack in `config/comments-admin-panel.php`:

```php
'routes' => [
    'middlewares' => [
        'web',
        LakM\CommentsAdminPanel\Middleware\AdminPanelAccessMiddleware::class,
    ],
],
```

## Customization

### Views

Publish the package views to customize them:

```bash
php artisan vendor:publish --tag=comments-admin-panel-resources
```

Views are published to `resources/views/vendor/comments-admin-panel`.

### Assets

The `commenter-admin-panel:install` command publishes the package's pre-built assets to `public/vendor/lakm/comments-admin-panel`.

To publish them manually, run:

```bash
php artisan vendor:publish --tag=comments-admin-panel-assets
```

### Building Assets

The package ships compiled assets. If you customize the CSS or JavaScript, you can rebuild them with Vite. Use `resources/js/app.js` as the only entry point and `public/vendor/lakm/comments-admin-panel/build` as the build directory.

```js
// vite.config.js

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            hotFile: 'public/vendor/lakm/comments-admin-panel/comments-admin-panel.hot',
            buildDirectory: 'vendor/lakm/comments-admin-panel/build', // Important
            input: ['resources/js/app.js'], // Important
            refresh: true,
        }),
    ],
});
```

Run the build from the package root:

```bash
npm install
npm run build
```

> [!IMPORTANT]
> There must be only one input file, and it must be `app.js` (`resources/js/app.js`).

## Changelog

Please see [CHANGELOG](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/blob/main/CHANGELOG.md) for information on what has changed recently.

## Security

Please see [SECURITY](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/blob/main/SECURITY.md) for our security policy.

## License

The MIT License (MIT). Please see the [License File](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/blob/main/LICENSE.md) for more information.
