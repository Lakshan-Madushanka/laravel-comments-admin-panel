# Documentation of the changes

## 3.0.0

### Breaking Changes

* Dropped Filament dependencies; the admin panel is now built with Livewire 4 and regular HTTP controllers.
* Requires PHP `^8.3`, Laravel `^11.0|^12.0|^13.0`, and Livewire `^4.0`.
* Removed all `LakM\CommentsAdminPanel\Livewire\Admin\*` components and their Livewire aliases.
* Replaced all Livewire admin views with controller-driven Blade views; published views must be republished.
* Installer no longer runs `filament:install`, prompts before overwriting existing assets, and supports `--force`.

See [UPGRADE.md](UPGRADE.md) for step-by-step upgrade instructions.

## 2.0.4 - 2025-08-01

### What's Changed

* fix: some minor bugs by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/pull/18

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/2.0.3...2.0.4

## 2.0.3 - 2025-07-31

### What's Changed

* fix: config access of commenter by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/pull/17

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/2.0.2...2.0.3

## 2.0.2 - 2025-07-31

### What's Changed

* fix: namespace issues by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/pull/16

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/2.0.1...2.0.2

## 2.0.1 - 2025-07-31

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/2.0.0...2.0.1

## 2.0.0

### What's Changed

* feat: add support for lakm/laravel-comments v3 by @Lakshan-Madushanka in #12
* feat (ui): icon to navigate on dashboard tile by @Lakshan-Madushanka in #13
* feat: add laravel 12 support by @Lakshan-Madushanka in #14
* Full Changelog: https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/1.1.5...2.0.0

## 1.1.4 - 2024-09-24

### What's Changed

* Fix: Resources are published to invalid path by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/pull/7

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/1.1.2...1.1.4

## 1.1.3 - 2024-09-23

### What's Changed

* Fix: Resources are published to invalid path by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/pull/7

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/1.1.2...1.1.3

## 1.1.2 - 2024-08-08

* Fix: Commentable models auto discovery not working in linux based sysyems
* Replace `DirectoryIterator` with `RecursiveDirectoryIterator` and improve `HasCommentableModels` trait
* Properly test `HasCommentableModels` trait
* [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/1.1.2...1.1.1)

## 1.1.1 - 2024-08-06

* Fix sidebar content overflow issue (UI)
* [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/1.1.0...1.1.1)

## 1.1.0 - 2024-08-06

* Bug fix: Config publish to `comments.php` instead `comments-admin-panel.php`
* Feature: Ability to explicitly define commentable models that admin panel should track [#5](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/issues/5).
* Fix heading sizes and some other bugs and improvements in README.md
* [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/1.0.3...1.1.0)

## 1.0.3 - 2024-08-05

* Fix bug [#4](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/issues/4)
* [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/1.0.2...1.0.3)

## 1.0.2 - 2024-07-30

* Fix: Unable to identify models inside directories nested more than one level deep. See #2.
* [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/1.0.1...1.0.2)

## 1.0.1 - 2024-07-27

- Make composer dependencies stable
- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/1.0.0...1.0.1)

## 1.0.0 - 2024-07-10

First Stable Release

## 2.0.0-beta - 2024-06-23

- Changed namespace to avoid confilicts with commenter package's namespace.
- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel/compare/1.0.0-beta...2.0.0-beta)

## 1.0.0-beta - 2024-06-15

- Beta release
