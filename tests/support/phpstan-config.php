<?php

declare(strict_types=1);

/**
 * Application description for `yii2-extensions/phpstan`: the web configuration, analyzed as a web application.
 */

use yii\web\Application;

// PHPStan may require this description before its `bootstrapFiles`; load the autoloader and constants first.
require_once dirname(__DIR__) . '/bootstrap.php';

$web = require dirname(__DIR__, 2) . '/config/web.php';

if (!is_array($web)) {
    throw new RuntimeException('config/web.php must return an array.');
}

return [
    ...$web,
    'phpstan' => [
        'application_type' => Application::class,
    ],
];
