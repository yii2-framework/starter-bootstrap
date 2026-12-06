<?php

declare(strict_types=1);

/**
 * @see https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Loads the homepage styles and progressive enhancements for the native quote form and selectable agent prompt.
 */
final class HomeAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/home.css',
    ];
    public $depends = [
        AppAsset::class,
    ];
    public $js = [
        'js/endpoint-console.js',
        'js/copy-prompt.js',
    ];
    public $jsOptions = [
        'defer' => true,
    ];
}
