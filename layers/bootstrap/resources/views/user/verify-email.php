<?php

declare(strict_types=1);

use app\assets\AppAsset;
use yii2\extensions\bootstrap6\Button;
use yii2\extensions\bootstrap6\enum\{Size, Theme};
use yii2\extensions\bootstrap6\Html;

/**
 * @var app\usecases\shared\user\VerifyEmailForm $model verify email form model instance.
 * @var string $token verification token, kept across the post and the redirect.
 * @var yii\web\View $this view component instance.
 */
$this->title = 'Confirm email';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Confirm the email address of your account.';

$this->registerCssFile('@web/css/entry-forms.css', ['depends' => [AppAsset::class], 'appendTimestamp' => true]);
?>
<div class="entry-form entry-verify-email">
    <div class="entry-sheet">
        <header class="entry-heading">
            <h1><?= Html::encode($this->title) ?></h1>
            <p>Select the button below to confirm your email address.</p>
        </header>

        <?= Html::beginForm(['/user/confirm-email', 'token' => $token], 'post', ['class' => 'entry-fields']) ?>
        <div class="entry-actions">
            <?= Button::widget([
                'label' => 'Confirm',
                'options' => ['class' => 'w-100', 'name' => 'confirm-button', 'type' => 'submit'],
                'size' => Size::LG,
                'theme' => Theme::PRIMARY,
            ]) ?>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>
