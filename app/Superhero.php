<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Superhero extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'real_name',
        'hero_name',
        'photo_url',
        'additional_info',
    ];
}
