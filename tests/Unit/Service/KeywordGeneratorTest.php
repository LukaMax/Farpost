<?php

namespace App\Tests\Unit\Service;

use App\Service\KeywordGenerator;
use PHPUnit\Framework\TestCase;

class KeywordGeneratorTest extends TestCase
{
    private KeywordGenerator $generator;

    protected function setUp(): void
    {
        $this->generator = new KeywordGenerator();
    }

    public function testGenerateCombinations(): void
    {
        $input = "купить, заказать\n айфон, samsung\n москва";
        $expected = [
            'купить айфон москва',
            'купить samsung москва',
            'заказать айфон москва',
            'заказать samsung москва',
        ];

        $this->assertEquals($expected, $this->generator->generateCombinations($input));
    }

    public function testEmptyInputReturnsEmptyArray(): void
    {
        $this->assertEmpty($this->generator->generateCombinations("  \n  "));
    }
}
