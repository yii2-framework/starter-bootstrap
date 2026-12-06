<?php

declare(strict_types=1);

namespace app\tests;

use app\models\ContactForm;
use app\tests\support\WebTestCase;
use yii\helpers\FileHelper;

use function dirname;
use function file_get_contents;

/**
 * Functional tests for {@see ContactForm} submitted through the `site/contact` page.
 *
 * In the `test` environment the CAPTCHA action accepts the fixed verification code `testme`.
 */
final class ContactFormTest extends WebTestCase
{
    public function testEmptySubmissionShowsRequiredFieldErrors(): void
    {
        $response = $this->request('POST', '/site/contact', ['ContactForm' => []]);

        self::assertSame(200, $response->statusCode, 'Invalid form must render again.');
        self::assertIsString($response->content, 'Body must be rendered.');
        self::assertStringContainsString('Your message was not sent.', $response->content, 'Error summary must render.');

        foreach (['Name', 'Email', 'Subject', 'Body'] as $label) {
            self::assertStringContainsString("{$label} cannot be blank.", $response->content, "'{$label}' is required.");
        }
    }

    public function testInvalidEmailAndVerificationCodeAreRejected(): void
    {
        $response = $this->request(
            'POST',
            '/site/contact',
            [
                'ContactForm' => [
                    'body' => 'Hello.',
                    'email' => 'not-an-email',
                    'name' => 'Tester',
                    'subject' => 'Question',
                    'verifyCode' => 'wrong',
                ],
            ],
        );

        self::assertSame(200, $response->statusCode, 'Invalid form must render again.');
        self::assertIsString($response->content, 'Body must be rendered.');
        self::assertStringContainsString(
            'Email is not a valid email address.',
            $response->content,
            'Email format must be validated.',
        );
        self::assertStringContainsString(
            'The verification code is incorrect.',
            $response->content,
            'Verification code must be validated.',
        );
    }

    public function testValidSubmissionSendsMailAndShowsReceiptAfterRedirect(): void
    {
        $response = $this->request(
            'POST',
            '/site/contact',
            [
                'ContactForm' => [
                    'body' => 'Please call me back.',
                    'email' => 'tester@example.com',
                    'name' => 'Tester',
                    'subject' => 'Call back',
                    'verifyCode' => 'testme',
                ],
            ],
        );

        self::assertSame(302, $response->statusCode, 'Valid submission must redirect.');
        self::assertSame(
            'http://localhost/site/contact',
            $response->headers->get('Location'),
            'Redirect must reload the page.',
        );

        $mails = FileHelper::findFiles(dirname(__DIR__) . '/runtime/tests/mail', ['only' => ['*.eml']]);

        self::assertCount(1, $mails, 'One message must be saved by the file transport.');

        $path = reset($mails);

        self::assertIsString($path, 'Saved message must have a path.');

        $mail = file_get_contents($path);

        self::assertIsString($mail, 'Saved message must be readable.');
        self::assertStringContainsString('Subject: Call back', $mail, 'Saved message must carry the subject.');

        $page = $this->request('GET', '/site/contact');

        self::assertIsString($page->content, 'Body must be rendered.');
        self::assertStringContainsString(
            '<strong>Message sent.</strong>',
            $page->content,
            'Flash receipt must survive the redirect.',
        );
    }
}
