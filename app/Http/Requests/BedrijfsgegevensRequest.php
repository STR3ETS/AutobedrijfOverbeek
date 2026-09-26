<?php

namespace App\Http\Requests;

use App\Support\Bedrijfsgegevens;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BedrijfsgegevensRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $regels = [
            'telefoon'     => ['required', 'string', 'max:30', 'regex:/^[0-9+()\s-]+$/'],
            'email'        => ['required', 'email', 'max:255'],
            'straat'       => ['required', 'string', 'max:100'],
            'postcode'     => ['required', 'string', 'max:10'],
            'plaats'       => ['required', 'string', 'max:60'],
            'kvk'          => ['nullable', 'digits:8'],
            'facebook'     => ['nullable', 'url:https', 'max:255'],
            'afspraak_url' => ['required', 'url:https', 'max:255'],
        ];

        foreach (array_keys(Bedrijfsgegevens::OPENINGSTIJDEN) as $groep) {
            $regels["openingstijden.$groep.opmerking"] = ['nullable', 'string', 'max:120'];

            foreach (array_keys(Bedrijfsgegevens::DAGEN) as $dag) {
                $pad = "openingstijden.$groep.dagen.$dag";
                // Tijden tellen alleen als de dag op "open" staat
                $regels["$pad.status"] = ['required', Rule::in(array_keys(Bedrijfsgegevens::STATUSSEN))];
                $regels["$pad.van"] = ["exclude_unless:$pad.status,open", 'required', 'date_format:H:i'];
                $regels["$pad.tot"] = ["exclude_unless:$pad.status,open", 'required', 'date_format:H:i', "after:$pad.van"];
            }
        }

        return $regels;
    }

    public function attributes(): array
    {
        $namen = [
            'afspraak_url' => 'afspraaklink',
            'kvk'          => 'KVK-nummer',
            'facebook'     => 'Facebook-pagina',
        ];

        foreach (Bedrijfsgegevens::OPENINGSTIJDEN as $groep => $blok) {
            foreach (Bedrijfsgegevens::DAGEN as $dag => $naam) {
                $pad = "openingstijden.$groep.dagen.$dag";
                $namen["$pad.status"] = mb_strtolower($naam)." ($blok)";
                $namen["$pad.van"] = 'openingstijd op '.mb_strtolower($naam);
                $namen["$pad.tot"] = 'sluitingstijd op '.mb_strtolower($naam);
            }
            $namen["openingstijden.$groep.opmerking"] = 'opmerking';
        }

        return $namen;
    }

    public function messages(): array
    {
        return [
            'telefoon.regex' => 'Het telefoonnummer mag alleen cijfers, spaties, + en - bevatten.',
            '*.url'          => 'Vul een volledige link in die begint met https://.',
            'openingstijden.*.dagen.*.tot.after' => 'De sluitingstijd moet na de openingstijd liggen.',
        ];
    }
}
