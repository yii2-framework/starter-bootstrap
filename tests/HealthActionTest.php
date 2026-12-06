<?php

declare(strict_types=1);

namespace yii2\framework\starter\bootstrap\tests;

use app\controllers\HealthAction;
use yii2\framework\starter\bootstrap\tests\support\WebTestCase;

/**
 * Functional tests for the standalone {@see HealthAction} served at `/health`.
 */
final class HealthActionTest extends WebTestCase
{
    public function testHealthReportsDatabaseRoundTrip(): void
    {
        $response = $this->request(
            'GET',
            '/health',
        );

        self::assertSame(
            200,
            $response->statusCode,
            "Status code must be '200'.",
        );
        self::assertSame(
            '{"status":"ok","db":true}',
            $response->content,
            'Database query must succeed.',
        );
    }
}
