<?php

namespace App\Support;

class Kenteken
{
    /** "ab-123-c" → "AB123C" */
    public static function normaliseer(?string $kenteken): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $kenteken));
    }

    /**
     * Zet streepjes volgens de Nederlandse sidecodes: "JHP11F" → "JHP-11-F", "AB12CD" → "AB-12-CD".
     * Streepjes komen op de overgang letter/cijfer; een blok van vier wordt in tweeën gesplitst.
     */
    public static function opmaken(string $kenteken): string
    {
        $kenteken = self::normaliseer($kenteken);

        if (strlen($kenteken) !== 6) {
            return $kenteken;
        }

        preg_match_all('/[A-Z]+|[0-9]+/', $kenteken, $matches);
        $groepen = $matches[0];

        if (count($groepen) === 2) {
            $groepen = collect($groepen)
                ->flatMap(fn ($groep) => strlen($groep) === 4 ? str_split($groep, 2) : [$groep])
                ->all();
        }

        if (count($groepen) === 1) {
            $groepen = str_split($kenteken, 2);
        }

        return implode('-', $groepen);
    }
}
