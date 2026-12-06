<?php

declare(strict_types=1);

use app\models\User;
use yii\caching\FileCache;
use yii\jquery\Bootstrap;
use yii\jquery\widgets\ActiveFormClientScript;
use yii\log\FileTarget;
use yii\mail\MailerInterface;
use yii\rbac\PhpManager;
use yii\symfonymailer\Mailer;
use yii2\extensions\bootstrap6\ActiveForm;
use yii2\extensions\bootstrap6\asset\{BootstrapAsset, BootstrapPluginAsset};

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'app',
    'name' => $params['app.brand'],
    // standalone actions: the route `health` resolves to `app\controllers\HealthAction` when no controller matches.
    'actionNamespace' => 'app\\controllers',
    'aliases' => [
        '@npm' => dirname(__DIR__) . '/node_modules',
    ],
    'basePath' => dirname(__DIR__),
    'bootstrap' => [
        'log',
        Bootstrap::class,
    ],
    'components' => [
        'assetManager' => [
            'bundles' => [
                // serve the minified Bootstrap files in every environment; the source maps are published with them.
                BootstrapAsset::class => [
                    'minified' => true,
                ],
                BootstrapPluginAsset::class => [
                    'minified' => true,
                ],
            ],
        ],
        'authManager' => [
            'class' => PhpManager::class,
        ],
        'cache' => [
            'class' => FileCache::class,
        ],
        'db' => $db,
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => FileTarget::class,
                    'levels' => [
                        'error',
                        'warning',
                    ],
                    // log only the request values needed for diagnosis: the default context includes `$_POST` (form
                    // passwords) and `$_SERVER`, which holds the process environment under `php -S` and worker runtimes.
                    'logVars' => [
                        '_SERVER.REQUEST_METHOD',
                        '_SERVER.HTTP_USER_AGENT',
                    ],
                ],
            ],
        ],
        'mailer' => MailerInterface::class,
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => '',
        ],
        'session' => [
            // reject session IDs the server did not issue.
            'useStrictMode' => true,
        ],
        'urlManager' => [
            // `/site/contact` instead of `/index.php?r=site%2Fcontact`; Apache needs the rewrite rules in
            // `public/.htaccess`, `php -S`, `./yii serve` and FrankenPHP fall back to `index.php` on their own.
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            // the home page is `/`, so the navigation links to its sections (`/#changes`) stay on the same document.
            'rules' => [
                '' => 'site/index',
            ],
        ],
        'user' => [
            'identityClass' => User::class,
            'enableAutoLogin' => true,
            'loginUrl' => [
                'user/login',
            ],
        ],
    ],
    'container' => [
        'definitions' => [
            // `yii\jquery\Bootstrap` registers the client strategy for `yii\widgets\ActiveForm` only; DI defaults are
            // keyed by exact class name, so the Bootstrap 6 subclass needs its own entry for client-side validation.
            ActiveForm::class => [
                'clientScript' => [
                    'class' => ActiveFormClientScript::class,
                ],
            ],
        ],
        'singletons' => [
            MailerInterface::class => [
                'class' => Mailer::class,
                // send all mails to a file by default.
                'useFileTransport' => true,
                'viewPath' => '@app/resources/mail',
            ],
        ],
    ],
    'controllerNamespace' => 'app\\controllers',
    // resets the peak memory counter, so `memory_get_peak_usage()` covers this request also in a process that serves
    // several requests.
    'on beforeRequest' => static function (): void {
        memory_reset_peak_usage();
    },
    'params' => $params,
    'viewPath' => dirname(__DIR__) . '/resources/views',
];

if (YII_ENV === 'dev') {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules'] = [
        'debug' => [
            'class' => \yii\debug\Module::class,
            // uncomment the following to add your IP if you are not connecting from localhost.
            //'allowedIPs' => ['127.0.0.1', '::1'],
        ],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => \yii\gii\Module::class,
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
