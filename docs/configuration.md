# Configuration guide

The application reads its configuration from PHP files in `config/`. The web and console applications share the database
and the parameters.

| File                 | Loaded by                              | Contents                                           |
| -------------------- | -------------------------------------- | -------------------------------------------------- |
| `config/web.php`     | `public/index.php`                     | Web application, components and the dev modules.   |
| `config/console.php` | `./yii`                                | Console application, migrations and `serve`.       |
| `config/db.php`      | `config/web.php`, `config/console.php` | SQLite connection.                                 |
| `config/params.php`  | `config/web.php`, `config/console.php` | Brand, links, mail addresses and account settings. |

`config/web.php` contains only settings that `yii\web\Application` understands. A worker runtime adds its own settings
in a separate file that loads `config/web.php`; see the [runtimes guide](runtimes.md).

## Application parameters

`config/params.php` holds the values a project usually changes first: the brand shown beside the logo (`app.brand`), the
meta description, the footer owner and license, the seeded administrator (`admin.*`), the mail addresses of the contact
and account flows, and the token lifetimes. Views read them through `app\helpers\Params`, which throws
`yii\base\InvalidConfigException` when a key is missing or holds a value of another type.

## Database

`config/db.php` connects to `runtime/db.sqlite` and prepares the file for several PHP processes that use it at the same
time (PHP-FPM children, FrankenPHP threads, RoadRunner workers):

- `PDO::ATTR_TIMEOUT` (`10` seconds) is the SQLite busy timeout: a process waits for a lock held by another one instead
  of failing with `database is locked`.
- An `afterOpen` handler switches the file to write-ahead logging (`journal_mode = WAL`), so readers continue while one
  process writes, and sets `synchronous = NORMAL`. WAL creates `db.sqlite-wal` and `db.sqlite-shm` next to the database,
  so the web server user needs write access to `runtime/`, not only to the file.

The handler runs only for SQLite connections. To use another database, replace `dsn` and add `username` and `password`;
keep credentials out of the DSN, because Yii logs the DSN when it opens the connection.

## Security settings

- `request.cookieValidationKey` signs the cookies. The Composer installer generates it when the value is empty; keep it
  secret and different in each environment.
- `session.useStrictMode` makes PHP reject session IDs that the server did not issue.
- The file log target records only `$_SERVER['REQUEST_METHOD']` and `$_SERVER['HTTP_USER_AGENT']` as context. Yii's
  default context also contains `$_POST`, with the submitted passwords, and the whole `$_SERVER`, which holds the
  process environment under `php -S` and worker runtimes. The console log target records no context.

## URLs

`urlManager` enables pretty URLs without the entry script name (`/site/contact`). PHP's built-in server, FrankenPHP and
RoadRunner route unknown paths to the application on their own; Apache uses the rewrite rules in `public/.htaccess`, and
nginx needs an equivalent `try_files` rule that falls back to `/index.php`.

## Mail

The mailer is the `yii\symfonymailer\Mailer` singleton of the container with `useFileTransport` enabled: messages are
written to `runtime/mail` instead of being sent. Configure a transport and disable `useFileTransport` to deliver mail.

## Access control

`authManager` is `yii\rbac\PhpManager`, which reads the roles and permissions from `rbac/`. The `admin` role, assigned
to the user with ID `1` (the seeded administrator), grants the `viewUsers` permission that the users grid requires.

## Development modules

When `YII_ENV` is `dev`, `config/web.php` enables the debug toolbar of `yii2-extensions/debug` and the Gii code
generator. Both are development dependencies and are reachable from localhost only unless `allowedIPs` is changed.

[Back to documentation](../README.md#documentation)
