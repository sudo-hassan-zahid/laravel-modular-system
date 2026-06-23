# `nwidart/laravel-modules` Overview

This repository now stores a `nwidart/laravel-modules` style module layout, not a custom loader.

## Important clarification

The actual Artisan commands come from the package and are named `module:*`, for example:

```bash
php artisan module:list
php artisan module:make Blog
php artisan module:enable Blog
php artisan module:disable Blog
php artisan module:migrate
php artisan module:seed
```

If you were saying "modules stuff", this is the package you meant.

## What is in this repo

- `Modules/Blog`
- `Modules/Users`
- `Modules/Notifications`
- `Modules/Inventory`
- `Modules/Orders`
- `Modules/Billing`
- `Modules/Reports`
- `module_statuses.json`
- `docker-compose.yml`

## Package install in a real Laravel app

Because this repo is still not a full Laravel application, install the package in your app with:

```bash
composer require nwidart/laravel-modules
php artisan vendor:publish --provider="Nwidart\Modules\LaravelModulesServiceProvider"
```

That gives you the package config, helper functions like `module_path()`, and the real `module:*` Artisan commands.

## Module layout

Each module in this repo follows the package-style shape:

```text
Modules/
  Blog/
    app/
      Http/Controllers/
      Providers/
      Services/
    config/
      config.php
    resources/views/
    routes/
      web.php
      api.php
    composer.json
    module.json
```

## Included modules

- `Users`: identity/account ownership
- `Notifications`: notification delivery
- `Inventory`: stock ownership
- `Orders`: order workflow boundary
- `Billing`: invoices and payment boundary
- `Reports`: reporting/read-model boundary
- `Blog`: example content module

## How modules communicate

`nwidart/laravel-modules` only gives you the module packaging and command system. It does not define your domain communication rules for you. The clean patterns are still:

1. contracts/interfaces through the container
2. Laravel events/listeners
3. queued jobs for async work
4. each module owning its own tables and write rules

### Example in this repo

- `Modules\Users\Contracts\UserDirectory`
- `Modules\Notifications\Contracts\Notifier`
- `Modules\Blog\Services\PublishesPosts`

That means `Blog` depends on stable contracts instead of reaching into `Users` or `Notifications` internals.

## Practical communication guidance

### Use contracts when:

- one module needs an immediate answer from another
- you want to swap implementations later

### Use events when:

- one module announces something happened
- several modules may react

Example:

- `Orders` dispatches `OrderPlaced`
- `Billing` creates an invoice
- `Notifications` sends confirmation
- `Reports` updates projections

### Use jobs when:

- the work is slow
- the work is retryable
- the work is not needed inline

### Avoid:

- direct cross-module table writes
- importing another module's internal classes just because they exist
- letting one module become the god-module for everything

## Files to look at

- [Modules/Blog/app/Services/PublishesPosts.php](/c:/Users/Hassan%20Zahid/Desktop/laravel-modular-system/Modules/Blog/app/Services/PublishesPosts.php)
- [Modules/Users/app/Contracts/UserDirectory.php](/c:/Users/Hassan%20Zahid/Desktop/laravel-modular-system/Modules/Users/app/Contracts/UserDirectory.php)
- [Modules/Notifications/app/Contracts/Notifier.php](/c:/Users/Hassan%20Zahid/Desktop/laravel-modular-system/Modules/Notifications/app/Contracts/Notifier.php)
- [module_statuses.json](/c:/Users/Hassan%20Zahid/Desktop/laravel-modular-system/module_statuses.json)

## PostgreSQL Docker

`docker-compose.yml` runs PostgreSQL on host port `6000`.

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=6000
DB_DATABASE=laravel_modular
DB_USERNAME=laravel
DB_PASSWORD=secret
```
