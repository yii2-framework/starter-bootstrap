<?php

declare(strict_types=1);

namespace yii2\framework\starter\frontend\tests\Provider;

use RuntimeException;
use yii2\framework\starter\frontend\tests\InertiaViewRendererTest;

/**
 * Data provider for {@see InertiaViewRendererTest} test cases.
 *
 * Provides the views and parameters the renderer rejects, with the message of each rejection.
 */
final class InertiaViewRendererProvider
{
    /**
     * @return array<string, array{string, array<string, mixed>, string}>
     */
    public static function invalidViews(): array
    {
        return [
            'error without a throwable' => [
                'site/error',
                ['exception' => 'boom', 'message' => 'Boom.', 'name' => 'Error'],
                "The 'site/error' view requires a Throwable 'exception' parameter.",
            ],
            'error without a name' => [
                'site/error',
                ['exception' => new RuntimeException('Boom.'), 'message' => 'Boom.'],
                "The view requires a string 'name' parameter.",
            ],
            'token page without a token' => [
                'user/reset-password',
                [],
                "The view requires a string 'token' parameter.",
            ],
            'unknown view' => [
                'site/missing',
                [],
                "No Inertia page component is mapped for the 'site/missing' view.",
            ],
            'users page without a data provider' => [
                'user/index',
                ['searchModel' => null],
                "The 'user/index' view requires an ActiveDataProvider 'dataProvider' and a UserSearch 'searchModel'.",
            ],
        ];
    }
}
