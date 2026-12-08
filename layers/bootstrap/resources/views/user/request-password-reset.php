<?php

declare(strict_types=1);

use yii2\extensions\bootstrap6\ActiveForm;
use yii2\extensions\bootstrap6\Button;
use yii2\extensions\bootstrap6\enum\{Size, Theme};
use yii2\extensions\bootstrap6\Html;

/**
 * @var yii2\extensions\bootstrap6\ActiveForm $form active form instance.
 * @var app\usecases\user\PasswordResetRequestForm $model password reset request form model instance.
 * @var yii\web\View $this view component instance.
 */
$this->title = 'Reset your password';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Request a password reset link to recover access to your account.';
?>
<div class="form-page site-request-password-reset">
    <div class="form-card">
        <p class="section-kicker">Account</p>
        <h1 class="form-title"><?= Html::encode($this->title) ?></h1>
        <p class="form-lead">A link to reset your password will be sent to your email.</p>

        <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form']) ?>

        <?= $form->field($model, 'email')->input('email', ['autofocus' => true, 'autocomplete' => 'email']) ?>

        <?= Button::widget(
            [
                'label' => 'Send',
                'options' => ['class' => 'w-100', 'type' => 'submit'],
                'size' => Size::LG,
                'theme' => Theme::PRIMARY,
            ],
        ) ?>

        <?php ActiveForm::end() ?>

        <p class="form-links">Remember your password? <?= Html::a('Login', ['/user/login']) ?></p>
    </div>
</div>
