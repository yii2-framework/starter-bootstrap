<?php

declare(strict_types=1);

use PHPForge\Inertia\Page;
use PHPForge\Vite\Html\HtmlRenderer;
use PHPForge\Vite\Vite;
use yii\base\InvalidConfigException;
use yii\helpers\Html;
use yii\web\View;

/**
 * Root view of the `inertia-vue` layer: the HTML document of a full page visit. The `inertia` component renders it
 * with the page object, and the client in `resources/js/app.js` takes over the `#app` element.
 *
 * @var string $id ID of the root element.
 * @var Page $page Page object.
 * @var string $pageJson Page object as HTML-safe JSON.
 * @var View $this View component instance.
 */
$vite = Yii::$app->get('vite');

if (!$vite instanceof Vite) {
    throw new InvalidConfigException(
        "The 'vite' application component must be an instance of " . Vite::class . '.',
    );
}

$name = Html::encode(Yii::$app->name);
$description = 'A Yii 22 application built with Inertia 3, Vue 3 and Vite 8.';
$ogImageUrl = rtrim(Yii::$app->request->getHostInfo(), '/') . '/og.png';

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Html::encode(Yii::$app->language) ?>" class="h-full scroll-smooth">
<head>
    <meta charset="<?= Html::encode(Yii::$app->charset) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-inertia><?= $name ?></title>
    <meta data-inertia="description" name="description" content="<?= Html::encode($description) ?>">
    <meta name="theme-color" content="#f6fbfd" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#071820" media="(prefers-color-scheme: dark)">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= $name ?>">
    <meta property="og:description" content="<?= Html::encode($description) ?>">
    <meta property="og:image" content="<?= Html::encode($ogImageUrl) ?>">
    <meta property="og:image:width" content="1731">
    <meta property="og:image:height" content="909">
    <meta property="og:image:alt" content="<?= $name ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Manrope:wght@400..800&family=Space+Grotesk:wght@400..700&display=swap" rel="stylesheet">
    <script>
    (function () {
        var theme = localStorage.getItem('theme');

        if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    })();
    </script>
    <?= Html::csrfMetaTags() ?>
    <?php $this->head(); ?>
    <?= HtmlRenderer::create()->render($vite->resolve()) ?>
</head>
<body class="flex flex-col h-full bg-white dark:bg-gray-900 text-gray-900 dark:text-white font-sans antialiased">
<?php $this->beginBody(); ?>
<div id="<?= Html::encode($id) ?>">
    <script type="application/json"><?= $pageJson ?></script>
</div>
<?php $this->endBody(); ?>
</body>
</html>
<?php $this->endPage(); ?>
