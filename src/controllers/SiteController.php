<?php

declare(strict_types=1);

/**
 * @see https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\controllers;

use app\models\ContactForm;
use Yii;
use yii\captcha\CaptchaAction;
use yii\mail\BaseMailer;
use yii\mail\MailerInterface;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * Handles the home, contact, and error pages.
 */
final class SiteController extends Controller
{
    public function __construct($id, $module, private readonly MailerInterface $mailer, $config = [])
    {
        parent::__construct($id, $module, $config);
    }

    /**
     * Displays contact page.
     */
    public function actionContact(): Response|string
    {
        $model = new ContactForm();

        /** @var array<string, mixed> $post */
        $post = $this->request->post();
        $params = Yii::$app->params;

        if ($model->load($post)) {
            $sent = $model->contact($this->mailer, $params['adminEmail'], $params['senderEmail'], $params['senderName']);

            if ($sent) {
                $receipt = $this->mailer instanceof BaseMailer && $this->mailer->useFileTransport
                    ? 'Your message was saved to the local mail folder.'
                    : 'Thank you for getting in touch.';
                Yii::$app->session->setFlash('contactReceipt', $receipt);

                return $this->refresh();
            }

            if (!$model->hasErrors()) {
                $model->addError('', 'We could not send your message. Please try again.');
            }
        }

        return $this->render('contact', ['model' => $model]);
    }

    /**
     * Displays homepage.
     */
    public function actionIndex(): string
    {
        return $this->render('index');
    }

    public function actions(): array
    {
        return [
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }
}
