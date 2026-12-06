<?php

declare(strict_types=1);

use yii2\extensions\bootstrap6\ActiveForm;
use yii2\extensions\bootstrap6\Button;
use yii2\extensions\bootstrap6\enum\{Size, Theme};
use yii2\extensions\bootstrap6\Html;

/**
 * @var yii2\extensions\bootstrap6\ActiveForm $form active form instance.
 * @var app\usecases\user\ResendVerificationEmailForm $model resend verification email form model instance.
 * @var yii\web\View $this view component instance.
 */
$this->title = 'Resend verification email';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Resend the verification email to confirm your account.';
?>
<div class="form-page site-resend-verification-email">
    <div class="form-card">
        <p class="section-kicker">Account</p>
        <h1 class="form-title"><?= Html::encode($this->title) ?></h1>
        <p class="form-lead">Enter your email to receive a new verification link.</p>

        <?php $form = ActiveForm::begin(['id' => 'resend-verification-email-form']) ?>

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

        <p class="form-links">Already verified? <?= Html::a('Login', ['/user/login']) ?></p>
    </div>
</div>
