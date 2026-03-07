<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    use HasFactory;

    protected $fillable = [
        'cle',
        'section',
        'valeur',
        'input_type',
        'options',
        'description',
        'is_system',
    ];

    protected $casts = [
        'options' => 'array',
        'is_system' => 'boolean',
    ];
}
