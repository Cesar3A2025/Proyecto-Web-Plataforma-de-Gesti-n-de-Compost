<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Material extends Model
{
    protected $fillable = [
        'name', 'description', 'clasificacion', 'aptitud', 'type_category', 'idModifier'
    ];
}
