# Runtimes guide

The application runs unchanged under any classic PHP runtime: `public/index.php` creates a `yii\web\Application` from
`config/web.php` for each request. Worker runtimes keep the application in memory between requests; their files live
under `runtimes/` and are copied into the project only when that runtime is chosen.

| Runtime                        | Entry script       | Extra packages                           | Files                          |
| ------------------------------ | ------------------ | ---------------------------------------- | ------------------------------ |
| `./yii serve` and `php -S`     | `public/index.php` | none                                     | none                           |
| Apache with PHP-FPM or mod_php | `public/index.php` | none                                     | `public/.htaccess`             |
| PHP-FPM behind nginx           | `public/index.php` | none                                     | your nginx server block        |
| FrankenPHP, classic mode       | `public/index.php` | none                                     | `runtimes/frankenphp-classic/` |
| RoadRunner worker              | `worker.php`       | `road-runner`, `psr-bridge`              | `runtimes/roadrunner/`         |
| FrankenPHP worker              | `worker.php`       | `franken-php` (unreleased), `psr-bridge` | `runtimes/frankenphp-worker/`  |

## Classic runtimes

`./yii serve` starts PHP's built-in web server on `localhost:8080` with `public/` as the document root:

```bash
./yii serve
```

Any web server works when its document root is `public/` and requests for paths that are not files reach
`public/index.php`. For Apache, `public/.htaccess` contains the rewrite rules; the virtual host must allow them with
`AllowOverride FileInfo` and load `mod_rewrite`. For FrankenPHP in classic mode, follow
[`runtimes/frankenphp-classic/README.md`](../runtimes/frankenphp-classic/README.md).

## Worker runtimes

A worker boots the application once and handles many requests with it, through the
[PSR bridge](https://yii2-framework.github.io/docs/extensions/psr-bridge/). Each worker stub contains:

- a worker entry script, copied to the project root, outside the document root;
- a configuration file that loads `config/web.php` and adds the settings only the bridge evaluates (cookies, lazy
  sessions, persistent components, PSR-17 factories);
- the server configuration and a README with the exact install and start commands.

Follow [`runtimes/roadrunner/README.md`](../runtimes/roadrunner/README.md) or
[`runtimes/frankenphp-worker/README.md`](../runtimes/frankenphp-worker/README.md).

In a worker, code and configuration changes need a worker reload, and whatever the application keeps in a static
property or in a component listed in `persistentComponents` survives into the next request: keep request data out of
both.

## Verification status

| Runtime                    | Checked with                                                                                                                    |
| -------------------------- | ------------------------------------------------------------------------------------------------------------------------------- |
| `./yii serve`              | PHP 8.6.0: pages, JSON actions, 404 page.                                                                                       |
| RoadRunner worker          | RoadRunner 3.3.2, `road-runner` 0.5.0, `psr-bridge` 0.5.1: pages, login, flash.                                                 |
| FrankenPHP, classic mode   | Docker image `dunglas/frankenphp:php8.5` (FrankenPHP 1.14.1): pages, login; the contact page needs `gd`, which the image lacks. |
| FrankenPHP worker          | Same image, `franken-php` `dev-main`: pages, flash messages; same `gd` gap.                                                     |
| Apache, PHP-FPM with nginx | Not checked.                                                                                                                    |

[Back to documentation](../README.md#documentation)
