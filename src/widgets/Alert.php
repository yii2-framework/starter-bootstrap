<?php

declare(strict_types=1);

/**
 * @see https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\widgets;

use Stringable;
use Yii;
use yii\base\InvalidArgumentException;
use yii2\extensions\bootstrap6\Alert as BootstrapAlert;
use yii2\extensions\bootstrap6\enum\Theme;
use yii2\extensions\bootstrap6\Html;
use yii2\extensions\bootstrap6\Widget;

/**
 * Renders the session flash messages as Bootstrap 6 alerts, in the order they were assigned with `setFlash()`.
 *
 * Messages are HTML-encoded before they reach the alert body, which Bootstrap 6 renders as raw HTML. The widget renders
 * nothing and does not open the session when the request carries no session ID.
 *
 * ```php
 * Yii::$app->session->setFlash('error', 'This is the message');
 * Yii::$app->session->setFlash('success', ['Saved.', 'Mail sent.']);
 * ```
 */
final class Alert extends Widget
{
    /**
     * @var array<string, Theme> the alert theme for each session flash key.
     */
    public array $alertTypes = [
        'error' => Theme::DANGER,
        'danger' => Theme::DANGER,
        'success' => Theme::SUCCESS,
        'info' => Theme::INFO,
        'warning' => Theme::WARNING,
    ];
    /**
     * @var array<string, mixed> the options for rendering the close button tag.
     */
    public array $closeButton = [];

    /**
     * @throws InvalidArgumentException if a flash message is neither a scalar nor a {@see Stringable} object.
     */
    public function run(): void
    {
        $session = Yii::$app->session;

        if (!$session->getIsActive() && !$session->getHasSessionId()) {
            return;
        }

        foreach ($this->alertTypes as $type => $theme) {
            $flash = $session->getFlash($type);

            foreach ((array) $flash as $i => $message) {
                if (!is_scalar($message) && !$message instanceof Stringable) {
                    throw new InvalidArgumentException(
                        "The flash message \"{$type}\" must be a string or a list of strings, "
                        . get_debug_type($message) . ' given.',
                    );
                }

                echo BootstrapAlert::widget(
                    [
                        'body' => Html::encode((string) $message),
                        'closeButton' => $this->closeButton,
                        'options' => [
                            ...$this->options,
                            'id' => $this->getId() . '-' . $type . '-' . $i,
                        ],
                        'theme' => $theme,
                    ],
                );
            }

            $session->removeFlash($type);
        }
    }
}
