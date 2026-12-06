<?php

declare(strict_types=1);

/**
 * @see https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\controllers;

use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;
use yii\web\Action;
use yii\web\BadRequestHttpException;
use yii\web\Response;

/**
 * Answers the route `quote` with the price of `quantity` units, as JSON.
 *
 * Demonstrates the typed parameter binding of standalone actions: `?quantity=7` is coerced to the integer `7`, while a
 * missing or non-integer `quantity` is rejected with `400 Bad Request` before `run()` executes. Only `GET` and `HEAD`
 * are accepted.
 *
 * The response format is set to JSON before the parameters are bound, so error responses, including the `400` for an
 * invalid `quantity`, are JSON as well.
 */
final class QuoteAction extends Action
{
    /**
     * Price of one unit, in cents.
     */
    public const int UNIT_PRICE = 1250;

    public function behaviors(): array
    {
        return [
            // runs before parameter binding, so the error handler renders binding errors as JSON too.
            'contentNegotiator' => [
                'class' => ContentNegotiator::class,
                'formats' => ['application/json' => Response::FORMAT_JSON],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['*' => ['GET', 'HEAD']],
            ],
        ];
    }

    /**
     * @throws BadRequestHttpException if `quantity` is lower than `1`.
     */
    public function run(int $quantity, Response $response): Response
    {
        if ($quantity < 1) {
            throw new BadRequestHttpException(
                "The quantity must be at least '1'.",
            );
        }

        $response->format = Response::FORMAT_JSON;

        $response->data = [
            'quantity' => $quantity,
            'unitPrice' => self::UNIT_PRICE,
            'total' => $quantity * self::UNIT_PRICE,
            'currency' => 'cents',
        ];

        return $response;
    }
}
