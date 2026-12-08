<?php

declare(strict_types=1);

use app\assets\AppAsset;
use app\helpers\Params;
use yii2\extensions\bootstrap6\ActiveForm;
use yii2\extensions\bootstrap6\Button;
use yii2\extensions\bootstrap6\enum\{Size, Theme};
use yii2\extensions\bootstrap6\Html;

/**
 * @var yii2\extensions\bootstrap6\ActiveForm $form active form instance.
 * @var app\usecases\user\SignupForm $model signup form model instance.
 * @var yii\web\View $this view component instance.
 */
$this->title = 'Create an account';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Create an account and verify your email to sign in.';

$this->registerCssFile('@web/css/entry-forms.css', ['depends' => [AppAsset::class], 'appendTimestamp' => true]);
?>
<div class="entry-form entry-signup">
    <div class="entry-sheet">
        <header class="entry-heading">
            <h1><?= Html::encode($this->title) ?></h1>
            <p>Activate your account with the link in your email.</p>
        </header>

        <?php $form = ActiveForm::begin([
            'id' => 'form-signup',
            'layout' => ActiveForm::LAYOUT_FLOATING,
            'options' => ['class' => 'entry-fields'],
            'fieldConfig' => [
                'options' => ['class' => 'form-field'],
                'inputOptions' => ['placeholder' => ' '],
            ],
        ]) ?>

        <?= $form->field($model, 'username')
            ->textInput(['autofocus' => true, 'autocomplete' => 'username', 'aria-describedby' => 'signup-username-error'])
            ->error(['id' => 'signup-username-error']) ?>
        <?= $form->field($model, 'email')
            ->input('email', ['autocomplete' => 'email', 'aria-describedby' => 'signup-email-error'])
            ->error(['id' => 'signup-email-error']) ?>
        <?= $form->field($model, 'password')
            ->passwordInput([
                'autocomplete' => 'new-password',
                'aria-describedby' => 'signup-password-hint signup-password-error',
            ])
            ->hint(
                'Use ' . Params::int('user.passwordMinLength') . ' or more characters.',
                ['id' => 'signup-password-hint'],
            )
            ->error(['id' => 'signup-password-error']) ?>

        <div class="entry-actions">
            <?= Button::widget([
                'label' => 'Create account',
                'options' => ['class' => 'w-100', 'name' => 'signup-button', 'type' => 'submit'],
                'size' => Size::LG,
                'theme' => Theme::PRIMARY,
            ]) ?>
        </div>

        <?php ActiveForm::end() ?>

        <p class="entry-footer">Already have an account? <?= Html::a('Sign in', ['/user/login']) ?></p>
    </div>
</div>
