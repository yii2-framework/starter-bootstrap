<?php

declare(strict_types=1);

namespace yii2\framework\starter\frontend\tests\support;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use Throwable;
use Yii;
use yii\db\Migration;
use yii\di\Container;
use yii\helpers\FileHelper;
use yii\web\Application;

use function array_map;
use function basename;
use function dirname;
use function gc_collect_cycles;
use function getenv;
use function glob;
use function is_array;
use function is_string;
use function is_subclass_of;
use function parse_str;
use function parse_url;
use function session_id;
use function session_name;
use function session_status;
use function session_write_close;
use function sort;
use function str_replace;
use function strtoupper;

/**
 * Runs the web application inside the test process.
 *
 * Each {@see request()} builds a new application from {@see config()}, by default `tests/support/config.php`, dispatches
 * one request through {@see Application::run()} and returns the prepared {@see TestResponse}. Exceptions are rendered by the application
 * error handler, as a web server would show them.
 *
 * Every test class starts with an empty `runtime/tests` directory and a SQLite database migrated with the migrations of
 * `yii2-framework/starter`. Within one test, the PHP session ID is passed from one request to the next as the session cookie, so
 * flash messages and logins carry over; each test starts without a session.
 */
abstract class WebTestCase extends TestCase
{
    /**
     * Application built last, kept to close its database connection before the next one replaces it.
     */
    private static Application|null $application = null;
    /**
     * @var array<mixed>
     */
    private array $server = [];
    private string|null $sessionId = null;

    /**
     * Returns the runtime directory of the suite: database, sessions, published assets and saved mail.
     *
     * Infection runs several test processes at once and gives each one a `TEST_TOKEN`; the token keeps their
     * directories apart, so one process never deletes the database another one is using.
     */
    public static function runtimePath(): string
    {
        $token = getenv('TEST_TOKEN');

        return dirname(__DIR__, 2) . '/runtime/tests' . (is_string($token) && $token !== '' ? "-{$token}" : '');
    }

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();

        $runtime = self::runtimePath();

        // the database of the previous test class lives in this directory; Windows cannot delete it while open.
        self::closeDatabase();

        FileHelper::removeDirectory($runtime);
        FileHelper::createDirectory("{$runtime}/assets");
        FileHelper::createDirectory("{$runtime}/sessions");

        static::createApplication();

        foreach (self::migrations() as $class) {
            $migration = new $class(['compact' => true]);

            if ($migration->up() === false) {
                throw new RuntimeException(
                    "Migration '{$class}' failed.",
                );
            }
        }

        self::closeDatabase();
    }

    public static function tearDownAfterClass(): void
    {
        self::closeDatabase();

        parent::tearDownAfterClass();
    }

    /**
     * Returns the configuration of the application each request builds: by default `tests/support/config.php`, the
     * starter with the `bootstrap` layer.
     *
     * @return array<string, mixed>
     */
    protected static function config(): array
    {
        $config = require __DIR__ . '/config.php';

        if (!is_array($config)) {
            throw new RuntimeException(
                'tests/support/config.php must return an array.',
            );
        }

        /** @var array<string, mixed> $config */
        return $config;
    }

    /**
     * Builds the application of the next request and keeps it, so its database connection is closed before another one
     * replaces it.
     */
    protected static function createApplication(): Application
    {
        return self::$application = new Application(static::config());
    }

    /**
     * Dispatches one request to a new application instance and returns its response.
     *
     * @param string $method HTTP method, for example `GET`.
     * @param string $uri Request URI with an optional query string, for example `/quote?quantity=7`.
     * @param array<string, mixed> $post Body parameters of a form submission.
     * @param array<string, string> $headers Request headers by name, for example `['X-Inertia' => 'true']`.
     */
    protected function request(string $method, string $uri, array $post = [], array $headers = []): TestResponse
    {
        $this->closeSession();

        $query = parse_url($uri, PHP_URL_QUERY);
        $query = is_string($query) ? $query : '';

        $_GET = [];

        parse_str($query, $_GET);

        $_POST = $post;

        // PHP keeps the last session ID after the session is closed and ignores the cookie while an ID is set, so set
        // the ID of this test's session explicitly, or an empty one to start a new session. The data still goes
        // through the session save handler, and the cookie lets Yii detect that the request carries a session.
        session_id($this->sessionId ?? '');

        $_COOKIE = $this->sessionId === null ? [] : [self::sessionName() => $this->sessionId];

        $_SERVER = [
            ...$this->server,
            ...self::headerVariables($headers),
            'HTTP_HOST' => 'localhost',
            'QUERY_STRING' => $query,
            'REMOTE_ADDR' => '127.0.0.1',
            'REQUEST_METHOD' => $method,
            'REQUEST_URI' => $uri,
            'SCRIPT_FILENAME' => static::scriptFile(),
            'SCRIPT_NAME' => '/index.php',
            'SERVER_NAME' => 'localhost',
            'SERVER_PORT' => '80',
        ];

        // each request gets a new application; release the connection of the previous one first.
        self::closeDatabase();

        $app = static::createApplication();

        try {
            $app->run();
        } catch (Throwable $exception) {
            $app
                ->getErrorHandler()
                ->handleException($exception);
        }

        $response = $app->getResponse();

        if (!$response instanceof TestResponse) {
            throw new RuntimeException(
                'The test configuration must use ' . TestResponse::class . '.',
            );
        }

        return $response;
    }

    /**
     * Returns the entry script of the application; its directory is the web root, `@webroot`.
     */
    protected static function scriptFile(): string
    {
        return dirname(__DIR__, 2) . '/layers/bootstrap/public/index.php';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->server = $_SERVER;
        $this->sessionId = null;
    }

    protected function tearDown(): void
    {
        $this->closeSession();

        $_COOKIE = [];
        $_GET = [];
        $_POST = [];
        $_SERVER = $this->server;

        self::closeDatabase();

        Yii::$container = new Container();
        // the glue class keeps an alias that is already set, so the one of this application must not reach the next test.
        Yii::setAlias('@npm', null);

        parent::tearDown();
    }

    /**
     * Closes the database connection of the current application and collects what still refers to it.
     *
     * An application is a cycle of objects, so PHP frees its PDO instance only when the cycle is collected. Until
     * then the SQLite file and its write-ahead log stay open, and Windows refuses to delete an open file.
     */
    private static function closeDatabase(): void
    {
        if (self::$application !== null && self::$application->has('db', true)) {
            self::$application->getDb()->close();
        }

        self::$application = null;

        gc_collect_cycles();
    }

    private function closeSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $id = session_id();

            $this->sessionId = $id === false || $id === '' ? null : $id;

            session_write_close();
        }
    }

    /**
     * Returns request headers as the `$_SERVER` variables PHP sets for them.
     *
     * @param array<string, string> $headers Request headers by name.
     *
     * @return array<string, string>
     */
    private static function headerVariables(array $headers): array
    {
        $variables = [];

        foreach ($headers as $name => $value) {
            $variables['HTTP_' . strtoupper(str_replace('-', '_', $name))] = $value;
        }

        return $variables;
    }

    /**
     * @return list<class-string<Migration>> Migration classes in the order `./yii migrate` applies them.
     */
    private static function migrations(): array
    {
        $files = glob(dirname(__DIR__, 2) . '/vendor/yii2-framework/starter/src/migrations/M*.php');

        if ($files === false) {
            throw new RuntimeException(
                'Unable to list the migrations of yii2-framework/starter.',
            );
        }

        sort($files);

        $classes = [];

        foreach (array_map(static fn(string $file): string => basename($file, '.php'), $files) as $name) {
            $class = "app\\migrations\\{$name}";

            if (is_subclass_of($class, Migration::class)) {
                $classes[] = $class;
            }
        }

        return $classes;
    }

    private static function sessionName(): string
    {
        $name = session_name();

        if ($name === false) {
            throw new RuntimeException(
                'Unable to read the session name.',
            );
        }

        return $name;
    }
}
