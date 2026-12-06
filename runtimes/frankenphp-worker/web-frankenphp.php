<?php

declare(strict_types=1);

/**
 * FrankenPHP worker configuration: `config/web.php` plus the settings that only the PSR bridge understands.
 *
 * `worker.php` loads this file; the classic entry script `public/index.php` keeps loading `config/web.php`.
 */

use HttpSoft\Message\{ResponseFactory, ServerRequestFactory, StreamFactory, UploadedFileFactory};
use Psr\Http\Message\{
    ResponseFactoryInterface,
    ServerRequestFactoryInterface,
    StreamFactoryInterface,
    UploadedFileFactoryInterface,
};

$config = require __DIR__ . '/web.php';

$config['container']['definitions'] = [
    ...$config['container']['definitions'] ?? [],
    ResponseFactoryInterface::class => ResponseFactory::class,
    ServerRequestFactoryInterface::class => ServerRequestFactory::class,
    StreamFactoryInterface::class => StreamFactory::class,
    UploadedFileFactoryInterface::class => UploadedFileFactory::class,
];

// `worker.php` lives outside the document root; Yii derives `@webroot` from the entry script, so name the classic one.
$config['components']['request']['scriptFile'] = dirname(__DIR__) . '/public/index.php';

// the bridge emits the session cookie through the PSR-7 response, so PHP must not send its own.
$config['components']['session']['useCookies'] = false;

// components reused across requests by the worker; keep `request`, `response`, `errorHandler`, `session` and `user`
// out of this list.
$config['persistentComponents'] = [
    'db',
    'cache',
];

// open the session only when a request uses it (login, flash messages, CAPTCHA); anonymous pages set no session
// cookie. The bridge still isolates the session ID of each request.
$config['useSession'] = false;

return $config;
