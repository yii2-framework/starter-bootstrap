<?php

declare(strict_types=1);

namespace yii2\framework\starter\bootstrap;

use Yii;
use yii\base\{Application, BootstrapInterface};
use yii\jquery\Bootstrap as JqueryBootstrap;
use yii\jquery\widgets\ActiveFormClientScript;
use yii\web\Application as WebApplication;
use yii2\extensions\bootstrap6\ActiveForm;
use yii2\extensions\bootstrap6\asset\{BootstrapAsset, BootstrapPluginAsset};

use function is_array;

/**
 * Wires Bootstrap 6 into an application built from `yii2-framework/starter`, so the project needs no line for it in
 * `config/web.php`.
 *
 * Composer registers this class through the `extra.bootstrap` entry of the package and Yii runs it on every request.
 * A setting the application already configures is left as it is.
 */
final class Bootstrap implements BootstrapInterface
{
    /**
     * Registers the `@npm` alias, the jQuery client scripts, the client script of the Bootstrap 6 form and, in a web
     * application, the minified Bootstrap bundles.
     *
     * @param Application $app Application being bootstrapped.
     */
    public function bootstrap($app): void
    {
        // Foxy installs the npm packages of the asset bundles next to `vendor/`.
        if (Yii::getAlias('@npm', false) === false) {
            Yii::setAlias('@npm', $app->getBasePath() . '/node_modules');
        }

        // `yiisoft/yii2-jquery` ships no bootstrap entry of its own; its class registers the client scripts of the
        // core validators and widgets.
        (new JqueryBootstrap())->bootstrap($app);

        // The container matches a definition by exact class name, so the Bootstrap 6 form needs its own entry.
        if (!Yii::$container->has(ActiveForm::class)) {
            Yii::$container->set(ActiveForm::class, ['clientScript' => ['class' => ActiveFormClientScript::class]]);
        }

        if (!$app instanceof WebApplication) {
            return;
        }

        $assetManager = $app->getAssetManager();

        // `bundles` is `false` when the application turns asset bundles off.
        if (is_array($assetManager->bundles)) {
            // Serve the minified files in every environment; their source maps are published with them.
            $assetManager->bundles[BootstrapAsset::class] ??= ['minified' => true];
            $assetManager->bundles[BootstrapPluginAsset::class] ??= ['minified' => true];
        }
    }
}
