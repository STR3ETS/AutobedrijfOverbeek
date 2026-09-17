<?php

namespace App\Http\Requests;

use App\Models\Occasion;
use App\Support\Kenteken;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OccasionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        // "€ 13.750" en "88.273 km" mogen gewoon zo ingetypt worden
        $getal = fn ($waarde) => ($cijfers = preg_replace('/\D/', '', (string) $waarde)) === '' ? null : $cijfers;

        $this->merge([
            'kenteken'       => Kenteken::normaliseer($this->input('kenteken')) ?: null,
            'prijs'          => $getal($this->input('prijs')),
            'kilometerstand' => $getal($this->input('kilometerstand')),
            'uitgelicht'     => $this->boolean('uitgelicht'),
            'energielabel'   => $this->filled('energielabel') ? strtoupper($this->input('energielabel')) : null,
        ]);
    }

    public function rules(): array
    {
        $occasion = $this->route('occasion');

        return [
            'kenteken'               => ['nullable', 'string', 'min:4', 'max:8', Rule::unique('occasions', 'kenteken')->ignore($occasion?->id)],
            'status'                 => ['required', Rule::in(array_keys(Occasion::STATUSSEN))],
            'uitgelicht'             => ['boolean'],
            'merk'                   => ['required', 'string', 'max:60'],
            'model'                  => ['required', 'string', 'max:80'],
            'uitvoering'             => ['nullable', 'string', 'max:120'],
            'bouwjaar'               => ['nullable', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'datum_eerste_toelating' => ['nullable', 'date'],
            'brandstof'              => ['nullable', 'string', 'max:40'],
            'transmissie'            => ['nullable', Rule::in(Occasion::TRANSMISSIES)],
            'carrosserie'            => ['nullable', 'string', 'max:60'],
            'kleur'                  => ['nullable', 'string', 'max:40'],
            'aantal_deuren'          => ['nullable', 'integer', 'min:0', 'max:9'],
            'aantal_zitplaatsen'     => ['nullable', 'integer', 'min:0', 'max:99'],
            'vermogen_kw'            => ['nullable', 'integer', 'min:0', 'max:2000'],
            'cilinderinhoud'         => ['nullable', 'integer', 'min:0', 'max:20000'],
            'aantal_cilinders'       => ['nullable', 'integer', 'min:0', 'max:16'],
            'gewicht'                => ['nullable', 'integer', 'min:0', 'max:60000'],
            'trekgewicht_geremd'     => ['nullable', 'integer', 'min:0', 'max:60000'],
            'energielabel'           => ['nullable', 'string', 'max:2'],
            'apk_tot'                => ['nullable', 'date'],
            'kilometerstand'         => ['nullable', 'integer', 'min:0', 'max:9999999'],
            'prijs'                  => ['nullable', 'integer', 'min:0', 'max:99999999'],
            'omschrijving'           => ['nullable', 'string', 'max:10000'],
            'opties'                 => ['nullable', 'string', 'max:10000'],
            'upload_token'         => ['nullable', 'uuid'],
            'fotos'                  => ['nullable', 'array'],
            'fotos.*'                => ['integer'],
        ];
    }

    public function attributes(): array
    {
        return [
            'aantal_deuren'      => 'aantal deuren',
            'aantal_zitplaatsen' => 'aantal zitplaatsen',
            'vermogen_kw'        => 'vermogen',
            'trekgewicht_geremd' => 'trekgewicht',
            'apk_tot'            => 'APK-datum',
        ];
    }

    public function messages(): array
    {
        return [
            'kenteken.unique' => 'Dit kenteken staat al in het systeem.',
        ];
    }

    /** Velden die direct op de occasion opgeslagen worden. */
    public function occasionGegevens(): array
    {
        return collect($this->validated())->except(['upload_token', 'fotos'])->all();
    }
}
