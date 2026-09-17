<?php

namespace Tests\Unit;

use App\Support\Kenteken;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class KentekenTest extends TestCase
{
    public static function kentekens(): array
    {
        return [
            ['jhp-11-f', 'JHP-11-F'],
            ['AB12CD', 'AB-12-CD'],
            ['ab 12 34', 'AB-12-34'],
            ['1234AB', '12-34-AB'],
            ['12ABC3', '12-ABC-3'],
            ['1ABC23', '1-ABC-23'],
            ['AB123C', 'AB-123-C'],
            ['A123BC', 'A-123-BC'],
            ['A12BCD', 'A-12-BCD'],
            ['1AB234', '1-AB-234'],
            ['123AB4', '123-AB-4'],
            ['ABCD12', 'AB-CD-12'],
        ];
    }

    #[DataProvider('kentekens')]
    public function test_kenteken_wordt_volgens_sidecode_opgemaakt(string $invoer, string $verwacht): void
    {
        $this->assertSame($verwacht, Kenteken::opmaken($invoer));
    }

    public function test_normaliseren_haalt_streepjes_en_spaties_weg(): void
    {
        $this->assertSame('JHP11F', Kenteken::normaliseer(' jhp-11 f '));
    }
}
