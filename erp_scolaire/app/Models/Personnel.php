<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Personnel extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'telephone',
        'email',
        'adresse',
        'date_embauche',
        'statut',
    ];

    protected $casts = [
        'date_embauche' => 'date',
    ];

    public function affectations(): HasMany
    {
        return $this->hasMany(AffectationPersonnel::class);
    }

    public function conges(): HasMany
    {
        return $this->hasMany(Conge::class);
    }

    public function paies(): HasMany
    {
        return $this->hasMany(Paie::class);
    }
}
