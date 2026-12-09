<?php

declare(strict_types=1);

namespace yii2\framework\starter\frontend\inertia;

use PHPForge\Vite\Asset\InlineModule;
use PHPForge\Vite\Development\InlineModuleProviderInterface;

use function json_encode;
use function sprintf;

/**
 * Provides the React Refresh preamble that `@vitejs/plugin-react` needs when the page is not served by Vite, so React
 * components update in place while the development server runs.
 *
 * The `inertia-react` layer passes this class to {@see Bootstrap}; the page loads the module only from the
 * development server, never from a build.
 *
 * @see https://vite.dev/guide/backend-integration
 */
final class ReactRefreshPreambleProvider implements InlineModuleProviderInterface
{
    public function provide(string $devServerUrl): InlineModule
    {
        return new InlineModule(
            sprintf(
                <<<'JAVASCRIPT'
                import RefreshRuntime from %s;
                RefreshRuntime.injectIntoGlobalHook(window);
                window.$RefreshReg$ = () => {};
                window.$RefreshSig$ = () => (type) => type;
                window.__vite_plugin_react_preamble_installed__ = true;
                JAVASCRIPT,
                json_encode($devServerUrl . '/@react-refresh', JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES),
            ),
        );
    }
}
