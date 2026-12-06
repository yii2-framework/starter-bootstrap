<?php

declare(strict_types=1);

namespace yii2\framework\starter\bootstrap\tests;

use app\helpers\Params;
use PHPUnit\Framework\TestCase;
use Yii;
use yii\base\InvalidConfigException;
use yii\di\Container;
use yii\web\Application;

use function dirname;

/**
 * Unit tests for the typed application parameter accessors of {@see Params}.
 */
final class ParamsTest extends TestCase
{
    public function testReturnsTypedValues(): void
    {
        self::assertSame(
            8080,
            Params::int('server.port'),
            "Integer must be returned as 'int'.",
        );
        self::assertSame(
            'My Company',
            Params::string('app.brand'),
            'String must be returned unchanged.',
        );
    }

    public function testThrowInvalidConfigExceptionForEmptyString(): void
    {
        $this->expectException(InvalidConfigException::class);
        $this->expectExceptionMessage(
            'The application parameter "empty" must be a non-empty string, string given.',
        );

        Params::string('empty');
    }

    public function testThrowInvalidConfigExceptionForStringWhereIntIsExpected(): void
    {
        $this->expectException(InvalidConfigException::class);
        $this->expectExceptionMessage(
            'The application parameter "app.brand" must be an int, string given.',
        );

        Params::int('app.brand');
    }

    public function testThrowInvalidConfigExceptionWhenKeyIsMissing(): void
    {
        $this->expectException(InvalidConfigException::class);
        $this->expectExceptionMessage(
            'The application parameter "missing" is not defined in config/params.php.',
        );

        Params::string('missing');
    }

    public function testUrlJoinsPathWithOneSlash(): void
    {
        self::assertSame(
            'https://example.com/docs/',
            Params::url('links.base'),
            'Base URL must be returned as is.',
        );
        self::assertSame(
            'https://example.com/docs/guide/',
            Params::url('links.base', '/guide/'),
            'Path must be joined with one slash.',
        );
    }

    protected function setUp(): void
    {
        parent::setUp();

        new Application(
            [
                'id' => 'params-test',
                'basePath' => dirname(__DIR__),
                'params' => [
                    'app.brand' => 'My Company',
                    'empty' => '',
                    'links.base' => 'https://example.com/docs/',
                    'server.port' => 8080,
                ],
            ],
        );
    }

    protected function tearDown(): void
    {
        Yii::$container = new Container();

        parent::tearDown();
    }
}
