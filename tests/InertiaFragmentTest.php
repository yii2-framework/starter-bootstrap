<?php

declare(strict_types=1);

namespace yii2\framework\starter\frontend\tests;

use app\usecases\shared\view\{InertiaViewRenderer, ViewRendererInterface};
use Closure;
use PHPForge\Debug\Capture\CapturePolicy;
use ReflectionProperty;
use PHPForge\Inertia\Debug\{InertiaCollector, InertiaPanel};
use PHPForge\Vite\Debug\{ViteCollector, VitePanel};
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Yii;
use yii\di\Container;
use yii\helpers\{ArrayHelper, FileHelper};
use yii2\framework\starter\frontend\inertia\Bootstrap;
use yii2\framework\starter\frontend\tests\Provider\InertiaLayerProvider;

use function array_keys;
use function array_replace_recursive;
use function array_walk_recursive;
use function basename;
use function copy;
use function dirname;
use function file_put_contents;
use function getenv;
use function glob;
use function is_object;
use function is_string;
use function sort;

/**
 * Tests for the configuration fragments of the `inertia-react` and `inertia-vue` layers: the glue class registration
 * of `config/bootstrap/frontend.php`, the renderer binding of `config/container/frontend.php` and the debugger panels of
 * `config/modules/debug-frontend.php`, alone and through the `config/web.php` that `yii2-framework/starter` scaffolds.
 *
 * {@see InertiaLayerProvider} for test case data providers.
 */
final class InertiaFragmentTest extends TestCase
{
    private const string SHARED = __DIR__ . '/../layers/inertia/config';

    public function testDebugFragmentMergesWithTheFragmentOfARuntimeLayer(): void
    {
        /** @var array<string, mixed> $frontend */
        $frontend = require self::SHARED . '/modules/debug-frontend.php';

        // a runtime layer owns the allowed addresses; its fragment is named after the runtime and loads later.
        $runtime = ['debug' => ['allowedIPs' => ['127.0.0.1', '::1', '172.16.0.0/12']]];
        $files = ['debug-runtime.php', 'debug-frontend.php'];

        sort($files);

        /** @var array{debug: array{allowedIPs: list<string>, collectors: array<string, mixed>, panels: array<string, string>, dispatchers: array<string, string>}} $merged */
        $merged = array_replace_recursive(['debug' => ['class' => 'yii\\debug\\Module']], $frontend, $runtime);

        self::assertSame(
            [
                ['debug-frontend.php', 'debug-runtime.php'],
                ['127.0.0.1', '::1', '172.16.0.0/12'],
                ['inertia', 'vite'],
                ['inertia' => InertiaPanel::class, 'vite' => VitePanel::class],
                ['inertia' => 'inertia', 'vite' => 'vite'],
            ],
            [
                $files,
                $merged['debug']['allowedIPs'],
                array_keys($merged['debug']['collectors']),
                $merged['debug']['panels'],
                $merged['debug']['dispatchers'],
            ],
            'The panels should merge with the addresses of the runtime layer, which load after them.',
        );
    }

    public function testDebugFragmentRegistersTheCollectorsAndPanelsWithoutInstances(): void
    {
        /** @var array{debug: array<string, array<string, mixed>>} $fragment */
        $fragment = require self::SHARED . '/modules/debug-frontend.php';

        $instances = [];

        array_walk_recursive(
            $fragment,
            static function (mixed $value) use (&$instances): void {
                if (is_object($value) && !$value instanceof Closure) {
                    $instances[] = $value::class;
                }
            },
        );

        $collector = $fragment['debug']['collectors']['inertia'] ?? null;

        self::assertSame(
            [['collectors', 'dispatchers', 'panels'], [], ViteCollector::class, true],
            [
                self::sortedKeys($fragment['debug']),
                $instances,
                $fragment['debug']['collectors']['vite'] ?? null,
                $collector instanceof Closure,
            ],
            "Only collectors, panels and dispatchers with string keys, and no 'allowedIPs', should be set.",
        );
        self::assertInstanceOf(
            InertiaCollector::class,
            $collector instanceof Closure ? $collector(new CapturePolicy()) : null,
            'The closure must build the Inertia collector.',
        );
    }

    /**
     * @param list<string> $inlineModuleProviders
     */
    #[DataProviderExternal(InertiaLayerProvider::class, 'layers')]
    public function testFragmentRegistersTheGlueClassWithTheEntryPointOfTheLayer(
        string $layer,
        string $entrypoint,
        array $inlineModuleProviders,
    ): void {
        /** @var list<array<string, mixed>> $fragment */
        $fragment = require dirname(__DIR__) . "/layers/{$layer}/config/bootstrap/frontend.php";

        self::assertSame(
            [
                [
                    'class' => Bootstrap::class,
                    '__construct()' => [
                        'entrypoint' => $entrypoint,
                        ...($inlineModuleProviders === [] ? [] : ['inlineModuleProviders' => $inlineModuleProviders]),
                    ],
                ],
            ],
            $fragment,
            'Only the glue class must be listed, with the entry point of the layer.',
        );
        self::assertSame(
            $entrypoint,
            (new ReflectionProperty(Bootstrap::class, 'entrypoint'))->getValue(Yii::createObject($fragment[0])),
            'The container must build the glue class with the entry point of the list item.',
        );
    }

    #[DataProviderExternal(InertiaLayerProvider::class, 'names')]
    public function testStarterWebConfigurationAppendsTheGlueClassAndBindsTheRenderer(string $layer): void
    {
        $config = $this->projectConfig($layer);

        $web = require "{$config}/web.php";

        self::assertIsArray(
            $web,
            'Configuration must be an array.',
        );
        self::assertSame(
            [
                'log',
                Bootstrap::class,
                InertiaViewRenderer::class,
                false,
            ],
            [
                ArrayHelper::getValue($web, 'bootstrap.0'),
                ArrayHelper::getValue($web, 'bootstrap.1.class'),
                ArrayHelper::getValue($web, ['container', 'definitions', ViewRendererInterface::class]),
                ArrayHelper::getValue($web, 'modules.debug') !== null,
            ],
            "The glue class should follow 'log', the renderer should be bound and the debugger dropped outside 'dev'.",
        );
    }

    protected function tearDown(): void
    {
        Yii::$container = new Container();

        parent::tearDown();
    }

    /**
     * Returns the `config` directory of a project built from the starter with the layer applied: the `web.php` and
     * `db.php` of the starter in `vendor/`, a `params.php` with a cookie validation key, and the fragments of the layer.
     */
    private function projectConfig(string $layer): string
    {
        $root = dirname(__DIR__);
        $token = getenv('TEST_TOKEN');
        $config = "{$root}/runtime/fragment-{$layer}" . (is_string($token) && $token !== '' ? "-{$token}" : '')
            . '/config';
        $starter = "{$root}/vendor/yii2-framework/starter/config";

        FileHelper::removeDirectory(dirname($config));

        foreach (['bootstrap', 'container', 'modules'] as $section) {
            FileHelper::createDirectory("{$config}/{$section}");
        }

        $copies = [
            "{$starter}/web.php" => "{$config}/web.php",
            "{$starter}/db.php" => "{$config}/db.php",
            "{$root}/layers/{$layer}/config/bootstrap/frontend.php" => "{$config}/bootstrap/frontend.php",
        ];

        $fragments = glob(self::SHARED . '/*/*.php');

        foreach ($fragments === false ? [] : $fragments as $file) {
            $copies[$file] = "{$config}/" . basename(dirname($file)) . '/' . basename($file);
        }

        foreach ($copies as $source => $destination) {
            if (!copy($source, $destination)) {
                throw new RuntimeException(
                    "Unable to copy '{$source}'.",
                );
            }
        }

        if (file_put_contents("{$config}/params.php", "<?php\n\nreturn ['cookieValidationKey' => 'test'];\n") === false) {
            throw new RuntimeException(
                'Unable to write params.php.',
            );
        }

        return $config;
    }

    /**
     * Returns the keys of an array in ascending order.
     *
     * @param array<string, mixed> $values
     *
     * @return list<string>
     */
    private static function sortedKeys(array $values): array
    {
        $keys = array_keys($values);

        sort($keys);

        return $keys;
    }
}
