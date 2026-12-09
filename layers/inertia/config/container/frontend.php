<?php

declare(strict_types=1);

use app\usecases\shared\view\{InertiaViewRenderer, ViewRendererInterface};

// The `inertia-react` and `inertia-vue` layers of `yii2-framework/starter-frontend`: `config/web.php` merges this array
// into the `container` section, after its own definitions, so every action renders its view as an Inertia page.
return [
    'definitions' => [
        ViewRendererInterface::class => InertiaViewRenderer::class,
    ],
];
