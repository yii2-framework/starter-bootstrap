<?php

declare(strict_types=1);

/**
 * @see https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\assets;

use yii\web\AssetBundle;
use yii\web\View;

/**
 * Self-hosts the Bricolage Grotesque, Instrument Sans and JetBrains Mono variable fonts installed by Foxy from the
 * `@fontsource-variable/*` npm packages.
 *
 * The bundle publishes only the Latin and Latin Extended `wght` subsets, declares them with `font-display: swap` in an
 * inline stylesheet, and preloads the Latin files listed in {@see PRELOAD}. The browser downloads a Latin Extended file
 * only when the page contains a character in its `unicode-range`.
 */
final class FontAsset extends AssetBundle
{
    /**
     * Font faces as `[family, weight range, file, unicode-range]`, copied from the `index.css` file of each package.
     */
    private const array FACES = [
        [
            'Bricolage Grotesque Variable',
            '200 800',
            'bricolage-grotesque/files/bricolage-grotesque-latin-ext-wght-normal.woff2',
            self::LATIN_EXT,
        ],
        [
            'Bricolage Grotesque Variable',
            '200 800',
            'bricolage-grotesque/files/bricolage-grotesque-latin-wght-normal.woff2',
            self::LATIN,
        ],
        [
            'Instrument Sans Variable',
            '400 700',
            'instrument-sans/files/instrument-sans-latin-ext-wght-normal.woff2',
            self::LATIN_EXT,
        ],
        [
            'Instrument Sans Variable',
            '400 700',
            'instrument-sans/files/instrument-sans-latin-wght-normal.woff2',
            self::LATIN,
        ],
        [
            'JetBrains Mono Variable',
            '100 800',
            'jetbrains-mono/files/jetbrains-mono-latin-ext-wght-normal.woff2',
            self::LATIN_EXT,
        ],
        [
            'JetBrains Mono Variable',
            '100 800',
            'jetbrains-mono/files/jetbrains-mono-latin-wght-normal.woff2',
            self::LATIN,
        ],
    ];
    private const string LATIN = 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,'
        . 'U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD';
    private const string LATIN_EXT = 'U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,'
        . 'U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF';
    /**
     * Files preloaded on every page; at most two, the fonts visible above the fold.
     */
    private const array PRELOAD = [
        'instrument-sans/files/instrument-sans-latin-wght-normal.woff2',
        'bricolage-grotesque/files/bricolage-grotesque-latin-wght-normal.woff2',
    ];

    public $sourcePath = '@npm/@fontsource-variable';

    /**
     * Restricts publishing to the font files listed in {@see FACES}, unless the bundle configuration sets its own
     * `publishOptions['only']`.
     */
    public function init(): void
    {
        parent::init();

        $this->publishOptions['only'] ??= array_column(self::FACES, 2);
    }

    /**
     * Registers the `@font-face` rules and the preload links with URLs of the published files.
     *
     * @param View $view View that renders the page.
     */
    public function registerAssetFiles($view): void
    {
        parent::registerAssetFiles($view);

        $assetManager = $view->getAssetManager();
        $faces = [];

        foreach (self::FACES as [$family, $weight, $file, $range]) {
            $faces[] = sprintf(
                "@font-face{font-family:'%s';font-style:normal;font-display:swap;font-weight:%s;"
                . "src:url(%s) format('woff2-variations');unicode-range:%s}",
                $family,
                $weight,
                $assetManager->getAssetUrl($this, $file),
                $range,
            );
        }

        $view->registerCss(implode("\n", $faces), [], self::class);

        foreach (self::PRELOAD as $file) {
            $view->registerLinkTag(
                [
                    'rel' => 'preload',
                    'href' => $assetManager->getAssetUrl($this, $file),
                    'as' => 'font',
                    'type' => 'font/woff2',
                    'crossorigin' => true,
                ],
                self::class . $file,
            );
        }
    }
}
