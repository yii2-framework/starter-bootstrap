<?php

declare(strict_types=1);

namespace yii2\framework\starter\bootstrap\tests;

use app\usecases\site\ContactForm;
use yii\helpers\FileHelper;
use yii2\framework\starter\bootstrap\tests\support\WebTestCase;

use function dirname;
use function file_get_contents;
use function reset;

/**
 * Functional tests for {@see ContactForm} submitted through the `site/contact` page of this layer.
 *
 * The base action redirects after every submission and stores the outcome in a flash, which the layout of this layer
 * shows as an alert.
 */
final class ContactFormTest extends WebTestCase
{
    public function testEmptySubmissionShowsEveryRequiredFieldErrorInOneAlert(): void
    {
        $response = $this->request(
            'POST',
            '/site/contact',
            ['ContactForm' => ['name' => '']],
        );

        self::assertSame(
            302,
            $response->statusCode,
            'An invalid submission must redirect back to the form.',
        );

        $page = $this->request(
            'GET',
            '/site/contact',
        );

        self::assertIsString(
            $page->content,
            'Body must be rendered.',
        );
        self::assertStringContainsString(
            '<div id="flash-errors-0" class="alert theme-danger" role="alert">',
            $page->content,
            'The validation messages must be shown as a danger alert.',
        );

        foreach (['Name', 'Email', 'Phone', 'Subject', 'Body'] as $label) {
            self::assertStringContainsString(
                "<li>{$label} cannot be blank.</li>",
                $page->content,
                "'{$label}' is required.",
            );
        }
    }

    public function testMarkupInAMessageIsEncoded(): void
    {
        $this->request(
            'POST',
            '/site/contact',
            [
                'ContactForm' => [
                    'body' => 'Hello.',
                    'email' => 'not-an-email',
                    'name' => 'Tester',
                    'phone' => '<b>123</b>',
                    'subject' => 'Question',
                ],
            ],
        );

        $page = $this->request(
            'GET',
            '/site/contact',
        );

        self::assertIsString(
            $page->content,
            'Body must be rendered.',
        );
        self::assertStringContainsString(
            '<li>Email is not a valid email address.</li>',
            $page->content,
            'Email format must be validated.',
        );
        self::assertStringContainsString(
            '<li>Phone number must match (999) 999-9999 format.</li>',
            $page->content,
            'Phone format must be validated.',
        );
        self::assertStringNotContainsString(
            '<b>123</b>',
            $page->content,
            'A submitted value must never reach the page as markup.',
        );
    }

    public function testValidSubmissionSendsMailAndShowsTheConfirmationAfterRedirect(): void
    {
        $response = $this->request(
            'POST',
            '/site/contact',
            [
                'ContactForm' => [
                    'body' => 'Please call me back.',
                    'email' => 'tester@example.com',
                    'name' => 'Tester',
                    'phone' => '(555) 123-4567',
                    'subject' => 'Call back',
                ],
            ],
        );

        self::assertSame(
            302,
            $response->statusCode,
            'Valid submission must redirect.',
        );
        self::assertSame(
            'http://localhost/site/contact',
            $response->headers->get('Location'),
            'Redirect must reload the page.',
        );

        $mails = FileHelper::findFiles(dirname(__DIR__) . '/runtime/tests/mail', ['only' => ['*.eml']]);

        self::assertCount(
            1,
            $mails,
            'One message must be saved by the file transport.',
        );

        $path = reset($mails);

        self::assertIsString(
            $path,
            'Saved message must have a path.',
        );

        $mail = file_get_contents($path);

        self::assertIsString(
            $mail,
            'Saved message must be readable.',
        );
        self::assertStringContainsString(
            'Subject: Call back',
            $mail,
            'Saved message must carry the subject.',
        );

        $page = $this->request(
            'GET',
            '/site/contact',
        );

        self::assertIsString(
            $page->content,
            'Body must be rendered.',
        );
        self::assertMatchesRegularExpression(
            '~<div id="flash-success-0" class="alert theme-success" role="alert">\\s*Thank you for contacting us\\.~',
            $page->content,
            'The confirmation must survive the redirect as a success alert.',
        );

        $again = $this->request(
            'GET',
            '/site/contact',
        );

        self::assertIsString(
            $again->content,
            'Body must be rendered.',
        );
        self::assertStringNotContainsString(
            'flash-success-0',
            $again->content,
            'The confirmation must be shown once.',
        );
    }
}
