<?php

declare(strict_types=1);

namespace yii2\framework\starter\frontend\tests;

use PHPUnit\Framework\TestCase;

use function dirname;
use function file_get_contents;
use function is_array;
use function json_decode;

/**
 * Tests for the layers that `scaffold.json` declares, as a tool that offers the choice between them reads them.
 */
final class ScaffoldManifestTest extends TestCase
{
    public function testBootstrapIsTheOnlyRecommendedLayer(): void
    {
        $manifest = json_decode(
            (string) file_get_contents(dirname(__DIR__) . '/scaffold.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        $layers = is_array($manifest) ? $manifest['layers'] ?? null : null;

        self::assertIsArray(
            $layers,
            "Manifest must declare 'layers'.",
        );

        $recommended = [];

        foreach ($layers as $name => $layer) {
            if (is_array($layer) && ($layer['recommended'] ?? null) === true) {
                $recommended[] = $name;
            }
        }

        self::assertSame(
            ['bootstrap'],
            $recommended,
            "Only 'bootstrap' must be marked 'recommended'.",
        );
    }
}
