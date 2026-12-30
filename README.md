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


## Component documentation

The catalogue documents the framework's 57 Blade component views, grouped by
purpose. Each component detail page includes a rendered preview, a practical
Blade example, source-audited properties and defaults, slots, and applicable
integration notes. The `Heading` and `Text` components are grouped under
Typography.

The OTP Modal and Status Dialog are global view partials, not Blade components.
They have separate documentation pages and are mounted once by the Playground
layout. Their JavaScript controllers are imported from the package-published
`resources/js/vendor/admin-ui/dialogs` modules.

- OTP dialog: `window.AdminUiOtpManager` is the browser class. Create an
  instance after the page has loaded and call `open({...})`. Supply host-owned
  `onVerify(otp)` and `onResend()` callbacks; the framework does not call
  application APIs itself.
- Status dialog: use `window.AdminUiStatusDialog.success({...})`,
  `.failed({...})`, `.pending({...})`, `.warning({...})`, or
  `.location({...})`. The host supplies any required action callbacks.

Dialog previews use presentation-only callbacks. They do not submit data,
verify OTPs, or mutate application records.

## Local verification checklist

After installation and asset publishing:

1. Open the catalogue and confirm all component groups appear.
2. Open each component page and check that the preview renders without a
   Blade exception.
3. Test search, copy-code, dropdown, accordion, date picker, offcanvas,
   PIN input and removable tag behavior.
4. Open OTP and Status Dialog previews and check their presentation states.
5. Check the layout at desktop and mobile widths.
6. Run `php artisan route:list`, `php artisan view:cache`,
   `npm run build` and `php artisan test` locally.

The framework package source remains unchanged in this documentation phase.
