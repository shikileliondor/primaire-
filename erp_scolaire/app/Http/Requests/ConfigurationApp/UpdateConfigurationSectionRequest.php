<?php

namespace App\Http\Requests\ConfigurationApp;

use App\Services\ParametreService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateConfigurationSectionRequest extends FormRequest
{
    public function authorize(ParametreService $parametreService): bool
    {
        $section = (string) $this->route('section');

        if (! $parametreService->isValidSection($section)) {
            return true;
        }

        return $this->user()?->canManageSettingsSection($section) === true;
    }

    public function rules(ParametreService $parametreService): array
    {
        $section = (string) $this->route('section');

        if (! $parametreService->isValidSection($section)) {
            return [];
        }

        return $parametreService->rulesForSection($section);
    }
}
