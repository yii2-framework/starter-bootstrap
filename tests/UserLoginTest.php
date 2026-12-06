<?php

declare(strict_types=1);

namespace yii2\framework\starter\bootstrap\tests;

use app\controllers\UserController;
use app\models\LoginForm;
use yii2\framework\starter\bootstrap\tests\support\WebTestCase;

/**
 * Functional tests for the login flow of {@see UserController} and {@see LoginForm}, using the administrator account
 * seeded by the migrations (`admin` / `admin`).
 */
final class UserLoginTest extends WebTestCase
{
    public function testAdministratorLogsInAndOpensUsersPage(): void
    {
        $login = $this->request(
            'POST',
            '/user/login',
            [
                'LoginForm' => [
                    'password' => 'admin',
                    'username' => 'admin',
                ],
            ],
        );

        self::assertSame(
            302,
            $login->statusCode,
            'Successful login must redirect.',
        );
        self::assertSame(
            'http://localhost/',
            $login->headers->get('Location'),
            'Redirect must point to the home page.',
        );

        $users = $this->request(
            'GET',
            '/user/index',
        );

        self::assertSame(
            200,
            $users->statusCode,
            'Session must keep the administrator logged in.',
        );
        self::assertIsString(
            $users->content,
            'Body must be rendered.',
        );
        self::assertStringContainsString(
            'admin@example.com',
            $users->content,
            'Grid must list the seeded user.',
        );
        self::assertStringContainsString(
            'Logout (admin)',
            $users->content,
            'Header must show the identity.',
        );
    }

    public function testGuestIsRedirectedFromUsersPageToLogin(): void
    {
        $response = $this->request(
            'GET',
            '/user/index',
        );

        self::assertSame(
            302,
            $response->statusCode,
            'Guest must be redirected.',
        );
        self::assertSame(
            'http://localhost/user/login',
            $response->headers->get('Location'),
            'Redirect must point to the login page.',
        );
    }

    public function testLoginPageRendersForm(): void
    {
        $response = $this->request(
            'GET',
            '/user/login',
        );

        self::assertSame(
            200,
            $response->statusCode,
            "Status code must be '200'.",
        );
        self::assertIsString(
            $response->content,
            'Body must be rendered.',
        );
        self::assertStringContainsString(
            '<form id="login-form"',
            $response->content,
            'Login form must render.',
        );
    }

    public function testWrongPasswordIsRejected(): void
    {
        $response = $this->request(
            'POST',
            '/user/login',
            [
                'LoginForm' => [
                    'password' => 'wrong-password',
                    'username' => 'admin',
                ],
            ],
        );

        self::assertSame(
            302,
            $response->statusCode,
            'Failed login must redirect back to the form.',
        );

        $page = $this->request(
            'GET',
            '/user/login',
        );

        self::assertIsString(
            $page->content,
            'Body must be rendered.',
        );
        self::assertMatchesRegularExpression(
            '~<div id="flash-errors-0" class="alert theme-danger" role="alert">\\s*Incorrect username or password\\.~',
            $page->content,
            'The validation message must be shown as a danger alert.',
        );
        self::assertStringNotContainsString(
            'Logout (admin)',
            $page->content,
            'User must stay a guest.',
        );
    }
}
