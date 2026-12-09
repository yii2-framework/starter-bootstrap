<?php

declare(strict_types=1);

use yii2\framework\starter\frontend\inertia\{Bootstrap, ReactRefreshPreambleProvider};

// The `inertia-react` layer of `yii2-framework/starter-frontend`: `config/web.php` appends this list to the application
// `bootstrap` list, so Yii runs the class on every web request. It registers the `inertia` and `vite` components, the
// shared props and the asset version, and loads `resources/js/app.jsx` from the Vite development server while
// `npm run dev` runs, with the React Refresh preamble, or from `public/build` otherwise.
return [
    [
        'class' => Bootstrap::class,
        '__construct()' => [
            'entrypoint' => 'resources/js/app.jsx',
            'inlineModuleProviders' => [ReactRefreshPreambleProvider::class],
        ],
    ],
];
