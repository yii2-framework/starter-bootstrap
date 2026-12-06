<?php

declare(strict_types=1);

use app\assets\AppAsset;
use yii2\extensions\bootstrap6\ActiveForm;
use yii2\extensions\bootstrap6\Button;
use yii2\extensions\bootstrap6\enum\{Size, Theme};
use yii2\extensions\bootstrap6\Html;

/**
 * @var yii2\extensions\bootstrap6\ActiveForm $form active form instance.
 * @var app\usecases\user\LoginForm $model login form model instance.
 * @var yii\web\View $this view component instance.
 */
$this->title = 'Sign in';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Sign in to your account with your username and password.';

$this->registerCssFile('@web/css/entry-forms.css', ['depends' => [AppAsset::class], 'appendTimestamp' => true]);
?>
<div class="entry-form entry-login">
    <div class="entry-sheet">
        <header class="entry-heading">
            <h1><?= Html::encode($this->title) ?></h1>
            <p>Use the username you registered with.</p>
        </header>

        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'layout' => ActiveForm::LAYOUT_FLOATING,
            'options' => ['class' => 'entry-fields'],
            'fieldConfig' => [
                'options' => ['class' => 'form-field'],
                'inputOptions' => ['placeholder' => ' '],
            ],
        ]) ?>

        <?= $form->field($model, 'username')
            ->textInput(['autofocus' => true, 'autocomplete' => 'username', 'aria-describedby' => 'login-username-error'])
            ->error(['id' => 'login-username-error']) ?>
        <?= $form->field($model, 'password')
            ->passwordInput(['autocomplete' => 'current-password', 'aria-describedby' => 'login-password-error'])
            ->error(['id' => 'login-password-error']) ?>
        <?= $form->field($model, 'rememberMe')
            ->checkbox(['label' => 'Remember me', 'aria-describedby' => 'login-remember-error'])
            ->error(['id' => 'login-remember-error']) ?>

        <div class="entry-actions">
            <?= Button::widget([
                'label' => 'Sign in',
                'options' => ['class' => 'w-100', 'name' => 'login-button', 'type' => 'submit'],
                'size' => Size::LG,
                'theme' => Theme::PRIMARY,
            ]) ?>
        </div>

        <?php ActiveForm::end() ?>

        <div class="entry-footer">
            <p>New here? <?= Html::a('Create an account', ['/user/signup']) ?></p>
            <p class="entry-links">
                <?= Html::a('Forgot password?', ['/user/request-password-reset']) ?>
                <?= Html::a('Resend verification email', ['/user/resend-verification-email']) ?>
            </p>
        </div>
    </div>
</div>
