<?php

namespace App\Service;

class TextJustifier
{
    public function justify(string $text, int $lineLength = 80): string
    {
        $words = preg_split('/\s+/', trim($text));
        $lines = [];
        $currentLine = [];
        $currentLen = 0;

        foreach ($words as $word) {
            $wordLen = strlen($word);
            if ($currentLen + $wordLen + count($currentLine) > $lineLength) {
                $lines[] = $this->justifyLine($currentLine, $lineLength);
                $currentLine = [];
                $currentLen = 0;
            }
            $currentLine[] = $word;
            $currentLen += $wordLen;
        }

        if ($currentLine) {
            $lines[] = implode(' ', $currentLine); // last line not justified
        }

        return implode("\n", $lines);
    }

    private function justifyLine(array $words, int $lineLength): string
    {
        if (count($words) === 1) {
            return str_pad($words[0], $lineLength);
        }
        $totalWordsLen = array_sum(array_map('strlen', $words));
        $totalSpaces = $lineLength - $totalWordsLen;
        $slots = count($words) - 1;
        $spaceBase = intdiv($totalSpaces, $slots);
        $extra = $totalSpaces % $slots;

        $line = '';
        foreach ($words as $i => $word) {
            $line .= $word;
            if ($i < $slots) {
                $spacesToAdd = $spaceBase + ($i < $extra ? 1 : 0);
                $line .= str_repeat(' ', $spacesToAdd);
            }
        }
        return $line;
    }
}
