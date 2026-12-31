<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    protected $fillable = ['property_id', 'name', 'email', 'phone', 'preferred_date', 'message'];

    protected function casts(): array
    {
        return ['preferred_date' => 'date', 'emailed_at' => 'datetime'];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
