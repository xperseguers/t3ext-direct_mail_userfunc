<?php

declare(strict_types=1);

namespace Causal\DirectMailUserfunc\Tests\Unit\Utility;

use Causal\DirectMailUserfunc\Samples\TestList;
use Causal\DirectMailUserfunc\Utility\ItemsProcFunc;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ItemsProcFuncTest extends TestCase
{
    public static function validityProvider(): array
    {
        return [
            'valid class and method' => [TestList::class . '->myRecipientList', true, true],
            'valid class, unknown method' => [TestList::class . '->doesNotExist', true, false],
            'valid class, no method' => [TestList::class, true, false],
            'unknown class' => ['Does\\Not\\Exist->foo', false, false],
        ];
    }

    #[DataProvider('validityProvider')]
    public function testValidity(string $itemsProcFunc, bool $classValid, bool $methodValid): void
    {
        self::assertSame($classValid, ItemsProcFunc::isClassValid($itemsProcFunc));
        self::assertSame($methodValid, ItemsProcFunc::isMethodValid($itemsProcFunc));
    }

    public function testEncodeAndDecodeUserParametersRoundTrip(): void
    {
        $row = [];
        ItemsProcFunc::encodeUserParameters($row, ['foo' => 'bar', 'answer' => 42]);

        self::assertSame(['foo' => 'bar', 'answer' => 42], ItemsProcFunc::decodeUserParameters($row));
    }

    public static function invalidParametersProvider(): array
    {
        return [
            'missing' => [[]],
            'empty' => [['tx_directmailuserfunc_params' => '']],
            'not an array' => [['tx_directmailuserfunc_params' => '"text"']],
            'invalid JSON' => [['tx_directmailuserfunc_params' => '{broken']],
        ];
    }

    #[DataProvider('invalidParametersProvider')]
    public function testDecodeUserParametersFallsBackToEmptyArray(array $row): void
    {
        self::assertSame([], ItemsProcFunc::decodeUserParameters($row));
    }
}
