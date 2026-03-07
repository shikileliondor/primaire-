<?php

namespace App\Services;

use App\Models\Parametre;
use App\Models\User;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class ParametreService
{
    public const SECTION_LABELS = [
        'general' => 'Général',
        'academique' => 'Académique',
        'financier' => 'Financier',
        'notifications' => 'Notifications',
        'presence_discipline' => 'Présence & discipline',
        'admin_securite' => 'Sécurité & administration',
    ];

    public function sectionLabels(): array
    {
        return self::SECTION_LABELS;
    }

    public function settingsGroupedBySection(): \Illuminate\Support\Collection
    {
        return Parametre::query()
            ->whereIn('section', array_keys(self::SECTION_LABELS))
            ->orderBy('id')
            ->get()
            ->groupBy('section');
    }

    public function accessibleSections(User $user): array
    {
        return collect(array_keys(self::SECTION_LABELS))
            ->filter(fn (string $section) => $user->canManageSettingsSection($section))
            ->values()
            ->all();
    }

    public function firstAccessibleSection(User $user): ?string
    {
        return $this->accessibleSections($user)[0] ?? null;
    }

    public function isValidSection(string $section): bool
    {
        return array_key_exists($section, self::SECTION_LABELS);
    }

    public function inputName(string $key): string
    {
        return 'param_'.$key;
    }

    public function paramsForSection(string $section): \Illuminate\Support\Collection
    {
        if (! $this->isValidSection($section)) {
            throw new InvalidArgumentException('Section invalide.');
        }

        return Parametre::query()
            ->where('section', $section)
            ->orderBy('id')
            ->get();
    }

    public function rulesForSection(string $section): array
    {
        $rules = [];

        foreach ($this->paramsForSection($section) as $param) {
            $rules[$this->inputName($param->cle)] = $this->rulesForInputType($param->input_type, $param->options);
        }

        return $rules;
    }

    public function updateSection(string $section, array $validated, array $requestData): void
    {
        $params = $this->paramsForSection($section);

        foreach ($params as $param) {
            $field = $this->inputName($param->cle);
            $value = $validated[$field] ?? null;

            if ($param->input_type === 'multiselect') {
                $value = json_encode(
                    array_values(array_filter((array) $value, fn ($item) => $item !== null && $item !== '')),
                    JSON_UNESCAPED_UNICODE
                );
            }

            if ($param->input_type === 'checkbox') {
                $value = filter_var($requestData[$field] ?? false, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
            }

            $param->update(['valeur' => $value]);
        }
    }

    private function rulesForInputType(string $inputType, mixed $options): array
    {
        $rules = ['nullable'];

        return match ($inputType) {
            'email' => [...$rules, 'email'],
            'url' => [...$rules, 'url'],
            'tel' => [...$rules, 'string', 'max:30'],
            'number' => [...$rules, 'numeric'],
            'textarea', 'text' => [...$rules, 'string', 'max:5000'],
            'select' => [...$rules, Rule::in(is_array($options) ? $options : [])],
            'multiselect' => ['nullable', 'array'],
            'checkbox' => ['nullable', 'boolean'],
            default => [...$rules, 'string'],
        };
    }
}
