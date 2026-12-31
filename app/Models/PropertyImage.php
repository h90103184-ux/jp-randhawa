<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class PropertyImage extends Model
{
    protected $guarded = ['id'];

    protected function url(): Attribute
    {
        return Attribute::get(fn () => asset('images/properties/'.$this->path));
    }
}
