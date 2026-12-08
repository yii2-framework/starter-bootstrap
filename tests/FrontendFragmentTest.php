<?php

declare(strict_types=1);

namespace yii2\framework\starter\frontend\tests;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use yii\helpers\FileHelper;
use yii2\framework\starter\frontend\bootstrap\Bootstrap;

use function copy;
use function dirname;
use function file_put_contents;
use function getenv;
use function is_string;

/**
 * Tests for `config/bootstrap/frontend.php` of the `bootstrap` layer, which registers {@see Bootstrap} through the
 * `config/bootstrap/` extension point of the `config/web.php` that `yii2-framework/starter` scaffolds.
 */
final class FrontendFragmentTest extends TestCase
{
    public function testFragmentListsTheGlueClass(): void
    {
        self::assertSame(
            [Bootstrap::class],
            require dirname(__DIR__) . '/layers/bootstrap/config/bootstrap/frontend.php',
            'Only the glue class must be listed.',
        );
    }

    public function testStarterWebConfigurationAppendsTheGlueClassToTheBootstrapList(): void
    {
        $config = $this->projectConfig();

        $web = require "{$config}/web.php";

        self::assertIsArray(
            $web,
            'Configuration must be an array.',
        );
        self::assertSame(
            ['log', Bootstrap::class],
            $web['bootstrap'] ?? null,
            "Glue class must follow 'log'.",
        );
    }

    /**
     * Returns the `config` directory of a project built from the starter with the layer applied: the `web.php` and
     * `db.php` of the starter in `vendor/`, a `params.php` with a cookie validation key, and the fragment of the layer.
     *
     * Infection runs several test processes at once and gives each one a `TEST_TOKEN`, which keeps their directories
     * apart.
     */
    private function projectConfig(): string
    {
        $root = dirname(__DIR__);
        $token = getenv('TEST_TOKEN');
        $config = "{$root}/runtime/fragment" . (is_string($token) && $token !== '' ? "-{$token}" : '') . '/config';
        $starter = "{$root}/vendor/yii2-framework/starter/config";

        FileHelper::removeDirectory(dirname($config));
        FileHelper::createDirectory("{$config}/bootstrap");

        $copies = [
            "{$starter}/web.php" => "{$config}/web.php",
            "{$starter}/db.php" => "{$config}/db.php",
            "{$root}/layers/bootstrap/config/bootstrap/frontend.php" => "{$config}/bootstrap/frontend.php",
        ];

        foreach ($copies as $source => $destination) {
            if (!copy($source, $destination)) {
                throw new RuntimeException(
                    "Unable to copy '{$source}'.",
                );
            }
        }

        if (file_put_contents("{$config}/params.php", "<?php\n\nreturn ['cookieValidationKey' => 'test'];\n") === false) {
            throw new RuntimeException(
                'Unable to write params.php.',
            );
        }

        return $config;
    }
}
