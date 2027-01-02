# Upgrade Guide

## Upgrading from 2.x to 3.0.0

Version 3.0.0 replaces the Filament 3 / Livewire 3 admin panel with a
server-rendered Livewire 4 interface backed by regular HTTP controllers.
Existing URLs and route names are preserved, but dependencies, published
views, assets, and the installer behaviour have changed.

### Requirements

| Requirement | 2.0.4 | 3.0.0 |
| --- | --- | --- |
| PHP | `^8.1` | `^8.3` (current patch release) |
| Laravel | `>=10.0` | `^11.0 \| ^12.0 \| ^13.0` |
| Livewire | via Filament | `^4.0` |
| Filament | `^3.2` (notifications, tables) | not required |
| Commenter | `*` | `*` |

PHP patch releases excluded by Composer's `conflict` rule
(`<8.3.38`, `<8.4.29`, `<8.5.14`, and `8.6.0`) must be updated before
installing.

### 1. Update dependencies

```bash
composer require lakm/laravel-comments-admin-panel:^3.0 -W
```

If your application only installed Filament for this panel, you may remove
`filament/notifications` and `filament/tables`. Other Filament panels in the
application are unaffected; 3.0.0 simply no longer depends on or loads
Filament.

### 2. Republish the assets

The compiled CSS/JS bundle changed and the old build manifest is no longer
valid. Overwrite the published assets:

```bash
php artisan commenter-admin-panel:install --force
```

or directly:

```bash
php artisan vendor:publish --tag=comments-admin-panel-assets --force
```

The installer no longer runs `filament:install --tables --notifications`.
Clear cached views/routes afterwards:

```bash
php artisan optimize:clear
```

### 3. Republish the views (required if you published them)

All Livewire admin views were removed and replaced with controller-driven
Blade views. Previously published files in
`resources/views/vendor/comments-admin-panel` still reference deleted
Livewire components and will break the panel.

- If you have **not** published the views, no action is needed.
- If you published them **without custom changes**, delete the directory and
  publish again:

  ```bash
  php artisan vendor:publish --tag=comments-admin-panel-resources --force
  ```

- If you **customised** the views, back up your changes, remove the old
  published directory, re-publish, and re-apply your customisations on top
  of the new views. The old `livewire/admin/*` views no longer exist; use the
  new `admin/*` and `components/layouts/admin.blade.php` files as the base.

### 4. Update the configuration

Re-publish the config (or merge the new key manually):

```php
// config/comments-admin-panel.php

'per_page' => 15, // number of rows per page across admin tables
```

Existing published configs do not contain `per_page`; the package falls back
to `15` when it is missing. Adjust the value to the number of rows you want
displayed per page.

No database migrations are included in this release.

### 5. Review removed Livewire components

The following classes and their Livewire aliases were removed:

| Removed class (`LakM\CommentsAdminPanel\Livewire\Admin\*`) | Removed alias |
| --- | --- |
| `Dashboard` | `comments-dashboard` |
| `Sidebar` | `comments-admin-sidebar` |
| `ModelList` | `comments-model-list` |
| `CommentList` | `comments-admin-list` |
| `CommentForm` | `admin-comment-form` |
| `ReplyList` | `comments-admin-reply-list` |
| `ReplyForm` | `comments-admin-replies-edit-form` |
| `Concerns\CanNavigate` | — |

The panel is now served by controllers under `src/Http/Controllers`. If you
embedded these components in your own Blade views, or subclassed them, move
to the panel routes (`admin.comments.dashboard`, `admin.models.comments.*`,
`admin.comments.*`, `admin.comments.replies.*`) or keep a local copy of the
old components.

New write routes (`PUT`/`DELETE`/`PATCH` for updating, deleting and toggling
approval/pinning) were added. They rely on the `web` middleware group and
CSRF protection, so keep `'web'` in `routes.middlewares`.

### 6. Verify

- [ ] `composer update` succeeds with PHP 8.3+ / Laravel 11–13 / Livewire 4.
- [ ] Assets are republished and the dashboard loads with styles/scripts.
- [ ] Published views were removed or rebuilt for 3.0.0.
- [ ] `per_page` is set in `config/comments-admin-panel.php`.
- [ ] `AdminPanelAccessMiddleware` is still configured; production access
      requires `canAccessAdminPanel()` on your authenticatable model.
- [ ] Comment and reply create/update/delete/approve/pin flows work, and
      search/sort/pagination behave as expected.
- [ ] `php artisan route:list` shows the panel routes with the expected
      middleware and prefix.
