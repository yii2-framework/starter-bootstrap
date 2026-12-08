<?php

declare(strict_types=1);

/**
 * @see https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\widgets;

use Yii;
use yii\base\InlineAction;
use yii\base\ViewEvent;
use yii\base\Widget;
use yii\helpers\Html;
use yii\web\View;

/**
 * Renders values of the current request as one definition row: method and path, route, action, elapsed time, peak
 * memory, PHP and Yii versions, and the ID of the process that served the request.
 *
 * Elapsed time and peak memory are written as placeholders and filled in when the layout finishes rendering, as late
 * as the view layer allows:
 *
 * - Elapsed time is measured from `REQUEST_TIME_FLOAT`, which PHP sets for each request and the RoadRunner PSR-7
 *   worker refreshes for each request it handles.
 * - Peak memory covers this request only when the application resets the counter with `memory_reset_peak_usage()` at
 *   `beforeRequest`, as `config/web.php` does; otherwise it is the peak of a process that may serve several requests.
 */
final class LiveRequest extends Widget
{
    private const string ELAPSED = '<!--live-request:elapsed-->';
    private const string MEMORY = '<!--live-request:memory-->';

    public function run(): string
    {
        $view = $this->getView();
        $controller = Yii::$app->controller;
        $request = Yii::$app->getRequest();

        $action = $controller?->action;
        $actionLabel = match (true) {
            $controller !== null && $action instanceof InlineAction
                => $this->shortName($controller::class) . '::' . $action->actionMethod . '()',
            $action !== null => $this->shortName($action::class) . '::run()',
            default => '',
        };
        $layoutFile = $controller?->findLayoutFile($view) ?? false;

        $this->registerLateValues($view, is_string($layoutFile) ? $layoutFile : (string) $view->getViewFile());

        $code = static fn(string $text): string => Html::tag('code', Html::encode($text));
        $facts = [
            'Request' => $code($request->getMethod() . ' ' . explode('?', $request->getUrl(), 2)[0]),
            'Route' => $code($controller?->getRoute() ?? ''),
            'Action' => $code($actionLabel),
            'Rendered in' => self::ELAPSED,
            'Peak memory' => self::MEMORY,
            'PHP' => Html::encode(PHP_VERSION),
            'Yii' => Html::encode(Yii::getVersion()),
            getenv('RR_MODE') !== false ? 'RoadRunner worker' : 'Process' => 'PID ' . Html::encode((string) getmypid()),
        ];

        $list = '';

        foreach ($facts as $term => $definition) {
            $list .= Html::tag('div', Html::tag('dt', Html::encode($term)) . Html::tag('dd', $definition)) . "\n";
        }

        return Html::tag(
            'div',
            Html::tag(
                'p',
                'Elapsed time runs from the start of this request through layout rendering. Peak memory is measured '
                . 'in the PHP process. The PID identifies the process that served the request.',
                ['class' => 'live-intro', 'id' => $this->getId() . '-intro'],
            )
            . Html::tag('dl', "\n" . $list, ['class' => 'live-facts']),
            ['class' => 'live-request', 'role' => 'group', 'aria-labelledby' => $this->getId() . '-intro'],
        );
    }

    /**
     * Fills the elapsed time and peak memory placeholders once the given file has been rendered.
     */
    private function registerLateValues(View $view, string $file): void
    {
        $view->on(
            View::EVENT_AFTER_RENDER,
            static function (ViewEvent $event) use ($file): void {
                if ($event->viewFile !== $file) {
                    return;
                }

                $start = $_SERVER['REQUEST_TIME_FLOAT'] ?? null;
                $elapsed = is_float($start) || is_int($start)
                    ? sprintf('%.1f ms', (microtime(true) - $start) * 1000)
                    : 'n/a';

                $event->output = strtr(
                    $event->output,
                    [
                        self::ELAPSED => Html::encode($elapsed),
                        self::MEMORY => Html::encode(sprintf('%.1f MB', memory_get_peak_usage() / 1048576)),
                    ],
                );
            },
        );
    }

    private function shortName(string $class): string
    {
        $position = strrpos($class, '\\');

        return $position === false ? $class : substr($class, $position + 1);
    }
}
