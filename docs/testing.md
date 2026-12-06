# Testing

This package is not an application, so its suite builds one: the classes, migrations, parameters and RBAC files of
`yii2-framework/starter` installed in `vendor/`, with the views and the glue class of this layer.

## Run the checks

```bash
composer tests            # PHPUnit
composer static           # PHPStan
composer ecs-check        # coding standard
composer check-dependencies
composer mutation-static  # Infection with PHPStan
```

## How the suite works

- `tests/support/config.php` describes the application. Its base path is this repository, so `resources/views` and `src`
  are the files of the layer; everything else comes from the starter.
- `tests/support/WebTestCase.php` dispatches each request to a new application inside the test process and returns the
  response. Every test class starts with an empty `runtime/tests` directory and a SQLite database migrated with the
  starter's migrations.
- CSRF is not checked, the cookie validation key is fixed and mail goes to `runtime/tests/mail`.
- Infection runs several test processes at once and gives each one a `TEST_TOKEN`; the suite then uses
  `runtime/tests-<token>`, so the processes never share a database.
- The bundles that publish npm packages (Bootstrap 6 and the fonts) are switched off: this repository installs no npm
  package. A project gets them through Foxy; see the [installation guide](installation.md).

## What is covered

| Tests                                               | Cover                                                                                                                        |
| --------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- |
| `BootstrapTest`                                     | The glue class: parameters, alias, client scripts and bundles, and that configured settings are kept.                        |
| `SiteControllerTest`, `ContactFormTest`             | Home, about, contact and error views; the alerts for success and validation messages.                                        |
| `UserLoginTest`, `AccountPagesTest`                 | Login, the users grid, the navigation for a guest and an administrator, signup, password reset and email verification views. |
| `HealthActionTest`, `QuoteActionTest`, `ParamsTest` | The two demonstration actions and the parameter reader.                                                                      |

Mutation testing covers `lib/`, the code that stays in `vendor/`. The classes under `src/` are copied into the project
and covered by the functional tests above, without a mutation gate.
