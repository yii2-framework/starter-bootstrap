<?php

declare(strict_types=1);

namespace yii2\framework\starter\bootstrap\tests;

use app\controllers\QuoteAction;
use yii2\framework\starter\bootstrap\tests\support\WebTestCase;

/**
 * Functional tests for the standalone {@see QuoteAction} served at `/quote`.
 */
final class QuoteActionTest extends WebTestCase
{
    public function testInvalidQuantityIsRejectedAsJsonBeforeRunExecutes(): void
    {
        $response = $this->request(
            'GET',
            '/quote?quantity=abc',
        );

        self::assertSame(
            400,
            $response->statusCode,
            'Binding error must be a Bad Request.',
        );
        self::assertSame(
            'application/json; charset=UTF-8',
            $response->headers->get('Content-Type'),
            'Binding error must be rendered as JSON.',
        );
        self::assertIsString(
            $response->content,
            'Body must be rendered.',
        );
        self::assertStringContainsString(
            'Invalid data received for parameter \"quantity\".',
            $response->content,
            'Message must name the parameter.',
        );
    }

    public function testMethodOtherThanGetIsNotAllowed(): void
    {
        $response = $this->request(
            'POST',
            '/quote?quantity=7',
        );

        self::assertSame(
            405,
            $response->statusCode,
            'POST must be rejected.',
        );
        self::assertSame(
            'GET, HEAD',
            $response->headers->get('Allow'),
            'Allowed methods must be announced.',
        );
    }

    public function testQuantityBelowOneIsRejected(): void
    {
        $response = $this->request(
            'GET',
            '/quote?quantity=0',
        );

        self::assertSame(
            400,
            $response->statusCode,
            'Range check must be a Bad Request.',
        );
        self::assertIsString(
            $response->content,
            'Body must be rendered.',
        );
        self::assertStringContainsString(
            "The quantity must be at least '1'.",
            $response->content,
            'Message must explain the range.',
        );
    }

    public function testValidQuantityReturnsJsonQuote(): void
    {
        $response = $this->request(
            'GET',
            '/quote?quantity=7',
        );

        self::assertSame(
            200,
            $response->statusCode,
            "Status code must be '200'.",
        );
        self::assertSame(
            '{"quantity":7,"unitPrice":1250,"total":8750,"currency":"cents"}',
            $response->content,
            'Total must be quantity times the unit price.',
        );
    }
}
