# Respect Coding Standard

The Respect Coding Standard is a set of [PHP_CodeSniffer][] rules
applied the Respect components.

[PHP_CodeSniffer]: https://github.com/squizlabs/PHP_CodeSniffer

## PHPUnit test methods

Tests are marked with the PHPUnit `#[Test]` attribute. The name says what the
test does: `snake_case`, without the `test` prefix. **The attribute marks the
test, not the prefix.** PHPUnit runs any method whose name starts with `test`,
so `test_it_works` without the attribute is a test missing the attribute.

```php
use PHPUnit\Framework\Attributes\Test;

final class AdditionTest
{
    #[Test]
    public function it_adds_two_numbers(): void
    {
    }
}
```

Every other method keeps the usual `camelCase`. The `test` prefix only marks a
test in classes whose name ends with `Test`, so `Connection::testConnection()`
is not converted and keeps the usual camel caps as well.

`phpcbf` fixes the name, the attribute and the references in one pass.
`testItAddsTwoNumbers`, `test_it_adds_two_numbers` and `itAddsTwoNumbers` all
become `it_adds_two_numbers`. When the method has no attribute, `phpcbf` adds
`#[Test]`, including the `use` statement when the file does not have it yet.
References in `#[Depends]` attributes of the same file are updated too, and not
the arguments of any other attribute of the same group, such as `#TestWith`.

It will not rename a method to a name another method of the file already uses,
or that it cannot convert (`test_2fa`). And it only sees the file:
`--filter` options in CI scripts need a manual update.

## Testing

Run the test suite:

    composer test

Run the coding standard on itself:

    composer check
