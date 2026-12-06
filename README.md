# Reusable Admin UI – Component Playground

A Laravel 13 playground for previewing the Blade components shipped by [reusable-admin-ui/framework](https://github.com/me-saurabhag/reusable-admin-ui).

## Requirements
- PHP 8.3+
- Composer
- Node.js 20+
- Laravel 13

## Install

Because the framework package is sourced from its Git repository, resolve it and refresh composer.lock first:

```bash
composer update reusable-admin-ui/framework --with-dependencies
npm install
php artisan key:generate
php artisan admin-ui:install
npm run build
php artisan serve
```

Open http://127.0.0.1:8000/playground.

The package is currently required from the main branch of its Git repository (dev-main). The install command publishes package-owned frontend assets into resources/css/vendor/admin-ui and resources/js/vendor/admin-ui; do not edit those published copies directly.

## Updating the framework package

```bash
composer update reusable-admin-ui/framework --with-dependencies
php artisan admin-ui:install --force
npm install
npm run build
```

The --force option refreshes package-managed assets. The package installer intentionally does not overwrite the host's config/admin-ui.php or host-owned auth starter files.

## Playground
- Search the component catalogue from the overview.
- Open any component to see its live Blade preview.
- Copy the Blade usage example.
- Search shortcut: /.
