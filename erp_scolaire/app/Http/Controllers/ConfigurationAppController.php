<?php

namespace App\Http\Controllers;

use App\Models\Parametre;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ConfigurationAppController extends Controller
{
    private const SECTION_LABELS = [
        'general' => 'Général',
        'academique' => 'Académique',
        'financier' => 'Financier',
        'notifications' => 'Notifications',
        'presence_discipline' => 'Présence & Discipline',
        'admin_securite' => 'Sécurité & Administration',
    ];

    public function index(Request $request): View
    {
        $sections = array_keys(self::SECTION_LABELS);
        $activeSection = $request->string('tab')->toString();

        if (! in_array($activeSection, $sections, true)) {
            $activeSection = $this->firstAccessibleSection($request->user());
        }

        abort_unless($activeSection !== null, 403);

        $settingsBySection = Parametre::query()
            ->whereIn('section', $sections)
            ->orderBy('id')
            ->get()
            ->groupBy('section');

        return view('configuration-app.index', [
            'sectionLabels' => self::SECTION_LABELS,
            'accessibleSections' => $this->accessibleSections($request->user()),
            'activeSection' => $activeSection,
            'settingsBySection' => $settingsBySection,
        ]);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        abort_unless(array_key_exists($section, self::SECTION_LABELS), 404);
        abort_unless($request->user()->canManageSettingsSection($section), 403);

        $params = Parametre::query()
            ->where('section', $section)
            ->orderBy('id')
            ->get();

        $rules = [];

        foreach ($params as $param) {
            $field = $this->inputName($param->cle);
            $rules[$field] = $this->rulesFor($param->input_type, $param->options);
        }

        $validated = $request->validate($rules);

        foreach ($params as $param) {
            $field = $this->inputName($param->cle);
            $value = $validated[$field] ?? null;

            if ($param->input_type === 'multiselect') {
                $value = json_encode(array_values(array_filter((array) $value, fn ($item) => $item !== null && $item !== '')), JSON_UNESCAPED_UNICODE);
            }

            if ($param->input_type === 'checkbox') {
                $value = $request->boolean($field) ? '1' : '0';
            }

            $param->update(['valeur' => $value]);
        }

        return redirect()
            ->route('configuration-app.index', ['tab' => $section])
            ->with('status', 'Section "'.self::SECTION_LABELS[$section].'" mise à jour avec succès.');
    }

    private function rulesFor(string $inputType, mixed $options): array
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
            default => [...$rules, 'string'],
        };
    }

    private function accessibleSections(User $user): array
    {
        return collect(array_keys(self::SECTION_LABELS))
            ->filter(fn (string $section) => $user->canManageSettingsSection($section))
            ->values()
            ->all();
    }

    private function firstAccessibleSection(User $user): ?string
    {
        return $this->accessibleSections($user)[0] ?? null;
    }

    private function inputName(string $key): string
    {
        return 'param_'.$key;
    }
}
