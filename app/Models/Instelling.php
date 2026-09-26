<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Eén aanpasbare waarde, zoals het telefoonnummer of de openingstijden.
 * Gebruik App\Support\Bedrijfsgegevens om ze te lezen en op te slaan.
 */
class Instelling extends Model
{
    protected $table = 'instellingen';

    protected $primaryKey = 'sleutel';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['sleutel', 'waarde'];

    protected function casts(): array
    {
        return [
            'waarde' => 'json',
        ];
    }
}
