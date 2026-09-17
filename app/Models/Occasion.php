<?php

namespace App\Models;

use App\Support\Kenteken;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Occasion extends Model
{
    public const STATUSSEN = [
        'concept'      => 'Concept',
        'te_koop'      => 'Te koop',
        'gereserveerd' => 'Gereserveerd',
        'verkocht'     => 'Verkocht',
    ];

    /** Statussen die op de website getoond worden. */
    public const ZICHTBAAR = ['te_koop', 'gereserveerd'];

    public const BRANDSTOFFEN = ['Benzine', 'Diesel', 'Hybride', 'Plug-in hybride', 'Elektrisch', 'LPG', 'CNG', 'Waterstof'];

    public const TRANSMISSIES = ['Handgeschakeld', 'Automaat'];

    protected $fillable = [
        'kenteken', 'status', 'uitgelicht',
        'merk', 'model', 'uitvoering', 'bouwjaar', 'datum_eerste_toelating',
        'brandstof', 'transmissie', 'carrosserie', 'kleur',
        'aantal_deuren', 'aantal_zitplaatsen', 'vermogen_kw', 'cilinderinhoud', 'aantal_cilinders',
        'gewicht', 'trekgewicht_geremd', 'energielabel', 'apk_tot',
        'kilometerstand', 'prijs', 'omschrijving', 'opties', 'rdw_data',
    ];

    protected function casts(): array
    {
        return [
            'uitgelicht'             => 'boolean',
            'datum_eerste_toelating' => 'date',
            'apk_tot'                => 'date',
            'rdw_data'               => 'array',
            'gepubliceerd_op'        => 'datetime',
            'verkocht_op'            => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Occasion $occasion) {
            if ($occasion->kenteken !== null) {
                $occasion->kenteken = Kenteken::normaliseer($occasion->kenteken) ?: null;
            }

            if ($occasion->isDirty('status')) {
                if (in_array($occasion->status, self::ZICHTBAAR, true) && ! $occasion->gepubliceerd_op) {
                    $occasion->gepubliceerd_op = now();
                }

                $occasion->verkocht_op = $occasion->status === 'verkocht' ? ($occasion->verkocht_op ?? now()) : null;
            }
        });

        static::deleting(function (Occasion $occasion) {
            $occasion->fotos->each->delete();
        });
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(OccasionFoto::class)->orderBy('volgorde')->orderBy('id');
    }

    public function hoofdfoto(): HasOne
    {
        return $this->hasOne(OccasionFoto::class)->orderBy('volgorde')->orderBy('id');
    }

    public function scopeZichtbaar(Builder $query): void
    {
        $query->whereIn('status', self::ZICHTBAAR);
    }

    public function isZichtbaar(): bool
    {
        return in_array($this->status, self::ZICHTBAAR, true);
    }

    /** URL's zien eruit als /occasions/12-volkswagen-golf-1-5-tsi. */
    public function getRouteKey(): string
    {
        return $this->id.'-'.Str::slug($this->titel().' '.$this->uitvoering);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        return $this->whereKey((int) $value)->firstOrFail();
    }

    public function titel(): string
    {
        return trim($this->merk.' '.$this->model);
    }

    public function statusLabel(): string
    {
        return self::STATUSSEN[$this->status] ?? $this->status;
    }

    public function kentekenOpgemaakt(): ?string
    {
        return $this->kenteken ? Kenteken::opmaken($this->kenteken) : null;
    }

    public function vermogenPk(): ?int
    {
        return $this->vermogen_kw ? (int) round($this->vermogen_kw * 1.35962) : null;
    }

    public function prijsOpgemaakt(): string
    {
        return $this->prijs ? '€ '.number_format($this->prijs, 0, ',', '.') : 'Prijs op aanvraag';
    }

    public function kilometerstandOpgemaakt(): ?string
    {
        return $this->kilometerstand !== null ? number_format($this->kilometerstand, 0, ',', '.').' km' : null;
    }

    /** @return list<string> */
    public function optieLijst(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->opties))));
    }

    /** Specificaties voor de detailpagina, lege waarden worden overgeslagen. */
    public function specificaties(): array
    {
        return array_filter([
            'Merk'             => $this->merk,
            'Model'            => $this->model,
            'Uitvoering'       => $this->uitvoering,
            'Bouwjaar'         => $this->bouwjaar,
            'Kilometerstand'   => $this->kilometerstandOpgemaakt(),
            'Brandstof'        => $this->brandstof,
            'Transmissie'      => $this->transmissie,
            'Carrosserie'      => $this->carrosserie,
            'Kleur'            => $this->kleur,
            'Vermogen'         => $this->vermogen_kw ? $this->vermogenPk().' pk ('.$this->vermogen_kw.' kW)' : null,
            'Motorinhoud'      => $this->cilinderinhoud ? number_format($this->cilinderinhoud, 0, ',', '.').' cc' : null,
            'Cilinders'        => $this->aantal_cilinders,
            'Deuren'           => $this->aantal_deuren,
            'Zitplaatsen'      => $this->aantal_zitplaatsen,
            'Gewicht'          => $this->gewicht ? number_format($this->gewicht, 0, ',', '.').' kg' : null,
            'Trekgewicht'      => $this->trekgewicht_geremd ? number_format($this->trekgewicht_geremd, 0, ',', '.').' kg' : null,
            'Energielabel'     => $this->energielabel,
            'APK tot'          => $this->apk_tot?->format('d-m-Y'),
            'Kenteken'         => $this->kentekenOpgemaakt(),
        ], fn ($waarde) => $waarde !== null && $waarde !== '');
    }
}
