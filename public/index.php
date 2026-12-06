<?php

declare(strict_types=1);

// classic entry script for Apache, PHP-FPM, FrankenPHP in classic mode, `php -S` and `./yii serve`.
// worker runtimes start the application from their own entry script; see `runtimes/`.

// comment out the following two lines when deployed to production
defined('YII_DEBUG') || define('YII_DEBUG', true);
defined('YII_ENV') || define('YII_ENV', 'dev');

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../config/web.php';

(new yii\web\Application($config))->run();
