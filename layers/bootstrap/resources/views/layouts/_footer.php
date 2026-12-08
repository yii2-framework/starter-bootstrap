<?php

declare(strict_types=1);

use app\helpers\Params;
use yii\helpers\Html;

/**
 * @var yii\web\View $this view component instance.
 */
?>
<footer class="site-footer">
    <div class="yb-wrap site-footer-inner">
        <p class="site-footer-copy">
            <span>&copy; <?= date('Y') ?> <?= Html::encode(Params::string('app.owner')) ?></span>
            <span><?= Html::encode(Params::string('app.license')) ?></span>
        </p>
        <a class="site-footer-powered" href="<?= Html::encode(Params::url('links.framework')) ?>" rel="external">
            <span>Powered by</span>
            <?= $this->render('_logo', ['height' => 20]) ?>
            <span class="site-footer-yii">Yii Framework</span>
        </a>
    </div>
</footer>
