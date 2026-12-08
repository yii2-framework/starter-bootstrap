<?php

declare(strict_types=1);

/**
 * @see https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\helpers;

use Yii;
use yii\base\InvalidConfigException;

use function array_key_exists;
use function get_debug_type;
use function is_int;
use function is_string;
use function ltrim;
use function rtrim;

/**
 * Reads typed values from the application parameters defined in `config/params.php`.
 *
 * Every accessor throws when the key is missing or holds a value of another type, so a misconfigured template fails
 * with a clear message instead of rendering an empty string.
 *
 * ```php
 * use app\helpers\Params;
 *
 * echo Params::string('app.brand');
 * echo Params::url('links.docs', 'guide/intro-whats-new/');
 * ```
 */
final class Params
{
    /**
     * Returns an integer parameter.
     *
     * @param string $key Parameter key, for example `server.port`.
     *
     * @throws InvalidConfigException if the key is missing or its value is not an `int`.
     */
    public static function int(string $key): int
    {
        $value = self::get($key);

        if (!is_int($value)) {
            throw new InvalidConfigException(
                "The application parameter \"{$key}\" must be an int, " . get_debug_type($value) . ' given.',
            );
        }

        return $value;
    }

    /**
     * Returns a non-empty string parameter.
     *
     * @param string $key Parameter key, for example `app.brand`.
     *
     * @throws InvalidConfigException if the key is missing or its value is not a non-empty `string`.
     */
    public static function string(string $key): string
    {
        $value = self::get($key);

        if (!is_string($value) || $value === '') {
            throw new InvalidConfigException(
                "The application parameter \"{$key}\" must be a non-empty string, "
                . get_debug_type($value) . ' given.',
            );
        }

        return $value;
    }

    /**
     * Returns a URL parameter, optionally with a path appended after a single `/`.
     *
     * @param string $key Parameter key holding a base URL, for example `links.docs`.
     * @param string $path Path appended to the base URL, or an empty string for the base URL itself.
     *
     * @throws InvalidConfigException if the key is missing or its value is not a non-empty `string`.
     */
    public static function url(string $key, string $path = ''): string
    {
        $base = self::string($key);

        return $path === '' ? $base : rtrim($base, '/') . '/' . ltrim($path, '/');
    }

    /**
     * @throws InvalidConfigException if the key is missing.
     */
    private static function get(string $key): mixed
    {
        $params = Yii::$app->params;

        if (!array_key_exists($key, $params)) {
            throw new InvalidConfigException(
                "The application parameter \"{$key}\" is not defined in config/params.php.",
            );
        }

        return $params[$key];
    }
}
