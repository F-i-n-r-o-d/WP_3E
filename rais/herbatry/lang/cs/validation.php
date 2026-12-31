<?php

// Nejčastější hlášky v češtině; ostatní se automaticky vezmou z angličtiny (fallback).
return [
    'accepted' => 'Pole :attribute musí být přijato.',
    'between' => [
        'numeric' => 'Pole :attribute musí být mezi :min a :max.',
        'file' => 'Soubor :attribute musí mít velikost mezi :min a :max kB.',
        'string' => 'Pole :attribute musí mít délku mezi :min a :max znaky.',
    ],
    'confirmed' => 'Potvrzení pole :attribute se neshoduje.',
    'current_password' => 'Heslo není správné.',
    'email' => 'Pole :attribute musí být platná e-mailová adresa.',
    'image' => 'Pole :attribute musí být obrázek.',
    'integer' => 'Pole :attribute musí být celé číslo.',
    'lowercase' => 'Pole :attribute musí být psáno malými písmeny.',
    'max' => [
        'numeric' => 'Pole :attribute nesmí být větší než :max.',
        'file' => 'Soubor :attribute nesmí být větší než :max kB.',
        'string' => 'Pole :attribute nesmí být delší než :max znaků.',
    ],
    'mimes' => 'Soubor :attribute musí být typu: :values.',
    'min' => [
        'numeric' => 'Pole :attribute musí být alespoň :min.',
        'file' => 'Soubor :attribute musí mít alespoň :min kB.',
        'string' => 'Pole :attribute musí mít alespoň :min znaků.',
    ],
    'numeric' => 'Pole :attribute musí být číslo.',
    'required' => 'Pole :attribute je povinné.',
    'string' => 'Pole :attribute musí být text.',
    'unique' => 'Hodnota pole :attribute je již obsazená.',
    'uploaded' => 'Soubor :attribute se nepodařilo nahrát (možná je příliš velký).',
    'password' => [
        'letters' => 'Pole :attribute musí obsahovat alespoň jedno písmeno.',
        'mixed' => 'Pole :attribute musí obsahovat velké i malé písmeno.',
        'numbers' => 'Pole :attribute musí obsahovat alespoň jedno číslo.',
        'symbols' => 'Pole :attribute musí obsahovat alespoň jeden symbol.',
    ],

    'attributes' => [
        'name' => 'jméno',
        'email' => 'e-mail',
        'password' => 'heslo',
        'password_confirmation' => 'potvrzení hesla',
        'current_password' => 'současné heslo',
        'photo' => 'fotka',
        'comment' => 'poznámka',
        'accuracy' => 'přesnost GPS',
        'latitude' => 'zeměpisná šířka',
        'longitude' => 'zeměpisná délka',
        'gbif_key' => 'druh rostliny',
        'scientific_name' => 'vědecký název',
    ],
];
