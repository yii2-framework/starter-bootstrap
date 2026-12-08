# Testing

This package is not an application, so its suite builds one: the classes, migrations, parameters and RBAC files of
`yii2-framework/starter` installed in `vendor/`, with the files of the `bootstrap` layer and the glue class it
registers.

## Run the checks

```bash
composer tests            # PHPUnit
composer static           # PHPStan
composer ecs-check        # coding standard
composer check-dependencies
composer mutation-static  # Infection with PHPStan
```

The suite needs a starter whose `config/web.php` reads the `config/bootstrap/` extension point.

## How the suite works

- `tests/support/config.php` describes the application. Its base path is `layers/bootstrap`, so `resources/views` and
  `src` are the files of the layer; everything else comes from the starter. Its `bootstrap` list is the one
  `layers/bootstrap/config/bootstrap/frontend.php` returns, as in a project.
- `tests/support/WebTestCase.php` dispatches each request to a new application inside the test process and returns the
  response. Every test class starts with an empty `runtime/tests` directory and a SQLite database migrated with the
  starter's migrations.
- CSRF is not checked, the cookie validation key is fixed and mail goes to `runtime/tests/mail`.
- Infection runs several test processes at once and gives each one a `TEST_TOKEN`; the suite then uses
  `runtime/tests-<token>`, so the processes never share a database.
- The bundles that publish npm packages (Bootstrap 6 and the fonts) are switched off: this repository installs no npm
  package. A project gets them through Foxy; see the [installation guide](installation.md).
- `yii2-extensions/bootstrap6` and `yiisoft/yii2-jquery` are development requirements here: a project gets them from the
  `composer` section of the layer. `composer-require-checker.json` lists the five classes of those packages the glue
  class uses, for that reason.

## What is covered

| Tests                                               | Cover                                                                                                                        |
| --------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- |
| `BootstrapTest`                                     | The glue class: parameters, alias, client scripts and bundles, and that configured settings are kept.                        |
| `FrontendFragmentTest`                              | `config/bootstrap/frontend.php` of the layer, alone and appended to the `bootstrap` list by the starter's `config/web.php`.  |
| `SiteControllerTest`, `ContactFormTest`             | Home, about, contact and error views; the alerts for success and validation messages.                                        |
| `UserLoginTest`, `AccountPagesTest`                 | Login, the users grid, the navigation for a guest and an administrator, signup, password reset and email verification views. |
| `HealthActionTest`, `QuoteActionTest`, `ParamsTest` | The two demonstration actions and the parameter reader.                                                                      |

Mutation testing covers `lib/`, the code that stays in `vendor/`. The classes under `layers/bootstrap/src/` are copied
into the project and covered by the functional tests above, without a mutation gate.
