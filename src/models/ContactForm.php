<?php

declare(strict_types=1);

/**
 * @see https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\models;

use yii\base\Model;
use yii\mail\MailerInterface;

/**
 * Validates contact messages and sends them by email.
 */
class ContactForm extends Model
{
    public string $body = '';
    public string $email = '';
    public string $name = '';
    public string $subject = '';
    public string $verifyCode = '';

    public function attributeLabels(): array
    {
        return [
            'verifyCode' => 'Verification Code',
        ];
    }

    /**
     * Sends an email to the specified email address using the information collected by this model.
     */
    public function contact(MailerInterface $mailer, string $email, string $senderEmail, string $senderName): bool
    {
        if ($this->validate()) {
            return $mailer->compose()
                ->setTo($email)
                ->setFrom([$senderEmail => $senderName])
                ->setReplyTo([$this->email => $this->name])
                ->setSubject($this->subject)
                ->setTextBody($this->body)
                ->send();
        }

        return false;
    }

    public function rules(): array
    {
        return [
            [
                [
                    'name',
                    'email',
                    'subject',
                    'body',
                ],
                'required',
            ],
            [
                'email',
                'email',
            ],
            [
                'verifyCode',
                'captcha',
            ],
        ];
    }
}
