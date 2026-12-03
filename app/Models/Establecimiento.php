<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Establecimiento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'cif',
        'direccion',
        'provincia',
        'municipio',
        'telefono',
    ];

    public function cartas(){
        return $this->hasMany(Carta::class);
    }
}
