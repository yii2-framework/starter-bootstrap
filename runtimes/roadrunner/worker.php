<?php

declare(strict_types=1);

use yii2\extensions\psrbridge\http\Application;
use yii2\extensions\roadrunner\RoadRunner;

// RoadRunner worker entry script, started by `./rr serve` through `server.command` in `.rr.yaml`. The classic entry
// script `public/index.php` stays in place, so Apache, PHP-FPM and `./yii serve` keep working.
// Standard output is the RoadRunner protocol channel: never `echo` here, write diagnostics to `STDERR`.

// comment out the following two lines when deployed to production
defined('YII_DEBUG') || define('YII_DEBUG', true);
defined('YII_ENV') || define('YII_ENV', 'dev');

require __DIR__ . '/vendor/autoload.php';

$config = require __DIR__ . '/config/web-roadrunner.php';

exit((new RoadRunner(new Application($config)))->run());
