<?php

declare(strict_types=1);

use app\assets\AppAsset;
use app\helpers\Params;

/**
 * @var yii\web\View $this view component instance.
 */
AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(
    ['charset' => Yii::$app->charset],
    'charset',
);
$this->registerMetaTag(
    [
        'name' => 'viewport',
        'content' => 'width=device-width, initial-scale=1',
    ],
);
// both palettes are available; `public/js/color-mode.js` sets `data-bs-theme` from the stored choice or the system.
$this->registerMetaTag(
    [
        'name' => 'color-scheme',
        'content' => 'light dark',
    ],
);
// a page may set its own description; otherwise the application description from `config/params.php` applies.
$description = $this->params['meta_description'] ?? null;
$this->registerMetaTag(
    [
        'name' => 'description',
        'content' => is_string($description) && $description !== '' ? $description : Params::string('app.description'),
    ],
    'description',
);
$this->registerLinkTag(
    [
        'rel' => 'icon',
        'type' => 'image/x-icon',
        'href' => Yii::getAlias('@web/favicon.ico'),
    ],
);
