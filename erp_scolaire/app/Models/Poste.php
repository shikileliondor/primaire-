<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Poste extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nom_poste',
        'description',
    ];

    public function affectations(): HasMany
    {
        return $this->hasMany(AffectationPersonnel::class);
    }
}
