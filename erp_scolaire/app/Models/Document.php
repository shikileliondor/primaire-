<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'libelle',
        'categorie',
        'fichier',
        'mime_type',
        'taille',
        'date_document',
        'date_expiration',
        'statut',
        'description',
    ];

    protected $casts = [
        'date_document' => 'date',
        'date_expiration' => 'date',
    ];

    public function eleves(): MorphToMany
    {
        return $this->morphedByMany(Eleve::class, 'documentable')->withPivot('is_principal')->withTimestamps();
    }

    public function personnels(): MorphToMany
    {
        return $this->morphedByMany(Personnel::class, 'documentable')->withPivot('is_principal')->withTimestamps();
    }
}
