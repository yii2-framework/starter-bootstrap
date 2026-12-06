<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii2\extensions\bootstrap6\Breadcrumbs;

/**
 * @var string $content content to be rendered within layout.
 * @var yii\web\View $this view component instance.
 */
$this->render('head');

// pages such as the home page render full-width sections and set this parameter.
$fullWidth = ($this->params['fullWidth'] ?? false) === true;
$alerts = $this->render('component/alerts');
// the home page title is the application name; other pages append it.
$title = $this->title === null || $this->title === Yii::$app->name
    ? Yii::$app->name
    : $this->title . ' | ' . Yii::$app->name;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Html::encode(Yii::$app->language) ?>">
<head>
    <?php $this->head() ?>
    <title><?= Html::encode($title) ?></title>
</head>
<body>
<?php $this->beginBody() ?>

<a class="skip-link" href="#main">Skip to content</a>

<?= $this->render('component/menu') ?>

<main id="main" class="site-main" tabindex="-1">
<?php if ($fullWidth): ?>
    <?php if ($alerts !== ''): ?>
        <div class="yb-wrap site-alerts"><?= $alerts ?></div>
    <?php endif ?>
    <?= $content ?>
<?php else: ?>
    <div class="yb-wrap site-page">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
        <?php endif ?>
        <?= $alerts ?>
        <?= $content ?>
    </div>
<?php endif ?>
</main>

<?= $this->render('_footer') ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
