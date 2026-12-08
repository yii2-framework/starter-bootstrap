<?php

declare(strict_types=1);

use app\usecases\shared\view\FlashMessages;
use yii2\extensions\bootstrap6\Alert;
use yii2\extensions\bootstrap6\enum\Theme;
use yii2\extensions\bootstrap6\Html;

/**
 * Flash messages as Bootstrap 6 alerts. The base application decides which messages are pending and how the actions
 * store them; this view only draws them.
 *
 * @var yii\web\View $this view component instance.
 */
$themes = [
    'success' => Theme::SUCCESS,
    'error' => Theme::DANGER,
    'errors' => Theme::DANGER,
];

foreach (FlashMessages::collect(Yii::$app->session) as $index => $group) {
    // the alert body is rendered as raw HTML, so every message is encoded first.
    $messages = array_map(Html::encode(...), $group['messages']);

    echo Alert::widget(
        [
            'body' => count($messages) === 1
                ? $messages[0]
                : Html::ul($messages, ['class' => 'mb-0', 'encode' => false]),
            'options' => ['id' => "flash-{$group['level']}-{$index}"],
            'theme' => $themes[$group['level']],
        ],
    );
}
