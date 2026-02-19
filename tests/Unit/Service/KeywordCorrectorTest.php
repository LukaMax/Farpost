<?php

namespace App\Tests\Unit\Service;

use App\Service\KeywordCorrector;
use PHPUnit\Framework\TestCase;

class KeywordCorrectorTest extends TestCase
{
    private KeywordCorrector $corrector;

    protected function setUp(): void
    {
        $this->corrector = new KeywordCorrector();
    }

    /**
     * Тест базовой очистки и добавления "+" к коротким словам
     */
    public function testSanitizationAndShortWords(): void
    {
        $input = ['купить в спб', '!iphone 15'];

        $result = $this->corrector->correctPhrases($input);

        $this->assertContains('купить +в спб', $result);
        $this->assertContains('!iphone +15', $result);
    }

    /**
     * Тест кросс-минусовки
     */
    public function testCrossMinusLogic(): void
    {
        $input = [
            'купить авто',
            'купить авто в москве'
        ];

        $result = $this->corrector->correctPhrases($input);

        $this->assertCount(2, $result);
        $this->assertEquals('купить авто -в -москве', $result[0]);
        $this->assertEquals('купить авто +в москве', $result[1]);
    }

    /**
     * Тест удаления дублей и обработки пустых строк
     */
    public function testUniquenessAndEmptyPhrases(): void
    {
        $input = ['купить', 'купить', '   ', '!!!'];
        $result = $this->corrector->correctPhrases($input);

        $this->assertCount(1, $result);
        $this->assertEquals(['купить'], $result);
    }

    /**
     * Тест сохранения существующих минус-слов
     */
    public function testPreservesExistingMinuses(): void
    {
        $input = ['купить авто -бу'];
        $result = $this->corrector->correctPhrases($input);

        $this->assertEquals(['купить авто -бу'], $result);
    }
}
