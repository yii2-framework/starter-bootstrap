<?php

declare(strict_types=1);

use yii2\extensions\bootstrap6\ActiveForm;
use yii2\extensions\bootstrap6\Button;
use yii2\extensions\bootstrap6\enum\{Size, Theme};
use yii2\extensions\bootstrap6\Html;

/**
 * @var yii2\extensions\bootstrap6\ActiveForm $form active form instance.
 * @var app\usecases\user\ResetPasswordForm $model reset password form model instance.
 * @var yii\web\View $this view component instance.
 */
$this->title = 'Set your new password';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Set a new password for your account.';
?>
<div class="form-page site-reset-password">
    <div class="form-card">
        <p class="section-kicker">Account</p>
        <h1 class="form-title"><?= Html::encode($this->title) ?></h1>
        <p class="form-lead">Choose a new password for your account.</p>

        <?php $form = ActiveForm::begin(['id' => 'reset-password-form']) ?>

        <?= $form->field($model, 'password')
            ->passwordInput(['autofocus' => true, 'autocomplete' => 'new-password'])
            ->label('New password') ?>

        <?= Button::widget(
            [
                'label' => 'Save',
                'options' => ['class' => 'w-100', 'type' => 'submit'],
                'size' => Size::LG,
                'theme' => Theme::PRIMARY,
            ],
        ) ?>

        <?php ActiveForm::end() ?>
    </div>
</div>
