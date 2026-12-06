# FrankenPHP in classic mode

Serves this application with [FrankenPHP](https://frankenphp.dev/) like PHP-FPM does: `public/index.php` runs once per
request, so code changes apply immediately and no package has to be installed.

| File        | Copy to     | Purpose                                                       |
| ----------- | ----------- | ------------------------------------------------------------- |
| `Caddyfile` | `Caddyfile` | Plain HTTP on `127.0.0.1:8080` with `public/` as the docroot. |

## Start

Copy the configuration to the application root:

```bash
cp runtimes/frankenphp-classic/Caddyfile .
```

With a FrankenPHP binary installed, start it from the application root:

```bash
frankenphp run --config Caddyfile
```

With Docker on Linux, run the official image with the host network, so the loopback address of the `Caddyfile` is the
host's, and with your user, so the files written to `runtime/` and `public/assets/` stay yours:

```bash
docker run --rm --network host --user "$(id -u):$(id -g)" -e XDG_DATA_HOME=/tmp -e XDG_CONFIG_HOME=/tmp \
    -v "$PWD":/app -w /app dunglas/frankenphp:php8.5 frankenphp run --config /app/Caddyfile
```

The application answers at `http://127.0.0.1:8080`.

The official image does not include the `gd` or `imagick` extension, so the CAPTCHA of the contact page fails there;
build an image with one of them (`install-php-extensions gd`) to use that page. The Docker command above was tested with
`dunglas/frankenphp:php8.5` (FrankenPHP 1.14.1, PHP 8.5.13); the native binary was not.

[Back to the runtimes guide](https://github.com/yii2-framework/starter-bootstrap/blob/main/docs/runtimes.md)
