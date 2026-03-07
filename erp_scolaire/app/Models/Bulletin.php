<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bulletin extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'eleve_id',
        'composition_id',
        'moyenne_generale',
        'classement',
        'appreciation',
    ];

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }

    public function composition(): BelongsTo
    {
        return $this->belongsTo(Composition::class);
    }
}
