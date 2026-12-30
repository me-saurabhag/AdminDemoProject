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

## Frontend dependencies and component runtime

The Demo uses Bootstrap 5.3 CSS and the Bootstrap JavaScript bundle. The bundle
includes Popper and is required for Bootstrap-powered interactions such as
Offcanvas and data API triggers used by the component previews.

The shared Admin UI runtime is loaded from the package-published
`resources/js/vendor/admin-ui/admin-ui.js`. The Offcanvas bridge is a separate
module and imports Bootstrap's Offcanvas API from the installed `bootstrap`
npm dependency. Both are registered in `resources/js/app.js`.

The Demo's required JavaScript entry points are:

- `bootstrap/dist/js/bootstrap.bundle.min.js` — Bootstrap components and data API.
- `./vendor/admin-ui/admin-ui.js` — Admin UI shell, dropdown and accordion interactions.
- `./vendor/admin-ui/components/Offcanvas.js` — Admin UI Offcanvas form bridge.
- `./playground.js` — Playground search and copy interactions.

The package installer publishes the `vendor/admin-ui` source modules. After
updating the framework package, run `php artisan admin-ui:install --force`,
then `npm install` and `npm run build`.

## Playground
- Search the component catalogue from the overview.
- Open any component to see its live Blade preview.
- Copy the Blade usage example.
- Search shortcut: /.
