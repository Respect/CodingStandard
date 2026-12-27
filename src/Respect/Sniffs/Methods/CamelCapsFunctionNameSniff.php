<?php

declare(strict_types=1);

namespace Respect\Sniffs\Methods;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Standards\Generic\Sniffs\NamingConventions\CamelCapsFunctionNameSniff as GenericCamelCaps;
use PHP_CodeSniffer\Util\Tokens;
use SlevomatCodingStandard\Helpers\AttributeHelper;
use SlevomatCodingStandard\Helpers\NamespaceHelper;

use function count;
use function ltrim;
use function preg_match;
use function preg_replace;
use function str_ends_with;
use function str_repeat;
use function str_starts_with;
use function strcasecmp;
use function strtolower;
use function trim;

use const T_ANON_CLASS;
use const T_ATTRIBUTE_END;
use const T_CONSTANT_ENCAPSED_STRING;
use const T_FUNCTION;
use const T_STRING;

class CamelCapsFunctionNameSniff extends GenericCamelCaps
{
    private const string DEPENDS_ATTRIBUTE_NAME = 'phpunit\\framework\\attributes\\depends';
    private const string TEST_ATTRIBUTE_NAME = 'phpunit\\framework\\attributes\\test';

    protected function processTokenWithinScope(File $phpcsFile, int $stackPtr, int $currScope): void
    {
        if ($this->isTestMethod($phpcsFile, $stackPtr, $currScope) === true) {
            $this->processTestName($phpcsFile, $stackPtr, $currScope);

            return;
        }

        parent::processTokenWithinScope($phpcsFile, $stackPtr, $currScope);
    }

    private function processTestName(File $phpcsFile, int $stackPtr, int $currScope): void
    {
        $methodName = $phpcsFile->getDeclarationName($stackPtr);
        if ($methodName === '') {
            return;
        }

        $snakeCaseName = $this->toSnakeCase($methodName);
        $newMethodName = $this->removeRedundantTestPrefix($snakeCaseName);
        $isValid       = preg_match('/^[a-z][a-z0-9]*(?:_[a-z0-9]+)*$/', $newMethodName) === 1;

        if ($newMethodName === $methodName && $isValid === true) {
            $phpcsFile->recordMetric($stackPtr, 'SnakeCase test method name', 'yes');

            return;
        }

        $phpcsFile->recordMetric($stackPtr, 'SnakeCase test method name', 'no');

        $className = '[Anonymous Class]';
        $tokens    = $phpcsFile->getTokens();
        if ($tokens[$currScope]['code'] !== T_ANON_CLASS) {
            $className = $phpcsFile->getDeclarationName($currScope);
        }

        $data = [$className . '::' . $methodName];

        if ($isValid === false || $snakeCaseName !== $methodName) {
            $error = 'Test method name "%s" is not in snake case format; '
                . 'use lowercase words separated by underscores, without the "test" prefix';
            $code  = 'TestNameNotSnakeCase';
        } else {
            $error = 'Test method name "%s" must not be prefixed with "test"; '
                . 'tests are marked with the PHPUnit #[Test] attribute';
            $code  = 'TestPrefix';
        }

        if ($isValid === false || $this->isNameInUse($phpcsFile, $stackPtr, $newMethodName) === true) {
            $phpcsFile->addError($error, $stackPtr, $code, $data);

            return;
        }

        $addTestAttribute = $this->hasTestAttribute($phpcsFile, $stackPtr) === false;

        if ($phpcsFile->addFixableError($error, $stackPtr, $code, $data) === false) {
            return;
        }

        $this->fixTestName($phpcsFile, $stackPtr, $methodName, $newMethodName, $addTestAttribute);
    }

    private function toSnakeCase(string $methodName): string
    {
        return strtolower((string) preg_replace(
            ['`([a-z\d])([A-Z])`', '`([A-Z]+)([A-Z][a-z])`'],
            '$1_$2',
            $methodName,
        ));
    }

    private function removeRedundantTestPrefix(string $snakeCaseName): string
    {
        return (string) preg_replace('`^test_?`', '', $snakeCaseName);
    }

    private function isNameInUse(File $phpcsFile, int $stackPtr, string $methodName): bool
    {
        $methodName = strtolower($methodName);
        $tokens     = $phpcsFile->getTokens();
        $numTokens  = count($tokens);

        for ($ptr = 0; $ptr < $numTokens; $ptr++) {
            if ($tokens[$ptr]['code'] !== T_FUNCTION || $ptr === $stackPtr) {
                continue;
            }

            $otherName          = (string) $phpcsFile->getDeclarationName($ptr);
            $otherSnakeCaseName = $this->toSnakeCase($otherName);
            $otherTargetName    = $this->removeRedundantTestPrefix($otherSnakeCaseName);

            if (
                strcasecmp($otherName, $methodName) === 0
                || $otherSnakeCaseName === $methodName
                || $otherTargetName === $methodName
            ) {
                return true;
            }
        }

        return false;
    }

    private function fixTestName(
        File $phpcsFile,
        int $stackPtr,
        string $oldName,
        string $newName,
        bool $addTestAttribute,
    ): void {
        if ($addTestAttribute === true) {
            $this->addTestAttribute($phpcsFile, $stackPtr);
        }

        $namePtr = $phpcsFile->findNext(T_STRING, $stackPtr + 1);
        if ($namePtr !== false) {
            $phpcsFile->fixer->replaceToken($namePtr, $newName);
        }

        $tokens    = $phpcsFile->getTokens();
        $numTokens = count($tokens);

        for ($ptr = 0; $ptr < $numTokens; $ptr++) {
            $content = $tokens[$ptr]['content'];

            if (
                $tokens[$ptr]['code'] !== T_CONSTANT_ENCAPSED_STRING
                || strcasecmp(trim($content, '\'"'), $oldName) !== 0
            ) {
                continue;
            }

            if ($this->isDependsAttributeString($phpcsFile, $ptr) === false) {
                continue;
            }

            $phpcsFile->fixer->replaceToken($ptr, $content[0] . $newName . $content[0]);
        }
    }

    private function addTestAttribute(File $phpcsFile, int $stackPtr): void
    {
        $tokens         = $phpcsFile->getTokens();
        $declarationPtr = $stackPtr;
        for ($ptr = $stackPtr - 1; $ptr >= 0; $ptr--) {
            $code = $tokens[$ptr]['code'];

            if (isset(Tokens::METHOD_MODIFIERS[$code]) === true) {
                $declarationPtr = $ptr;
                continue;
            }

            if (isset(Tokens::EMPTY_TOKENS[$code]) === true) {
                continue;
            }

            break;
        }

        $resolvedName = $this->getCanonicalAttributeName(
            NamespaceHelper::resolveClassName($phpcsFile, 'Test', $declarationPtr),
        );

        $attributeName = '\\PHPUnit\\Framework\\Attributes\\Test';
        if ($resolvedName === self::TEST_ATTRIBUTE_NAME) {
            $attributeName = 'Test';
        }

        $indent = str_repeat(' ', $tokens[$declarationPtr]['column'] - 1);
        $phpcsFile->fixer->addContentBefore(
            $declarationPtr,
            '#[' . $attributeName . ']' . $phpcsFile->eolChar . $indent,
        );
    }

    private function isDependsAttributeString(File $phpcsFile, int $stringPtr): bool
    {
        $tokens = $phpcsFile->getTokens();
        if (isset($tokens[$stringPtr]['attribute_opener']) === false) {
            return false;
        }

        $opener = $tokens[$stringPtr]['attribute_opener'];

        foreach (AttributeHelper::getAttributes($phpcsFile, $opener) as $attribute) {
            $attributeName = $this->getCanonicalAttributeName($attribute->getFullyQualifiedName());

            if (
                $stringPtr >= $attribute->getStartPointer()
                && $stringPtr <= $attribute->getEndPointer()
                && $attributeName === self::DEPENDS_ATTRIBUTE_NAME
            ) {
                return true;
            }
        }

        return false;
    }

    private function getCanonicalAttributeName(string $fullyQualifiedName): string
    {
        return strtolower(ltrim($fullyQualifiedName, '\\'));
    }

    private function groupContainsAttribute(File $phpcsFile, int $opener, string $attributeName): bool
    {
        foreach (AttributeHelper::getAttributes($phpcsFile, $opener) as $attribute) {
            if ($this->getCanonicalAttributeName($attribute->getFullyQualifiedName()) === $attributeName) {
                return true;
            }
        }

        return false;
    }

    private function isTestMethod(File $phpcsFile, int $stackPtr, int $currScope): bool
    {
        if ($this->hasTestAttribute($phpcsFile, $stackPtr) === true) {
            return true;
        }

        return $this->isTestClass($phpcsFile, $currScope) === true
            && str_starts_with(
                strtolower((string) $phpcsFile->getDeclarationName($stackPtr)),
                'test',
            );
    }

    private function isTestClass(File $phpcsFile, int $currScope): bool
    {
        if ($phpcsFile->getTokens()[$currScope]['code'] === T_ANON_CLASS) {
            return false;
        }

        return str_ends_with(strtolower((string) $phpcsFile->getDeclarationName($currScope)), 'test');
    }

    private function hasTestAttribute(File $phpcsFile, int $stackPtr): bool
    {
        $tokens = $phpcsFile->getTokens();

        for ($ptr = $stackPtr - 1; $ptr >= 0; $ptr--) {
            if (
                isset(Tokens::EMPTY_TOKENS[$tokens[$ptr]['code']]) === true
                || isset(Tokens::METHOD_MODIFIERS[$tokens[$ptr]['code']]) === true
            ) {
                continue;
            }

            if (
                $tokens[$ptr]['code'] !== T_ATTRIBUTE_END
                || isset($tokens[$ptr]['attribute_opener']) === false
            ) {
                break;
            }

            $opener = $tokens[$ptr]['attribute_opener'];
            if ($this->groupContainsAttribute($phpcsFile, $opener, self::TEST_ATTRIBUTE_NAME) === true) {
                return true;
            }

            $ptr = $opener;
        }

        return false;
    }
}
