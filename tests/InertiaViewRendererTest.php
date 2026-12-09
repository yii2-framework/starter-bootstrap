<?php

declare(strict_types=1);

namespace yii2\framework\starter\frontend\tests;

use app\usecases\shared\view\InertiaViewRenderer;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;
use yii2\framework\starter\frontend\tests\Provider\InertiaViewRendererProvider;

use function array_keys;
use function basename;
use function dirname;
use function glob;
use function is_file;
use function sort;

/**
 * Unit tests for {@see InertiaViewRenderer} mapping the view contract of `yii2-framework/starter` to the page
 * components of both clients and rejecting views and parameters it cannot render.
 *
 * {@see InertiaViewRendererProvider} for test case data providers.
 */
final class InertiaViewRendererTest extends TestCase
{
    public function testEveryComponentHasAPageInBothClients(): void
    {
        $missing = [];

        foreach (InertiaViewRenderer::COMPONENTS as $component) {
            foreach (['inertia-react' => 'jsx', 'inertia-vue' => 'vue'] as $layer => $extension) {
                $page = dirname(__DIR__) . "/layers/{$layer}/resources/js/Pages/{$component}.{$extension}";

                if (!is_file($page)) {
                    $missing[] = "{$layer}: {$component}";
                }
            }
        }

        self::assertSame(
            [],
            $missing,
            'Every mapped component must exist in both clients.',
        );
    }

    public function testEveryViewOfTheStarterIsMapped(): void
    {
        $views = [];

        foreach (['site', 'user'] as $directory) {
            $files = glob(dirname(__DIR__) . "/vendor/yii2-framework/starter/resources/views/{$directory}/*.php");

            foreach ($files === false ? [] : $files as $file) {
                $views[] = "{$directory}/" . basename($file, '.php');
            }
        }

        $mapped = array_keys(InertiaViewRenderer::COMPONENTS);

        sort($views);
        sort($mapped);

        self::assertSame(
            $views,
            $mapped,
            'The map must name exactly the views of the starter.',
        );
    }

    /**
     * @param array<string, mixed> $params
     */
    #[DataProviderExternal(InertiaViewRendererProvider::class, 'invalidViews')]
    public function testThrowInvalidArgumentExceptionForAViewItCannotRender(
        string $view,
        array $params,
        string $message,
    ): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        (new InertiaViewRenderer())->render($view, $params);
    }
}
