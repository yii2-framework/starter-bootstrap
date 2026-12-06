<?php

declare(strict_types=1);

namespace yii2\framework\starter\bootstrap\tests\support;

use yii\web\Response;

/**
 * Prepares the response like {@see Response::send()} but keeps headers, cookies and body in memory, so a test can
 * inspect them after the request.
 */
final class TestResponse extends Response
{
    protected function sendContent(): void {}

    protected function sendHeaders(): void {}
}
