<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'Pole :attribute musí byť prijaté.',
    'active_url' => 'Pole :attribute nie je platná URL.',
    'after' => 'Pole :attribute musí byť dátum po :date.',
    'after_or_equal' => 'Pole :attribute musí byť dátum po alebo rovný :date.',
    'alpha' => 'Pole :attribute môže obsahovať iba písmená.',
    'alpha_dash' => 'Pole :attribute môže obsahovať iba písmená, čísla a pomlčky.',
    'alpha_num' => 'Pole :attribute môže obsahovať iba písmená a čísla.',
    'array' => 'Pole :attribute musí byť pole.',
    'before' => 'Pole :attribute musí byť dátum pred :date.',
    'before_or_equal' => 'Pole :attribute musí byť dátum pred alebo rovný :date.',
    'between' => [
        'array' => 'Pole :attribute musí mať medzi :min a :max položiek.',
        'file' => 'Súbor :attribute musí mať medzi :min a :max kilobajtov.',
        'numeric' => 'Pole :attribute musí byť medzi :min a :max.',
        'string' => 'Pole :attribute musí mať medzi :min a :max znakov.',
    ],
    'boolean' => 'Pole :attribute musí byť true alebo false.',
    'confirmed' => 'Potvrdenie pre :attribute sa nezhoduje.',
    'current_password' => 'Heslo nie je správne.',
    'date' => 'Pole :attribute nie je platný dátum.',
    'date_equals' => 'Pole :attribute musí byť dátum rovný :date.',
    'date_format' => 'Pole :attribute sa nezhoduje s formátom :format.',
    'declined' => 'Pole :attribute musí byť odmietnuté.',
    'different' => 'Pole :attribute a :other musia byť rôzne.',
    'digits' => 'Pole :attribute musí mať :digits číslic.',
    'digits_between' => 'Pole :attribute musí mať medzi :min a :max číslic.',
    'dimensions' => 'Pole :attribute má neplatné rozmery obrázka.',
    'distinct' => 'Pole :attribute má duplicitnú hodnotu.',
    'email' => 'Pole :attribute musí byť platná emailová adresa.',
    'ends_with' => 'Pole :attribute musí končiť jednou z: :values.',
    'enum' => 'Vybrané :attribute je neplatné.',
    'exists' => 'Vybrané :attribute je neplatné.',
    'file' => 'Pole :attribute musí byť súbor.',
    'filled' => 'Pole :attribute musí mať hodnotu.',
    'gt' => [
        'array' => 'Pole :attribute musí mať viac ako :value položiek.',
        'file' => 'Súbor :attribute musí byť väčší ako :value kilobajtov.',
        'numeric' => 'Pole :attribute musí byť väčšie ako :value.',
        'string' => 'Pole :attribute musí mať viac ako :value znakov.',
    ],
    'gte' => [
        'array' => 'Pole :attribute musí mať :value položiek alebo viac.',
        'file' => 'Súbor :attribute musí byť väčší alebo rovný :value kilobajtov.',
        'numeric' => 'Pole :attribute musí byť väčšie alebo rovné :value.',
        'string' => 'Pole :attribute musí mať :value znakov alebo viac.',
    ],
    'image' => 'Pole :attribute musí byť obrázok.',
    'in' => 'Vybrané :attribute je neplatné.',
    'in_array' => 'Pole :attribute neexistuje v :other.',
    'integer' => 'Pole :attribute musí byť celé číslo.',
    'ip' => 'Pole :attribute musí byť platná IP adresa.',
    'ipv4' => 'Pole :attribute musí byť platná IPv4 adresa.',
    'ipv6' => 'Pole :attribute musí byť platná IPv6 adresa.',
    'json' => 'Pole :attribute musí byť platný JSON reťazec.',
    'lt' => [
        'array' => 'Pole :attribute musí mať menej ako :value položiek.',
        'file' => 'Súbor :attribute musí byť menší ako :value kilobajtov.',
        'numeric' => 'Pole :attribute musí byť menšie ako :value.',
        'string' => 'Pole :attribute musí mať menej ako :value znakov.',
    ],
    'lte' => [
        'array' => 'Pole :attribute musí mať :value položiek alebo menej.',
        'file' => 'Súbor :attribute musí byť menší alebo rovný :value kilobajtov.',
        'numeric' => 'Pole :attribute musí byť menšie alebo rovné :value.',
        'string' => 'Pole :attribute musí mať :value znakov alebo menej.',
    ],
    'max' => [
        'array' => 'Pole :attribute nesmie mať viac ako :max položiek.',
        'file' => 'Súbor :attribute nesmie byť väčší ako :max kilobajtov.',
        'numeric' => 'Pole :attribute nesmie byť väčšie ako :max.',
        'string' => 'Pole :attribute nesmie mať viac ako :max znakov.',
    ],
    'mimes' => 'Pole :attribute musí byť súbor typu: :values.',
    'mimetypes' => 'Pole :attribute musí byť súbor typu: :values.',
    'min' => [
        'array' => 'Pole :attribute musí mať najmenej :min položiek.',
        'file' => 'Súbor :attribute musí byť aspoň :min kilobajtov.',
        'numeric' => 'Pole :attribute musí byť najmenej :min.',
        'string' => 'Pole :attribute musí mať najmenej :min znakov.',
    ],
    'multiple_of' => 'Pole :attribute musí byť násobok :value.',
    'not_in' => 'Vybrané :attribute je neplatné.',
    'not_regex' => 'Formát poľa :attribute je neplatný.',
    'numeric' => 'Pole :attribute musí byť číslo.',
    'password' => 'Heslo je nesprávne.',
    'present' => 'Pole :attribute musí byť prítomné.',
    'prohibited' => 'Pole :attribute je zakázané.',
    'prohibited_if' => 'Pole :attribute je zakázané keď :other je :value.',
    'prohibited_unless' => 'Pole :attribute je zakázané pokiaľ :other je v :values.',
    'prohibits' => 'Pole :attribute zakazuje :other.',
    'regex' => 'Formát poľa :attribute je neplatný.',
    'required' => 'Pole :attribute je povinné.',
    'required_array_keys' => 'Pole :attribute obsahuje povinné pole: :values.',
    'required_if' => 'Pole :attribute je povinné keď :other je :value.',
    'required_unless' => 'Pole :attribute je povinné pokiaľ :other nie je v :values.',
    'required_with' => 'Pole :attribute je povinné keď :values je prítomné.',
    'required_with_all' => 'Pole :attribute je povinné keď :values sú prítomné.',
    'required_without' => 'Pole :attribute je povinné keď :values nie je prítomné.',
    'required_without_all' => 'Pole :attribute je povinné keď žiadne z :values nie sú prítomné.',
    'same' => 'Pole :attribute a :other sa musia zhodovať.',
    'size' => [
        'array' => 'Pole :attribute musí mať :size položiek.',
        'file' => 'Súbor :attribute musí mať :size kilobajtov.',
        'numeric' => 'Pole :attribute musí byť :size.',
        'string' => 'Pole :attribute musí mať :size znakov.',
    ],
    'starts_with' => 'Pole :attribute musí začínať jednou z: :values.',
    'string' => 'Pole :attribute musí byť reťazec.',
    'timezone' => 'Pole :attribute musí byť platná časová zóna.',
    'unique' => 'Pole :attribute už existuje.',
    'uploaded' => 'Nahrávanie poľa :attribute zlyhalo.',
    'uppercase' => 'Pole :attribute musí obsahovať iba veľké písmená.',
    'url' => 'Pole :attribute musí byť platná URL.',
    'uuid' => 'Pole :attribute musí byť platné UUID.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "rule.attribute" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

];
