<?php

declare(strict_types=1);

use app\assets\AppAsset;
use app\models\ContactForm;
use yii\captcha\Captcha;
use yii2\extensions\bootstrap6\ActiveForm;
use yii2\extensions\bootstrap6\Alert;
use yii2\extensions\bootstrap6\Button;
use yii2\extensions\bootstrap6\enum\{Size, Theme};
use yii2\extensions\bootstrap6\Html;

/**
 * @var ContactForm $model contact form model instance.
 * @var yii\web\View $this view component instance.
 */
$receipt = Yii::$app->request->isGet ? Yii::$app->session->getFlash('contactReceipt', null, true) : null;
$this->title = is_string($receipt) ? 'Message sent' : 'Contact us';
$this->params['breadcrumbs'][] = 'Contact us';
$this->params['meta_description'] = 'Send a message using the contact form.';
$this->registerCssFile('@web/css/entry-forms.css', ['depends' => AppAsset::class, 'appendTimestamp' => true]);
?>
<section class="entry-form entry-contact" aria-labelledby="contact-title">
    <?php if (is_string($receipt)): ?>
        <?= Alert::widget([
            'options' => [
                'id' => 'contact-receipt',
                'class' => 'contact-receipt',
                'role' => 'status',
                'tabindex' => -1,
            ],
            'body' => Html::tag('p', '<strong>Message sent.</strong> ' . Html::encode($receipt))
                . '<noscript>' . Html::a('Dismiss', '#contact-title', ['aria-label' => 'Dismiss confirmation'])
                . '</noscript>',
            'closeButton' => [
                'class' => 'contact-receipt-close',
                'aria-label' => 'Dismiss confirmation',
                'label' => '<span aria-hidden="true">×</span>',
            ],
            'theme' => Theme::SUCCESS,
        ]) ?>
    <?php endif ?>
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
        <?= $form->field($model, 'subject') ?>
        <?= $form->field($model, 'body')->textarea(['rows' => 3])->label('Message body') ?>
        <div class="contact-closing">
            <?= $form->field($model, 'verifyCode', ['template' => "{input}\n{error}"])->widget(Captcha::class, [
                'imageOptions' => ['alt' => 'Verification challenge'],
                'options' => [
                    'aria-required' => 'true',
                    'autocomplete' => 'off',
                    'spellcheck' => 'false',
                    // Yii rotates a correct challenge even if another field or the transport fails.
                    'value' => '',
                ],
                'template' => '<div class="contact-code"><div class="contact-challenge">{image}'
                    . '<button hidden type="button" class="contact-refresh" aria-label="Refresh verification image" '
                    . 'title="Refresh verification image"><svg width="18" height="18" viewBox="0 0 24 24" '
                    . 'fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" '
                    . 'stroke-linejoin="round" aria-hidden="true" focusable="false">'
                    . '<path d="M20 7v5h-5M19.5 12a7.5 7.5 0 1 0-1.9 5"/></svg></button></div>'
                    . '<div class="form-floating">'
                    . Html::activeLabel($model, 'verifyCode', ['label' => 'Verification code'])
                    . '{input}</div></div>',
            ]) ?>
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
        <?php $this->registerJs(<<<'JS'
const refreshButton = document.querySelector('#contact-form .contact-refresh');
const captchaImage = document.getElementById('contactform-verifycode-image');
refreshButton.hidden = false;
refreshButton.addEventListener('click', () => captchaImage.click());

const receipt = document.getElementById('contact-receipt');
const nameField = document.querySelector('#contact-form [data-focus-on-entry]');
const navigation = performance.getEntriesByType('navigation')[0];
if (receipt) {
    receipt.addEventListener('closed.bs.alert', () => {
        document.getElementById('contact-title').focus({preventScroll: true});
    });
}
if (navigation?.type === 'navigate' && !location.hash && document.activeElement === document.body) {
    if (receipt) {
        receipt.focus({preventScroll: true});
    } else if (
        nameField && matchMedia('(min-width: 64rem)').matches
        && (navigator.maxTouchPoints === 0 || matchMedia('(pointer: fine)').matches)
    ) {
        nameField.focus({preventScroll: true});
    }
}
JS); ?>
    </div>
</section>
