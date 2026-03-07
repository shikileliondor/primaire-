<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const SETTINGS_SECTIONS = [
        'general',
        'academique',
        'financier',
        'notifications',
        'presence_discipline',
        'admin_securite',
    ];

    protected $fillable = [
        'name',
        'email',
        'role',
        'settings_sections',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'settings_sections' => 'array',
            'password' => 'hashed',
        ];
    }

    public function canManageSettingsSection(string $section): bool
    {
        if ($this->role === 'admin') {
            return true;
        }

        $allowedSections = $this->settings_sections;

        if (! is_array($allowedSections) || $allowedSections === []) {
            return false;
        }

        return in_array($section, $allowedSections, true);
    }
}
