# Reusable Admin UI – Component Playground

A Laravel 13 playground for previewing the Blade components shipped by [reusable-admin-ui/framework](https://github.com/me-saurabhag/reusable-admin-ui).

## Requirements
- PHP 8.3+
- Composer
- Node.js 20+
- Laravel 13

## Install

```bash
composer install
npm install
php artisan key:generate
php artisan admin-ui:install
npm run build
php artisan serve
```

The committed `composer.lock` pins the framework package to a specific Git
commit so a fresh clone installs the same framework revision. To deliberately
move the Demo to the latest framework `main` revision, run
`composer update reusable-admin-ui/framework --with-dependencies` and commit
the resulting `composer.lock` update.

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

The Demo uses Bootstrap 5.3 for its CSS and JavaScript component system.
The package installer registers Bootstrap CSS and the base Admin UI styles
in `resources/css/app.css`. The Demo additionally imports the standalone
Offcanvas, Pin Input and Pagination component styles used by its component
previews.

Bootstrap JavaScript is loaded through the `bootstrap` ESM entry in
`resources/js/app.js`. The explicit `@popperjs/core` dependency satisfies
Bootstrap plugins that require Popper. Do not also load
`bootstrap.bundle.min.js`: the Admin UI Offcanvas bridge imports
`Offcanvas` from the same `bootstrap` ESM package, and Vite can share that
module instance with Bootstrap's data API.

The Demo loads these package modules from the files published by
`php artisan admin-ui:install`:

- `admin-ui.js` — shared Admin UI shell, dropdown and accordion behavior.
- `components/DatePicker.js` — Date Picker preview behavior.
- `components/Offcanvas.js` — Bootstrap-backed Admin UI Offcanvas bridge.
- `components/IdCard.js` — ID Card download behavior; generation requires a Host-provided callback.
- `inputs/PinInput.js` — digit navigation, paste and hidden value synchronization.

Pin Input and ID Card helpers are initialized by the Demo entry point.
Date Picker and Offcanvas retain their package-provided automatic initialization.
After updating the framework package, run `php artisan admin-ui:install --force`,
then `npm install` and `npm run build`.

## Playground
- Search the component catalogue from the overview.
- Open any component to see its live Blade preview.
- Copy the Blade usage example.
- Search shortcut: /.
