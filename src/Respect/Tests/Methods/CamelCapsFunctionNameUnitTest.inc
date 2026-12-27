<?php

declare(strict_types=1);

namespace Vendor;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;

final class ExampleTest
{
    #[Test]
    public function it_works(): void
    {
    }

    #[Test]
    #[TestDox('It also works')]
    public function it_works_with_multiple_attributes(): void
    {
    }

    #[Test]
    public function testItDoesNotUseSnakeCase(): void
    {
    }

    #[Test]
    public function it_contains_Uppercase_words(): void
    {
    }

    #[Test]
    public function test_it_has_a_redundant_prefix(): void
    {
    }

    #[DataProvider('provideCases')]
    #[Test]
    public function test_it_uses_a_provider(): void
    {
    }

    #[Depends('testItDoesNotUseSnakeCase')]
    #[Test]
    public function test_it_depends_on_it(): void
    {
    }

    public function test_it_is_marked_by_the_prefix_only(): void
    {
    }

    public function testItIsCamelAndMarkedByPrefix(): void
    {
    }

    #[Test]
    public function test_it_foo(): void
    {
    }

    public function it_foo(): void
    {
    }

    /** @return array<string, array{int, int, int}> */
    public function provideCases(): array
    {
        return ['one plus two is three' => [1, 2, 3]];
    }

    public function someHelper(): void
    {
    }

    public function some_helper(): void
    {
    }

    #[Test]
    public function testFooBar(): void
    {
    }

    #[Test]
    public function fooBar(): void
    {
    }

    #[Test]
    public function it__works(): void
    {
    }

    public function testfoo(): void
    {
    }

    #[Test]
    public function testit_has_no_boundary(): void
    {
    }

    #[Depends('testItDoesNotUseSnakeCase'), TestWith(['testItDoesNotUseSnakeCase'])]
    #[Test]
    public function it_shares_a_group_with_test_with(): void
    {
    }
}

final class SomeComponent
{
    #[Test]
    public function it_works_without_the_test_suffix(): void
    {
    }

    public function testConnection(): void
    {
    }
}

$anonymous = new class {
    #[Test]
    public function it_works_in_anonymous_classes(): void
    {
    }

    public function isValid(): void
    {
    }

    public function testConnection(): void
    {
    }

    public function some_helper(): void
    {
    }
};
