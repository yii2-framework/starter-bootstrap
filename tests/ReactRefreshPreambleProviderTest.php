<?php

declare(strict_types=1);

namespace yii2\framework\starter\frontend\tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use yii2\framework\starter\frontend\inertia\ReactRefreshPreambleProvider;

/**
 * Unit tests for {@see ReactRefreshPreambleProvider} emitting the React Refresh preamble of the development server.
 */
#[CoversClass(ReactRefreshPreambleProvider::class)]
final class ReactRefreshPreambleProviderTest extends TestCase
{
    public function testPreambleImportsTheRefreshRuntimeOfTheDevelopmentServer(): void
    {
        self::assertSame(
            <<<'JAVASCRIPT'
            import RefreshRuntime from "http://localhost:5173/@react-refresh";
            RefreshRuntime.injectIntoGlobalHook(window);
            window.$RefreshReg$ = () => {};
            window.$RefreshSig$ = () => (type) => type;
            window.__vite_plugin_react_preamble_installed__ = true;
            JAVASCRIPT,
            (new ReactRefreshPreambleProvider())->provide('http://localhost:5173')->source,
            'The preamble must import the runtime of the given server and install the hooks.',
        );
    }
}
