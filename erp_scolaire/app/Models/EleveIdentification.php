<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EleveIdentification extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'eleve_id',
        'lieu_naissance',
        'nationalite',
        'numero_acte_naissance',
        'adresse',
        'date_inscription',
        'photo',
    ];

    protected $casts = [
        'date_inscription' => 'date',
    ];

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }
}
