<?php

namespace App\Service;

class KeywordCorrector
{
    public function correctPhrases(array $phrases): array
    {
        $processed = [];
        foreach ($phrases as $phrase) {
            $cleanPhrase = $this->sanitize($phrase);
            if (!empty($cleanPhrase)) {
                $processed[] = $cleanPhrase;
            }
        }

        $uniquePhrases = array_unique($processed);
        return $this->crossMinus($uniquePhrases);
    }

    private function sanitize(string $phrase): string
    {
        $words = explode(' ', $phrase);
        $resultWords = [];

        foreach ($words as $word) {
            if ($word === '') continue;

            $firstChar = mb_substr($word, 0, 1);
            $specialChars = ['!', '+', '-'];
            $isSpecial = in_array($firstChar, $specialChars);

            if ($isSpecial) {
                $prefix = $firstChar;
                $body = mb_substr($word, 1);
            } else {
                $prefix = '';
                $body = $word;
            }

            $cleanBody = preg_replace('/[^a-zA-Zа-яА-Я0-9]/u', ' ', $body);

            foreach (explode(' ', $cleanBody) as $sub) {
                $sub = trim($sub);
                if ($sub === '') continue;

                if (mb_strlen($sub) <= 2 && $prefix === '') {
                    $resultWords[] = '+' . $sub;
                } else {
                    $resultWords[] = $prefix . $sub;
                }
            }
        }
        return implode(' ', $resultWords);
    }

    private function crossMinus(array $phrases): array
    {
        usort($phrases, function($a, $b) {
            return count(explode(' ', $a)) <=> count(explode(' ', $b));
        });

        $prepared = [];
        foreach ($phrases as $phrase) {
            $map = $this->getWordsTypeMap($phrase);
            $prepared[] = [
                'originalPlusStr' => implode(' ', $map['originalPlus']),
                'cleanPlusStr' => implode(' ', $map['cleanPlus']),
                'initialMinus' => $map['minus']
            ];
        }

        $finalResult = [];
        foreach ($prepared as $i => $current) {
            $negatives = $current['initialMinus'];
            $currentClean = $current['cleanPlusStr'];

            foreach ($prepared as $j => $compare) {
                if ($i === $j) continue;

                $compareClean = $compare['cleanPlusStr'];

                if (str_starts_with($compareClean, $currentClean . ' ')) {
                    $remainder = mb_substr($compareClean, mb_strlen($currentClean));
                    $extraWords = explode(' ', trim($remainder));

                    foreach ($extraWords as $word) {
                        $word = trim($word);
                        if ($word !== '') {
                            $negatives[] = '-' . $word;
                        }
                    }
                }
            }

            $uniqueNegatives = array_unique($negatives);
            $finalResult[] = trim($current['originalPlusStr'] . ' ' . implode(' ', $uniqueNegatives));
        }

        return $finalResult;
    }

    private function getWordsTypeMap(string $phrase): array
    {
        $words = explode(' ', $phrase);
        $map = ['originalPlus' => [], 'cleanPlus' => [], 'minus' => []];

        foreach ($words as $word) {
            if (str_starts_with($word, '-')) {
                $map['minus'][] = $word;
            } else {
                $map['originalPlus'][] = $word;
                $map['cleanPlus'][] = ltrim($word, '+!');
            }
        }
        return $map;
    }
}
