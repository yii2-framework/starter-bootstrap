<?php

declare(strict_types=1);

/**
 * Web application configuration for the PHPUnit suite: `config/web.php` with its own runtime directory and SQLite
 * database under `runtime/tests`, a fixed cookie validation key, no CSRF check and a response kept in memory.
 */

use app\tests\support\TestResponse;
use yii\helpers\ArrayHelper;

$web = require dirname(__DIR__, 2) . '/config/web.php';

if (!is_array($web)) {
    throw new RuntimeException('config/web.php must return an array.');
}

return ArrayHelper::merge(
    $web,
    [
        'id' => 'app-tests',
        'components' => [
            'assetManager' => [
                'basePath' => '@runtime/assets',
                'baseUrl' => '/assets',
            ],
            'db' => [
                'dsn' => 'sqlite:@runtime/db.sqlite',
            ],
            'errorHandler' => [
                // keep the output buffers that PHPUnit opened, and return instead of calling `exit()`.
                'discardExistingOutput' => false,
                'silentExitOnException' => true,
            ],
            'request' => [
                'cookieValidationKey' => 'test-cookie-validation-key',
                'enableCsrfValidation' => false,
            ],
            'response' => [
                'class' => TestResponse::class,
            ],
            'security' => [
                // the lowest bcrypt cost keeps the password checks fast.
                'passwordHashCost' => 4,
            ],
            'session' => [
                'savePath' => '@runtime/sessions',
            ],
        ],
        'runtimePath' => dirname(__DIR__, 2) . '/runtime/tests',
    ],
);
