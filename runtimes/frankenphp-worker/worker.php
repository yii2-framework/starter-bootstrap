<?php

declare(strict_types=1);

use yii2\extensions\frankenphp\FrankenPHP;
use yii2\extensions\psrbridge\http\Application;

// FrankenPHP worker script, started by the `worker` directive of the `Caddyfile` and kept in memory between requests.
// The classic entry script `public/index.php` stays in place, so Apache, PHP-FPM and `./yii serve` keep working.

// comment out the following two lines when deployed to production
defined('YII_DEBUG') || define('YII_DEBUG', true);
defined('YII_ENV') || define('YII_ENV', 'dev');

require __DIR__ . '/vendor/autoload.php';

$config = require __DIR__ . '/config/web-frankenphp.php';

// no exit(): FrankenPHP reports a worker script that exits with a non-zero status as a crash instead of restarting it.
(new FrankenPHP(new Application($config)))->run();
