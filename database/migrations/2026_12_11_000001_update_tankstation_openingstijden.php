<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Nieuwe tankstationtijden (december 2026): elke dag 7:30 - 21:00 open (tanken met pin),
 * bemand (hulp bij tanken en contant betalen) ma t/m vr 8:00 - 17:00 en za 8:00 - 15:00.
 * Alleen nodig als de openingstijden ooit via het beheer zijn opgeslagen: anders gelden de
 * standaardwaarden uit Bedrijfsgegevens::standaard(), die al zijn bijgewerkt.
 */
return new class extends Migration
{
    public function up(): void
    {
        $rij = DB::table('instellingen')->where('sleutel', 'openingstijden')->first();
        if (! $rij) {
            return;
        }

        $tijden = json_decode($rij->waarde ?? 'null', true) ?: [];
        $dag = fn (?string $van, ?string $tot) => $van
            ? ['status' => 'open', 'van' => $van, 'tot' => $tot]
            : ['status' => 'gesloten', 'van' => null, 'tot' => null];

        $tijden['tankstation_onbemand'] = [
            'dagen'     => array_fill_keys(['ma', 'di', 'wo', 'do', 'vr', 'za', 'zo'], $dag('07:30', '21:00')),
            'opmerking' => null,
        ];
        $tijden['tankstation_bemand'] = [
            'dagen' => array_fill_keys(['ma', 'di', 'wo', 'do', 'vr'], $dag('08:00', '17:00'))
                + ['za' => $dag('08:00', '15:00'), 'zo' => $dag(null, null)],
            'opmerking' => 'Voor hulp bij tanken en contant betalen',
        ];

        DB::table('instellingen')->where('sleutel', 'openingstijden')
            ->update(['waarde' => json_encode($tijden), 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Geen weg terug: de oude tijden kloppen niet meer. Aan te passen via het beheer.
    }
};
