<?php

return [
    'accepted'         => ':Attribute moet geaccepteerd worden.',
    'array'            => ':Attribute moet een lijst zijn.',
    'boolean'          => ':Attribute moet ja of nee zijn.',
    'confirmed'        => ':Attribute komt niet overeen met de bevestiging.',
    'date'             => ':Attribute is geen geldige datum.',
    'email'            => ':Attribute is geen geldig e-mailadres.',
    'exists'           => ':Attribute bestaat niet.',
    'file'             => ':Attribute moet een bestand zijn.',
    'image'            => ':Attribute moet een afbeelding zijn.',
    'in'               => ':Attribute is ongeldig.',
    'integer'          => ':Attribute moet een geheel getal zijn.',
    'json'             => ':Attribute is ongeldig.',
    'max'              => [
        'array'   => ':Attribute mag niet meer dan :max items bevatten.',
        'file'    => ':Attribute mag niet groter zijn dan :max kilobytes.',
        'numeric' => ':Attribute mag niet hoger zijn dan :max.',
        'string'  => ':Attribute mag niet uit meer dan :max tekens bestaan.',
    ],
    'mimes'            => ':Attribute moet een bestand zijn van het type: :values.',
    'min'              => [
        'array'   => ':Attribute moet minimaal :min items bevatten.',
        'file'    => ':Attribute moet minimaal :min kilobytes zijn.',
        'numeric' => ':Attribute moet minimaal :min zijn.',
        'string'  => ':Attribute moet minimaal :min tekens zijn.',
    ],
    'numeric'          => ':Attribute moet een getal zijn.',
    'required'         => ':Attribute is verplicht.',
    'required_without' => ':Attribute is verplicht als :values niet is ingevuld.',
    'string'           => ':Attribute moet tekst zijn.',
    'unique'           => ':Attribute is al in gebruik.',
    'uploaded'         => ':Attribute kon niet geüpload worden.',
    'uuid'             => ':Attribute is ongeldig.',

    'attributes' => [
        'email'                  => 'e-mailadres',
        'password'               => 'wachtwoord',
        'name'                   => 'naam',
        'datum_eerste_toelating' => 'datum eerste toelating',
    ],
];
