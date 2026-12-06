<?php

declare(strict_types=1);

use app\assets\AppAsset;
use app\usecases\site\ContactForm;
use yii2\extensions\bootstrap6\ActiveForm;
use yii2\extensions\bootstrap6\Button;
use yii2\extensions\bootstrap6\enum\{Size, Theme};
use yii2\extensions\bootstrap6\Html;

/**
 * @var ContactForm $model contact form model instance.
 * @var yii\web\View $this view component instance.
 */
$this->title = 'Contact us';
$this->params['breadcrumbs'][] = 'Contact us';
$this->params['meta_description'] = 'Send a message using the contact form.';
$this->registerCssFile('@web/css/entry-forms.css', ['depends' => AppAsset::class, 'appendTimestamp' => true]);
?>
<section class="entry-form entry-contact" aria-labelledby="contact-title">
    <div class="entry-sheet">
        <header class="entry-heading">
            <h1 id="contact-title" tabindex="-1">Send a message</h1>
        </header>
        <?php $form = ActiveForm::begin([
            'id' => 'contact-form',
            'layout' => ActiveForm::LAYOUT_FLOATING,
            'options' => ['class' => 'entry-fields', 'novalidate' => true],
            'fieldConfig' => static function (ContactForm $model, string $attribute): array {
                $id = Html::getInputId($model, $attribute);

                return [
                    'options' => ['class' => 'form-field'],
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => ' ',
                        'aria-describedby' => "$id-error",
                    ],
                    'errorOptions' => ['class' => 'invalid-feedback', 'id' => "$id-error"],
                ];
            },
        ]) ?>
        <?php if ($model->hasErrors()): ?>
            <?= $form->errorSummary($model, [
                'header' => '<p>Your message was not sent.</p>',
                'class' => 'contact-errors',
                'role' => 'alert',
            ]) ?>
        <?php endif ?>
        <?= $form->field($model, 'name')->textInput([
            'autocomplete' => 'name',
            'data-focus-on-entry' => Yii::$app->request->isGet && !$model->hasErrors() ? 'true' : null,
        ]) ?>
        <?= $form->field($model, 'email')->input('email', ['autocomplete' => 'email'])->label('Email address') ?>
        <?= $form->field($model, 'phone')->input('tel', ['autocomplete' => 'tel']) ?>
        <?= $form->field($model, 'subject') ?>
        <?= $form->field($model, 'body')->textarea(['rows' => 3])->label('Message body') ?>
        <div class="contact-closing">
            <div class="entry-actions">
                <?= Button::widget([
                    'label' => 'Send message',
                    'options' => ['type' => 'submit', 'class' => 'w-100', 'name' => 'contact-button'],
                    'size' => Size::LG,
                    'theme' => Theme::PRIMARY,
                ]) ?>
            </div>
        </div>
        <?php ActiveForm::end() ?>
    </div>
</section>
