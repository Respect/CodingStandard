<?php

declare(strict_types=1);

namespace Respect\Tests\Methods;

use PHP_CodeSniffer\Tests\Standards\AbstractSniffTestCase;

final class CamelCapsFunctionNameUnitTest extends AbstractSniffTestCase
{
    /**
     * Returns the lines where errors should occur.
     *
     * The key of the returned array represents the line number and the value
     * represents the number of errors that should occur on that line.
     *
     * @param string $testFile The name of the file being tested.
     *
     * @return array<int, int>
     */
    protected function getErrorList(string $testFile = ''): array
    {
        switch ($testFile) {
            case 'CamelCapsFunctionNameUnitTest.inc':
                return [
                    26 => 1,
                    31 => 1,
                    36 => 1,
                    42 => 1,
                    48 => 1,
                    52 => 1,
                    56 => 1,
                    61 => 1,
                    65 => 1,
                    79 => 1,
                    84 => 1,
                    89 => 1,
                    94 => 1,
                    98 => 1,
                    103 => 1,
                    140 => 1,
                ];

            case 'CamelCapsFunctionNameUnitTest.1.inc':
                return [
                    40 => 1,
                    45 => 1,
                ];

            case 'CamelCapsFunctionNameUnitTest.2.inc':
                return [9 => 1];

            default:
                return [];
        }
    }

    /**
     * Returns the lines where warnings should occur.
     *
     * The key of the returned array represents the line number and the value
     * represents the number of warnings that should occur on that line.
     *
     * @param string $testFile The name of the file being tested.
     *
     * @return array<int, int>
     */
    protected function getWarningList(string $testFile = ''): array
    {
        return [];
    }
}
