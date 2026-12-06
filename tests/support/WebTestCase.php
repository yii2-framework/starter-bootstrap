<?php

declare(strict_types=1);

namespace app\tests\support;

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

/**
 * Runs the web application inside the test process.
 *
 * Each {@see request()} builds a new application from `tests/support/config.php`, dispatches one request through
 * {@see Application::run()} and returns the prepared {@see TestResponse}. Exceptions are rendered by the application
 * error handler, as a web server would show them.
 *
 * Every test class starts with an empty `runtime/tests` directory and a SQLite database migrated with the migrations in
 * `src/migrations`. Within one test, the PHP session ID is passed from one request to the next as the session cookie, so
 * flash messages and logins carry over; each test starts without a session.
 */
abstract class WebTestCase extends TestCase
{
    /**
     * @var array<mixed>
     */
    private array $server = [];
    private string|null $sessionId = null;

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();

        $runtime = self::runtimePath();

        FileHelper::removeDirectory($runtime);
        FileHelper::createDirectory("{$runtime}/assets");
        FileHelper::createDirectory("{$runtime}/sessions");

        self::createApplication();

        foreach (self::migrations() as $class) {
            $migration = new $class(['compact' => true]);

            if ($migration->up() === false) {
                throw new RuntimeException("Migration '{$class}' failed.");
            }
        }

        Yii::$app->getDb()->close();
    }

    /**
     * Dispatches one request to a new application instance and returns its response.
     *
     * @param string $method HTTP method, for example `GET`.
     * @param string $uri Request URI with an optional query string, for example `/quote?quantity=7`.
     * @param array<string, mixed> $post Body parameters of a form submission.
     */
    protected function request(string $method, string $uri, array $post = []): TestResponse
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
            'HTTP_HOST' => 'localhost',
            'QUERY_STRING' => $query,
            'REMOTE_ADDR' => '127.0.0.1',
            'REQUEST_METHOD' => $method,
            'REQUEST_URI' => $uri,
            'SCRIPT_FILENAME' => dirname(__DIR__, 2) . '/public/index.php',
            'SCRIPT_NAME' => '/index.php',
            'SERVER_NAME' => 'localhost',
            'SERVER_PORT' => '80',
        ];

        $app = self::createApplication();

        try {
            $app->run();
        } catch (Throwable $exception) {
            $app->getErrorHandler()->handleException($exception);
        }

        $response = $app->getResponse();

        if (!$response instanceof TestResponse) {
            throw new RuntimeException('The test configuration must use ' . TestResponse::class . '.');
        }

        return $response;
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

        Yii::$container = new Container();

        parent::tearDown();
    }

    private function closeSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $id = session_id();
            $this->sessionId = $id === false || $id === '' ? null : $id;

            session_write_close();
        }
    }

    private static function createApplication(): Application
    {
        $config = require __DIR__ . '/config.php';

        if (!is_array($config)) {
            throw new RuntimeException('tests/support/config.php must return an array.');
        }

        return new Application($config);
    }

    /**
     * @return list<class-string<Migration>> Migration classes in the order `./yii migrate` applies them.
     */
    private static function migrations(): array
    {
        $files = glob(dirname(__DIR__, 2) . '/src/migrations/M*.php');

        if ($files === false) {
            throw new RuntimeException('Unable to list the migrations in src/migrations.');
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

    private static function runtimePath(): string
    {
        return dirname(__DIR__, 2) . '/runtime/tests';
    }

    private static function sessionName(): string
    {
        $name = session_name();

        if ($name === false) {
            throw new RuntimeException('Unable to read the session name.');
        }

        return $name;
    }
}
