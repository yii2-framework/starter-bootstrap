<?php

declare(strict_types=1);

namespace yii2\framework\starter\bootstrap\tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Yii;
use yii\console\Application as ConsoleApplication;
use yii\di\Container;
use yii\jquery\widgets\ActiveFormClientScript;
use yii\web\Application as WebApplication;
use yii\widgets\ActiveForm as CoreActiveForm;
use yii2\extensions\bootstrap6\ActiveForm;
use yii2\extensions\bootstrap6\asset\{BootstrapAsset, BootstrapPluginAsset};
use yii2\framework\starter\bootstrap\Bootstrap;

use function sys_get_temp_dir;

/**
 * Unit tests for {@see Bootstrap} wiring Bootstrap 6 into an application without a configuration line.
 */
#[CoversClass(Bootstrap::class)]
final class BootstrapTest extends TestCase
{
    public function testConsoleApplicationGetsTheAliasAndTheClientScriptsButNoAssetManager(): void
    {
        $app = new ConsoleApplication(['id' => 'console', 'basePath' => sys_get_temp_dir()]);

        (new Bootstrap())->bootstrap($app);

        self::assertSame(
            [sys_get_temp_dir() . '/node_modules', true, false],
            [Yii::getAlias('@npm'), Yii::$container->has(ActiveForm::class), $app->has('assetManager', true)],
            'A console application should get the alias and the definitions, and no asset manager.',
        );
    }

    public function testSettingsTheApplicationAlreadyConfiguresAreKept(): void
    {
        $app = $this->webApplication(
            [
                'aliases' => ['@npm' => '/custom/node_modules'],
                'components' => [
                    'assetManager' => [
                        'bundles' => [
                            BootstrapAsset::class => ['minified' => false],
                            BootstrapPluginAsset::class => false,
                        ],
                    ],
                ],
                'container' => ['definitions' => [ActiveForm::class => ['options' => ['class' => 'mine']]]],
            ],
        );

        (new Bootstrap())->bootstrap($app);

        self::assertSame(
            [
                '/custom/node_modules',
                ['options' => ['class' => 'mine'], 'class' => ActiveForm::class],
                [BootstrapAsset::class => ['minified' => false], BootstrapPluginAsset::class => false],
            ],
            [
                Yii::getAlias('@npm'),
                Yii::$container->getDefinitions()[ActiveForm::class] ?? null,
                $app->getAssetManager()->bundles,
            ],
            'The alias, the form definition and the bundles the application configures should stay as they are.',
        );
    }

    public function testWebApplicationGetsTheAliasTheClientScriptsAndTheMinifiedBundles(): void
    {
        $app = $this->webApplication();

        (new Bootstrap())->bootstrap($app);

        $definitions = Yii::$container->getDefinitions();

        self::assertSame(
            [
                sys_get_temp_dir() . '/node_modules',
                ['clientScript' => ['class' => ActiveFormClientScript::class], 'class' => ActiveForm::class],
                ['clientScript' => ['class' => ActiveFormClientScript::class], 'class' => CoreActiveForm::class],
                [BootstrapAsset::class => ['minified' => true], BootstrapPluginAsset::class => ['minified' => true]],
            ],
            [
                Yii::getAlias('@npm'),
                $definitions[ActiveForm::class] ?? null,
                $definitions[CoreActiveForm::class] ?? null,
                $app->getAssetManager()->bundles,
            ],
            'The alias, both form definitions and the two minified bundles should be registered.',
        );
    }

    public function testWebApplicationThatTurnsBundlesOffIsLeftAlone(): void
    {
        $app = $this->webApplication(['components' => ['assetManager' => ['bundles' => false]]]);

        (new Bootstrap())->bootstrap($app);

        self::assertFalse(
            $app->getAssetManager()->bundles,
            "An application that sets 'bundles' to 'false' should keep it.",
        );
    }

    protected function tearDown(): void
    {
        Yii::$container = new Container();

        Yii::setAlias('@npm', null);

        parent::tearDown();
    }

    /**
     * Returns a web application with the given configuration on top of the minimum one.
     *
     * @param array<string, mixed> $config Configuration that extends or replaces the minimum one.
     */
    private function webApplication(array $config = []): WebApplication
    {
        $components = $config['components'] ?? [];

        unset($config['components']);

        return new WebApplication(
            [
                'id' => 'web',
                'basePath' => sys_get_temp_dir(),
                'components' => [
                    'assetManager' => ['basePath' => sys_get_temp_dir(), 'baseUrl' => '/assets'],
                    'request' => ['cookieValidationKey' => 'test', 'scriptFile' => __FILE__, 'scriptUrl' => '/'],
                    ...(is_array($components) ? $components : []),
                ],
                ...$config,
            ],
        );
    }
}
