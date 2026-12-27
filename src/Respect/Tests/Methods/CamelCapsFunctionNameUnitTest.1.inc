<?php

declare(strict_types=1);

namespace Vendor;

use PHPUnit\Framework\Attributes as Attr;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\Test as TestCase;
use Some\Other\Test as UnrelatedTest;

final class ExampleTest
{
    #[Test]
    public function it_works_with_short_import(): void
    {
    }

    #[TestCase]
    public function it_works_with_aliased_import(): void
    {
    }

    #[Attr\Test]
    public function it_works_with_aliased_namespace(): void
    {
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_works_with_fully_qualified_attribute(): void
    {
    }

    #[test]
    public function it_works_with_lowercase_attribute(): void
    {
    }

    #[Test]
    public function testItDoesNotUseSnakeCase(): void
    {
    }

    #[UnrelatedTest]
    public function unrelated_helper(): void
    {
    }
}
