<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\web\HttpException;

/**
 * @var string $message error message.
 * @var string $name error name.
 * @var \Throwable $exception exception instance.
 * @var yii\web\View $this view component instance.
 */
$this->title = $name;
$statusCode = $exception instanceof HttpException ? $exception->statusCode : 500;
?>
<div class="message-page site-error">
    <p class="message-code"><?= Html::encode($statusCode) ?></p>
    <h1 class="message-title"><?= Html::encode($message) ?></h1>

    <p class="message-text">
        The above error occurred while the Web server was processing your request.
        Please contact us if you think this is a server error. Thank you.
    </p>

    <p><?= Html::a('Go to the home page', Yii::$app->homeUrl, ['class' => 'btn-outline theme-primary btn-lg']) ?></p>
</div>
