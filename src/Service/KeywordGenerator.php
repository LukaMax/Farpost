<?php

namespace App\Service;

class KeywordGenerator
{
    /**
     * Превращает входные строки с запятыми в массив всех возможных комбинаций
     */
    public function generateCombinations(string $sourceText): array
    {
        $lines = explode("\n", $sourceText);
        $groups = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            $elements = array_map('trim', explode(',', $line));
            $elements = array_filter($elements);

            if (!empty($elements)) {
                $groups[] = $elements;
            }
        }

        if (empty($groups)) return [];

        $combinations = $this->buildCombinations($groups);

        return array_map(function ($comb) {
            return implode(' ', $comb);
        }, $combinations);
    }

    private function buildCombinations(array $groups): array
    {
        $result = [[]];
        foreach ($groups as $group) {
            $temp = [];
            foreach ($result as $combination) {
                foreach ($group as $item) {
                    $temp[] = array_merge($combination, [$item]);
                }
            }
            $result = $temp;
        }
        return $result;
    }
}
