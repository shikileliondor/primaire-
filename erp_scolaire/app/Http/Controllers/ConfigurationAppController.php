<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConfigurationApp\UpdateConfigurationSectionRequest;
use App\Services\ParametreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConfigurationAppController extends Controller
{
    public function __construct(private readonly ParametreService $parametreService)
    {
    }

    public function index(Request $request): View
    {
        $sections = array_keys($this->parametreService->sectionLabels());
        $activeSection = $request->string('tab')->toString();

        if (! in_array($activeSection, $sections, true)) {
            $activeSection = $this->parametreService->firstAccessibleSection($request->user());
        }

        abort_unless($activeSection !== null, 403);

        return view('configuration-app.index', [
            'sectionLabels' => $this->parametreService->sectionLabels(),
            'accessibleSections' => $this->parametreService->accessibleSections($request->user()),
            'activeSection' => $activeSection,
            'settingsBySection' => $this->parametreService->settingsGroupedBySection(),
        ]);
    }

    public function update(UpdateConfigurationSectionRequest $request, string $section): RedirectResponse|JsonResponse
    {
        abort_unless($this->parametreService->isValidSection($section), 404);

        $validated = $request->validated();

        $this->parametreService->updateSection($section, $validated, $request->all());

        $sectionLabel = $this->parametreService->sectionLabels()[$section];

        $message = 'Section "'.$sectionLabel.'" mise à jour avec succès.';

        if ($request->expectsJson()) {
            return response()->json(['status' => $message]);
        }

        return redirect()
            ->route('configuration-app.index', ['tab' => $section])
            ->with('status', $message);
    }
}
