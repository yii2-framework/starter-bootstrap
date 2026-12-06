# RoadRunner worker

Serves this application from long-running [RoadRunner](https://roadrunner.dev/) workers through
[`yii2-extensions/road-runner`](https://github.com/yii2-extensions/road-runner) and
[`yii2-extensions/psr-bridge`](https://github.com/yii2-extensions/psr-bridge). The classic entry script
`public/index.php` and `config/web.php` stay unchanged, so the application keeps working under `./yii serve`, Apache or
PHP-FPM.

| File                 | Copy to                     | Purpose                                                       |
| -------------------- | --------------------------- | ------------------------------------------------------------- |
| `worker.php`         | `worker.php`                | Worker entry script that RoadRunner starts.                   |
| `.rr.yaml`           | `.rr.yaml`                  | RoadRunner configuration: `127.0.0.1:8080`, two workers.      |
| `web-roadrunner.php` | `config/web-roadrunner.php` | `config/web.php` plus the settings only the bridge evaluates. |

## Requirements

- PHP 8.3 or higher with the `sockets` extension.
- A RoadRunner `3.3.2` or later binary.

## Install and start

Run these commands from the application root:

```bash
composer require yii2-extensions/road-runner:^0.5 yii2-extensions/psr-bridge:^0.5.1 httpsoft/http-message:^1.1
cp runtimes/roadrunner/worker.php runtimes/roadrunner/.rr.yaml .
cp runtimes/roadrunner/web-roadrunner.php config/
vendor/bin/rr get-binary --filter=3.3.2 --no-config
./rr serve -p
```

The application answers at `http://127.0.0.1:8080`. PSR Bridge `0.5.1` is required directly because the worker entry
script uses its `Application` class, and because `Yii::$app->end()` (called by `yii\widgets\Pjax`) needs `0.5.1` or
later to keep the worker running.

## Reload and stop

A worker keeps the application code and configuration in memory. After changing PHP code or configuration, reload the
workers:

```bash
./rr reset
```

Stop the server with `./rr stop`, which reads the `.pid` file written by `./rr serve -p`, or with Ctrl+C.

## What the configuration changes

- `request.scriptFile` points to `public/index.php`, so `@webroot` still resolves to `public/` for published assets.
- `session.useCookies` is `false`: the bridge sends the session cookie through the PSR-7 response.
- `useSession` is `false`: a request opens the session only when it uses it (login, flash messages, CAPTCHA).
- `db` and `cache` are `persistentComponents`: each worker keeps its SQLite connection open between requests. The busy
  timeout and WAL mode configured in `config/db.php` let the workers read and write the same database file.
- The container registers the RoadRunner HTTP worker and the HttpSoft PSR-17 factories.

Never write to standard output in a worker: it is the RoadRunner protocol channel. Logged request context is already
limited to the request method and user agent in `config/web.php`, because `$_SERVER` holds the environment of `rr serve`
in a worker.

See the [RoadRunner extension guide](https://yii2-framework.github.io/docs/extensions/road-runner/) for memory limits,
uploads and streaming responses.
