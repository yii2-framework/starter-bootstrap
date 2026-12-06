<?php

declare(strict_types=1);

/**
 * @see https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\controllers;

use yii\db\Connection;
use yii\filters\VerbFilter;
use yii\web\Action;
use yii\web\Response;

/**
 * Answers the route `health` with a JSON status that includes a database round trip.
 *
 * The application discovers this standalone action through `actionNamespace`; no controller hosts it. `run()` receives
 * the `response` and `db` application components, matched by parameter name and type. Only `GET` and `HEAD` are
 * accepted; other methods receive `405 Method Not Allowed`.
 */
final class HealthAction extends Action
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['*' => ['GET', 'HEAD']],
            ],
        ];
    }

    public function run(Response $response, Connection $db): Response
    {
        $response->format = Response::FORMAT_JSON;
        $response->data = [
            'status' => 'ok',
            'db' => (int) $db->createCommand('SELECT 1')->queryScalar() === 1,
        ];

        return $response;
    }
}
