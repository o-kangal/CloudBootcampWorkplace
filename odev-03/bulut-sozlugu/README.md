# Bulut Sözlüğü

A small dictionary of equivalent AWS, Azure and Google Cloud services, built with Laravel 13.
The service list lives in `resources/data/services.json`; there is no database.

| Route | Returns |
| --- | --- |
| `/` | All entries, with live search |
| `/sozluk/{slug}` | One entry in detail |
| `/api/services?q=` | Matching entries as JSON |
| `/api/services/{slug}` | One entry as JSON |

## Run locally

Requires PHP 8.4 or newer and Composer.

```bash
composer run setup
php artisan serve
```

## Test

```bash
php artisan test
```
