<?php

declare(strict_types=1);

use app\helpers\Params;
use yii\helpers\Html;

/**
 * @var yii\web\View $this view component instance.
 */
$this->title = 'About';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'About this application.';
?>
<div class="site-about">
    <div class="page-head">
        <h1 class="page-title"><?= Html::encode($this->title) ?></h1>
        <p class="page-lead"><?= Html::encode(Params::string('app.description')) ?></p>
    </div>
</div>
