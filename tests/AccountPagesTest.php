<?php

declare(strict_types=1);

namespace yii2\framework\starter\bootstrap\tests;

use Yii;
use yii2\framework\starter\bootstrap\tests\support\WebTestCase;

/**
 * Functional tests for the account pages of this layer: each view of the base's contract renders with its form, and
 * the two views that take a token work with one the base issues.
 */
final class AccountPagesTest extends WebTestCase
{
    public function testEntryFormsRenderWithTheirFields(): void
    {
        $pages = [
            '/user/signup' => [
                '<form id="form-signup"',
                'name="SignupForm[username]"',
                'name="SignupForm[email]"',
                '/css/entry-forms.css',
            ],
            '/user/request-password-reset' => ['name="PasswordResetRequestForm[email]"'],
            '/user/resend-verification-email' => ['name="ResendVerificationEmailForm[email]"'],
        ];

        foreach ($pages as $uri => $fragments) {
            $response = $this->request(
                'GET',
                $uri,
            );

            self::assertSame(
                200,
                $response->statusCode,
                "'{$uri}' must answer 200.",
            );
            self::assertIsString(
                $response->content,
                'Body must be rendered.',
            );

            foreach ($fragments as $fragment) {
                self::assertStringContainsString(
                    $fragment,
                    $response->content,
                    "'{$uri}' must render '{$fragment}'.",
                );
            }
        }
    }

    public function testGuestSeesTheAccountButtonsAndNoUsersEntry(): void
    {
        $response = $this->request(
            'GET',
            '/site/about',
        );

        self::assertIsString(
            $response->content,
            'Body must be rendered.',
        );
        self::assertStringContainsString(
            'href="/user/signup">Sign up</a>',
            $response->content,
            'Sign up must be offered.',
        );
        self::assertStringContainsString(
            'href="/user/login">Login</a>',
            $response->content,
            'Login must be offered.',
        );
        self::assertStringNotContainsString(
            'href="/user/index"',
            $response->content,
            'A guest must not see the users entry.',
        );
        self::assertStringNotContainsString(
            'action="/user/logout"',
            $response->content,
            'A guest must not see the logout form.',
        );
        self::assertStringContainsString(
            'href="/site/about">About</a>',
            $response->content,
            'The entries of the base must be listed.',
        );
        self::assertStringContainsString(
            'href="/site/home#changes">What changed</a>',
            $response->content,
            'The home sections must be linked.',
        );
    }

    public function testPasswordResetViewRendersForATokenTheBaseIssued(): void
    {
        $this->request(
            'POST',
            '/user/request-password-reset',
            ['PasswordResetRequestForm' => ['email' => 'admin@example.com']]
        );

        $token = Yii::$app->getDb()
            ->createCommand("SELECT password_reset_token FROM user WHERE username = 'admin'")
            ->queryScalar();

        self::assertIsString(
            $token,
            'The base must issue a reset token.',
        );

        $response = $this->request(
            'GET',
            "/user/reset-password?token={$token}",
        );

        self::assertSame(
            200,
            $response->statusCode,
            'A valid token must open the form.',
        );
        self::assertIsString(
            $response->content,
            'Body must be rendered.',
        );
        self::assertStringContainsString(
            'name="ResetPasswordForm[password]"',
            $response->content,
            'The password field must render.',
        );
    }

    public function testSignedUpVisitorConfirmsTheEmailFromTheVerificationView(): void
    {
        $signup = $this->request(
            'POST',
            '/user/signup',
            [
                'SignupForm' => [
                    'email' => 'new@example.com',
                    'password' => 'secret-password',
                    'username' => 'newuser',
                ],
            ],
        );

        self::assertSame(
            302,
            $signup->statusCode,
            'A valid signup must redirect.',
        );

        $token = Yii::$app->getDb()
            ->createCommand("SELECT verification_token FROM user WHERE username = 'newuser'")
            ->queryScalar();

        self::assertIsString(
            $token,
            'The base must issue a verification token.',
        );

        $page = $this->request('GET', '/user/verify-email?token=' . $token);

        self::assertSame(
            200,
            $page->statusCode,
            'A valid token must open the confirmation view.',
        );
        self::assertIsString(
            $page->content,
            'Body must be rendered.',
        );
        self::assertStringContainsString(
            '<form class="entry-fields" action="/user/confirm-email?token=' . $token . '" method="post">',
            $page->content,
            'The form must post the token to the confirmation action.',
        );
        self::assertStringContainsString(
            'name="confirm-button">Confirm</button>',
            $page->content,
            'The button must render.',
        );

        $confirm = $this->request(
            'POST',
            "/user/confirm-email?token={$token}"
        );

        self::assertSame(
            302,
            $confirm->statusCode,
            'The confirmation must redirect.',
        );
    }
}
