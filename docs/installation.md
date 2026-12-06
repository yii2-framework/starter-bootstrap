# Installation guide

This guide adds the Bootstrap 6 layer to an application created from [`yii2-framework/starter`][starter].

## Requirements

- An application built from `yii2-framework/starter`, with `php-forge/scaffold` `^0.4`.
- PHP `8.3` or later. On PHP 8.6 add `--ignore-platform-req=php` to the Composer commands until `ezyang/htmlpurifier`, a
  requirement of Yii 22.0, allows it.
- `npm` on the path: [`php-forge/foxy`][foxy] uses it to install Bootstrap 6 and the fonts.

## 1. Allow the Foxy plugin

```bash
composer config allow-plugins.php-forge/foxy true
```

Composer refuses to install a plugin the project has not allowed, and this layer requires Foxy. Without this line a
non-interactive `composer require` stops with `php-forge/foxy contains a Composer plugin which is blocked`.

## 2. Require the layer

```bash
composer require yii2-framework/starter-bootstrap:^0.1@dev
```

Composer installs the layer, `yii2-extensions/bootstrap6` and `yiisoft/yii2-jquery`. Foxy then merges the npm packages
they declare into the `package.json` of the project and installs them in `node_modules/`.

## 3. Add the layer to the project

```bash
vendor/bin/scaffold add yii2-framework/starter-bootstrap          # shows the plan
vendor/bin/scaffold add yii2-framework/starter-bootstrap --yes    # applies it
```

`add` lists the package in `extra.scaffold.allowed-packages` and writes its files:

| Destination                          | Mode      | Note                                                  |
| ------------------------------------ | --------- | ----------------------------------------------------- |
| `public/css/*.css`, `public/js/*.js` | `replace` | Updated until you edit them.                          |
| `public/favicon.ico`                 | `replace` | Updated until you replace it.                         |
| `.gitignore`                         | `append`  | Adds `foxy.lock` and `node_modules`; your lines stay. |

Run `composer update --lock` afterwards, as the command says, so `composer.lock` matches the changed `composer.json`.

## What needs no configuration

The package registers a bootstrap class that Yii loads from `vendor/yiisoft/extensions.php`. On every request it:

- sets the `@npm` alias to `<project>/node_modules`, unless the application defines it;
- registers the jQuery client scripts of the core validators and widgets;
- gives the Bootstrap 6 `ActiveForm` its client script, unless the application defines that class in the container;
- serves the minified Bootstrap 6 bundles, unless the application configures those bundles itself.

Nothing is added to `config/web.php`. To change one of these settings, configure it in the application; the class leaves
a configured setting alone.

## Removing the layer

```bash
vendor/bin/scaffold remove yii2-framework/starter-bootstrap --yes
vendor/bin/scaffold prune --force
composer remove yii2-framework/starter-bootstrap
```

`remove` takes the package out of `allowed-packages`; its files become orphans, and `prune --force` deletes the ones you
did not edit. The two lines added to `.gitignore` stay.

[foxy]: https://github.com/php-forge/foxy
[starter]: https://github.com/yii2-framework/starter
