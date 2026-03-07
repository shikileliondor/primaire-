<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Eleve extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'sexe',
        'date_naissance',
        'statut',
        'classe_id',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    public function identification(): HasOne
    {
        return $this->hasOne(EleveIdentification::class);
    }

    public function contact(): HasOne
    {
        return $this->hasOne(EleveContact::class);
    }

    public function urgences(): HasMany
    {
        return $this->hasMany(EleveUrgence::class);
    }

    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(ParentContact::class, 'eleve_parent', 'eleve_id', 'parent_id')
            ->withPivot(['lien_parente', 'est_responsable_legal', 'est_contact_urgence', 'recoit_facture'])
            ->withTimestamps();
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function bulletins(): HasMany
    {
        return $this->hasMany(Bulletin::class);
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }

    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class);
    }
}
