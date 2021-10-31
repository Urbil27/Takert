<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Establecimiento extends Model
{
  
    use HasFactory, Billable;
    public function cartas(){
        return $this->hasMany(Carta::class);
    }
}
