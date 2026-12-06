# FrankenPHP worker

Serves this application from long-running [FrankenPHP](https://frankenphp.dev/) worker threads through
[`yii2-extensions/franken-php`](https://github.com/yii2-extensions/franken-php) and
[`yii2-extensions/psr-bridge`](https://github.com/yii2-extensions/psr-bridge). The classic entry script
`public/index.php` and `config/web.php` stay unchanged.

| File                 | Copy to                     | Purpose                                                       |
| -------------------- | --------------------------- | ------------------------------------------------------------- |
| `worker.php`         | `worker.php`                | Worker script that FrankenPHP keeps in memory.                |
| `Caddyfile`          | `Caddyfile`                 | Plain HTTP on `127.0.0.1:8080`, two worker threads.           |
| `web-frankenphp.php` | `config/web-frankenphp.php` | `config/web.php` plus the settings only the bridge evaluates. |

> [!WARNING]
>
> No release of `yii2-extensions/franken-php` works with PSR Bridge `0.5`: the latest tag, `0.4.1`, requires PSR Bridge
> `^0.4`. The command below installs the unreleased `main` branch. Replace `dev-main` with the first release that
> requires PSR Bridge `^0.5` once it is published.

## Install and start

Run these commands from the application root:

```bash
composer require yii2-extensions/franken-php:dev-main yii2-extensions/psr-bridge:^0.5.1 httpsoft/http-message:^1.1
cp runtimes/frankenphp-worker/worker.php runtimes/frankenphp-worker/Caddyfile .
cp runtimes/frankenphp-worker/web-frankenphp.php config/
```

With a FrankenPHP binary installed:

```bash
frankenphp run --config Caddyfile
```

With Docker on Linux, as in the [classic mode guide](../frankenphp-classic/README.md):

```bash
docker run --rm --network host --user "$(id -u):$(id -g)" -e XDG_DATA_HOME=/tmp -e XDG_CONFIG_HOME=/tmp \
    -v "$PWD":/app -w /app dunglas/frankenphp:php8.5 frankenphp run --config /app/Caddyfile
```

The application answers at `http://127.0.0.1:8080`. A worker keeps the code and configuration in memory: restart
FrankenPHP after changing them.

## What the configuration changes

- `match *` sends every request that is not an existing file in `public/` to `worker.php`, which stays outside the
  document root.
- `request.scriptFile` points to `public/index.php`, so `@webroot` still resolves to `public/` for published assets.
- `session.useCookies` is `false` and `useSession` is `false`: the bridge sends the session cookie through the PSR-7
  response and a request opens the session only when it uses it.
- `db` and `cache` are `persistentComponents`; `config/db.php` sets the SQLite busy timeout and WAL mode for the worker
  threads.
- The container registers the HttpSoft PSR-17 factories.

The Docker command was tested with `dunglas/frankenphp:php8.5` (FrankenPHP 1.14.1, PHP 8.5.13) and `franken-php`
`dev-main` at `6ed500e`; the native binary was not. The official image lacks `gd` and `imagick`, which the CAPTCHA of
the contact page needs.

[Back to the runtimes guide](https://github.com/yii2-framework/starter-bootstrap/blob/main/docs/runtimes.md)
