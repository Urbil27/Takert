<?php

/*
 * Spanish messages for the validation rules this application uses. Any rule
 * not listed here falls back to the framework's English message.
 */
return [
    'accepted' => 'Debes aceptar el campo :attribute.',
    'array' => 'El campo :attribute debe ser una lista.',
    'between' => [
        'numeric' => 'El campo :attribute debe estar entre :min y :max.',
    ],
    'boolean' => 'El campo :attribute debe ser verdadero o falso.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'current_password' => 'La contraseña es incorrecta.',
    'decimal' => 'El campo :attribute debe tener :decimal decimales.',
    'email' => 'El campo :attribute debe ser un correo electrónico válido.',
    'enum' => 'El valor seleccionado en :attribute no es válido.',
    'exists' => 'El valor seleccionado en :attribute no es válido.',
    'file' => 'El campo :attribute debe ser un archivo.',
    'image' => 'El campo :attribute debe ser una imagen.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'max' => [
        'file' => 'El archivo :attribute no puede superar los :max kilobytes.',
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],
    'mimes' => 'El campo :attribute debe ser un archivo de tipo: :values.',
    'min' => [
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'numeric' => 'El campo :attribute debe ser un número.',
    'prohibited_unless' => 'El campo :attribute no está permitido salvo que :other sea :values.',
    'required' => 'El campo :attribute es obligatorio.',
    'required_if' => 'El campo :attribute es obligatorio cuando :other es :value.',
    'string' => 'El campo :attribute debe ser un texto.',
    'unique' => 'El valor de :attribute ya está en uso.',
    'uploaded' => 'No se pudo subir el archivo :attribute.',

    'values' => [
        'type' => [
            'set_menu' => 'menú del día',
            'pdf' => 'PDF',
        ],
    ],

    'attributes' => [
        'address' => 'dirección',
        'current_password' => 'contraseña actual',
        'description' => 'descripción',
        'email' => 'correo electrónico',
        'footer_note' => 'nota inferior',
        'header_note' => 'nota superior',
        'icon' => 'icono',
        'image' => 'imagen',
        'latitude' => 'latitud',
        'longitude' => 'longitud',
        'municipality_id' => 'municipio',
        'name' => 'nombre',
        'password' => 'contraseña',
        'pdf' => 'archivo PDF',
        'phone' => 'teléfono',
        'price' => 'precio',
        'privacy_policy' => 'política de privacidad',
        'province_id' => 'provincia',
        'type' => 'formato',
    ],
];
