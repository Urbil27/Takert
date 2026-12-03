<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Establishment extends Model
{
    use HasFactory;
    protected $table = 'establishments';

    protected $fillable = [
        'name',
        'address',
        'province_id',
        'municipality_id',
        'phone',
    ];

    public function menus(){
        return $this->hasMany(Menu::class, 'establishment_id');
    }
}
