<?php

declare(strict_types=1);

use PHPForge\Debug\Capture\CapturePolicy;
use PHPForge\Inertia\Debug\{InertiaCollector, InertiaPanel};
use PHPForge\Vite\Debug\{ViteCollector, VitePanel};

// The `inertia-react` and `inertia-vue` layers of `yii2-framework/starter-frontend`: `config/web.php` merges this array
// into the `modules` section key by key, and drops the `debug` module outside the `dev` environment. It adds the
// Inertia and Vite panels to the debugger and hands each collector to the component that emits its events. Every entry
// has a string key, so a fragment of another layer merges with it; the allowed addresses stay with the runtime layer.
return [
    'debug' => [
        'collectors' => [
            // the closure receives the capture policy of the debugger, so page props and URLs are redacted with its rules.
            'inertia' => static fn(CapturePolicy $policy): InertiaCollector => new InertiaCollector(
                $policy->redact(...),
                $policy->redactUrl(...),
            ),
            'vite' => ViteCollector::class,
        ],
        'panels' => [
            'inertia' => InertiaPanel::class,
            'vite' => VitePanel::class,
        ],
        // collector ID => ID of the application component that emits its events.
        'dispatchers' => [
            'inertia' => 'inertia',
            'vite' => 'vite',
        ],
    ],
];
