# Installation guide

## System requirements

- [`PHP`](https://www.php.net/downloads) 8.3 or higher with the `ctype`, `mbstring`, `pdo_sqlite`, `tokenizer` and
  `zlib` extensions.
- `gd` with FreeType support, or `imagick` with PNG support, for the CAPTCHA of the contact page.
- `intl` for the development dependencies (the debug toolbar).
- [`Composer`](https://getcomposer.org/download/) for dependency management.
- [`Yii2`](https://github.com/yiisoft/yii2/tree/22.0) 22.0 development branch, installed by Composer.

No database server, Node.js or Docker is needed: the application stores its data in SQLite, and Foxy installs the
Bootstrap 6, jQuery and font packages from the npm registry with PHP alone (`config.foxy.manager` is `native`).

## Create the project

```bash
composer create-project yii2-framework/starter-bootstrap:^0.1@dev my-app
```

After the packages are installed, Composer runs the Yii installer hooks of `composer.json`:

- `config/web.php` receives a random `request.cookieValidationKey`. `composer install` fills the key again whenever it
  is empty.
- `runtime/` and `public/assets/` become writable by the owner and group (`0775`), and `yii` becomes executable.

The project's `composer.json` keeps `minimum-stability: stable` and flags only the packages that have no compatible
release with `@dev`: `yiisoft/yii2`, `yiisoft/yii2-jquery`, `yiisoft/yii2-symfonymailer` and, for development,
`yiisoft/yii2-gii`.

## Prepare the database

```bash
./yii migrate
```

The migrations in `src/migrations` create the `user` table in `runtime/db.sqlite` and seed an administrator from the
`admin.*` values of `config/params.php` (`admin` / `admin` by default). Change these values before running the
migrations on a server that other people can reach.

## Start the application

```bash
./yii serve
```

`./yii serve` starts PHP's built-in web server at `http://localhost:8080` with `public/` as the document root; pass
another address as an argument, for example `./yii serve 127.0.0.1:8081`. For Apache, PHP-FPM, FrankenPHP and
RoadRunner, see the [runtimes guide](runtimes.md).

## Production checklist

- Remove the `YII_DEBUG` and `YII_ENV` definitions from `public/index.php`, so the defaults (`false` and `prod`) apply.
- Install without development dependencies: `composer install --no-dev --optimize-autoloader`.
- Keep `runtime/` and `public/assets/` writable by the web server user, and the rest of the project read-only.
- Change the seeded administrator password.

[Back to documentation](../README.md#documentation)
