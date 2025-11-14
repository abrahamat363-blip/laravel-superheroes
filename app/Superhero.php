<?php

namespace App;

use Illuminate\Database\Eloquent\Model; // Esto es obligatorio

class Superhero extends Model
{
    protected $fillable = [
        'real_name',
        'hero_name',
        'photo_url',
        'additional_info',
    ];
}
