<?php

declare(strict_types=1);

/**
 * Application parameters: the values a project built from this template customises. Views read them through
 * `app\helpers\Params`, which throws when a key is missing or holds the wrong type.
 */

return [
    // seeded administrator account (`./yii migrate`).
    'admin.email' => 'admin@example.com',
    'admin.password' => 'admin',
    'admin.username' => 'admin',
    // application identity; `app.brand` is shown beside the logo and is the application name in every config file.
    'app.brand' => 'My Company',
    'app.description' => 'My Company application, built on Yii 22.0 and Bootstrap 6.',
    'app.homeLabel' => 'My Company home page',
    'app.license' => 'BSD-3-Clause',
    'app.owner' => 'My Company',
    // external link targets used by the layout and the home page; guide paths are appended to `links.docs`.
    'links.changelog' => 'https://github.com/yiisoft/yii2/blob/22.0/framework/CHANGELOG.md',
    'links.docs' => 'https://yii2-framework.github.io/docs',
    'links.framework' => 'https://www.yiiframework.com/',
    'links.upgrade' => 'https://github.com/yiisoft/yii2/blob/22.0/framework/UPGRADE-22.md',
    // mail addresses used by the contact and account flows.
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
    'supportEmail' => 'support@example.com',
    // address shown in the home page commands; keep it in step with the address that serves the application
    // (`./yii serve` listens on `localhost:8080`).
    'server.host' => 'localhost',
    'server.port' => 8080,
    // account flows.
    'user.emailVerificationTokenExpire' => 86400,
    'user.passwordMinLength' => 8,
    'user.passwordResetTokenExpire' => 3600,
];
