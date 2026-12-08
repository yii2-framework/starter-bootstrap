<?php

declare(strict_types=1);

use yii2\framework\starter\frontend\bootstrap\Bootstrap;

// The `bootstrap` layer of `yii2-framework/starter-frontend`: `config/web.php` appends this list to the application
// `bootstrap` list, so Yii runs the class on every web request. It sets the default parameters of the views, the `@npm`
// alias, the jQuery client scripts, the client script of the Bootstrap 6 form and the minified Bootstrap bundles, and
// leaves a setting the application configures as it is.
return [
    Bootstrap::class,
];
