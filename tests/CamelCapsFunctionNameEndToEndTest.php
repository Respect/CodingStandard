<?php

declare(strict_types=1);

namespace Respect\Tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use function dirname;
use function escapeshellarg;
use function exec;
use function file_get_contents;
use function file_put_contents;
use function sprintf;
use function sys_get_temp_dir;
use function unlink;

use const PHP_BINARY;

final class CamelCapsFunctionNameEndToEndTest extends TestCase
{
    #[Test]
    public function it_converts_a_test_marked_by_the_prefix_only(): void
    {
        $filename = sys_get_temp_dir() . '/NoImportTest.php';
        file_put_contents($filename, <<<'PHP'
<?php

declare(strict_types=1);

namespace Vendor;

final class NoImportTest
{
    public function test_it_needs_the_attribute_added(): void
    {
    }
}

PHP,);

        try {
            $command = sprintf(
                '%s %s --standard=%s %s',
                escapeshellarg(PHP_BINARY),
                escapeshellarg(dirname(__DIR__) . '/vendor/bin/phpcbf'),
                escapeshellarg(dirname(__DIR__) . '/src/Respect'),
                escapeshellarg($filename),
            );

            exec($command, $output, $exitCode);

            self::assertSame(0, $exitCode, 'phpcbf did not run successfully.');
            self::assertSame(
                <<<'PHP'
<?php

declare(strict_types=1);

namespace Vendor;

use PHPUnit\Framework\Attributes\Test;

final class NoImportTest
{
    #[Test]
    public function it_needs_the_attribute_added(): void
    {
    }
}

PHP
                ,
                file_get_contents($filename),
                'phpcbf did not produce the expected file.',
            );
        } finally {
            unlink($filename);
        }
    }
}
