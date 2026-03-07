@extends('layouts.dashboard')

@section('title', 'Paramètres')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/configuration-app.css') }}">
@endpush

@section('content')
    <div
        class="settings-page"
        x-data="configurationApp({
            activeTab: @js($activeSection),
            csrfToken: @js(csrf_token()),
            updateUrlTemplate: @js(route('configuration-app.update', ['section' => '__SECTION__']))
        })"
    >
        <header class="settings-header">
            <div>
                <h1>Tableau de bord</h1>
                <p>{{ now()->locale('fr')->translatedFormat('l j F Y à H:i') }} · Bienvenue, {{ auth()->user()->name }}</p>
            </div>
            <button type="button" class="header-refresh" @click="window.location.reload()">⟳ Actualiser</button>
        </header>

        <div class="settings-section-title">
            <h2>Paramètres</h2>
            <p>Modifiez vos paramètres sans rechargement de page (mise à jour instantanée).</p>
        </div>

        @if (session('status'))
            <div class="settings-alert success">{{ session('status') }}</div>
        @endif

        <div class="settings-alert success" x-show="statusMessage" x-text="statusMessage" x-cloak></div>

        <template x-if="errors.length">
            <div class="settings-alert error" x-cloak>
                <ul style="padding-left: 16px;">
                    <template x-for="(error, index) in errors" :key="index">
                        <li x-text="error"></li>
                    </template>
                </ul>
            </div>
        </template>

        <div class="settings-tabs">
            @foreach ($sectionLabels as $sectionKey => $label)
                @php
                    $isAccessible = in_array($sectionKey, $accessibleSections, true);
                @endphp

                <button
                    type="button"
                    @click="setTab('{{ $sectionKey }}')"
                    class="tab-link {{ $isAccessible ? '' : 'disabled' }}"
                    :class="{ active: activeTab === '{{ $sectionKey }}' }"
                    @disabled(! $isAccessible)
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        @foreach ($sectionLabels as $sectionKey => $label)
            @php
                $settings = $settingsBySection[$sectionKey] ?? collect();
                $isAccessible = in_array($sectionKey, $accessibleSections, true);
            @endphp

            <section class="settings-card" x-show="activeTab === '{{ $sectionKey }}'" x-cloak>
                @if (! $isAccessible)
                    <p class="empty-state">Vous n'avez pas la permission de modifier cette section.</p>
                @else
                    <h2>{{ $label }}</h2>
                    <p class="settings-subtitle">Tous les champs ci-dessous proviennent des paramètres seedés/migrés.</p>

                    <form method="POST" action="{{ route('configuration-app.update', $sectionKey) }}" @submit.prevent="saveSection($event, '{{ $sectionKey }}')">
                        @csrf
                        @method('PUT')

                        <div class="settings-grid">
                            @foreach ($settings as $setting)
                                @php
                                    $fieldName = 'param_' . $setting->cle;
                                    $rawValue = old($fieldName, $setting->valeur);
                                    $multiValue = [];

                                    if ($setting->input_type === 'multiselect') {
                                        $decoded = json_decode($rawValue ?? '[]', true);
                                        $multiValue = is_array($decoded) ? $decoded : [];
                                    }
                                @endphp

                                <div class="field-wrap {{ $setting->input_type === 'textarea' ? 'full' : '' }}">
                                    <label for="{{ $fieldName }}">{{ str_replace('_', ' ', ucfirst($setting->cle)) }}</label>

                                    @if ($setting->input_type === 'textarea')
                                        <textarea id="{{ $fieldName }}" name="{{ $fieldName }}">{{ $rawValue }}</textarea>
                                    @elseif ($setting->input_type === 'select')
                                        <select id="{{ $fieldName }}" name="{{ $fieldName }}">
                                            <option value="">-- Sélectionner --</option>
                                            @foreach (($setting->options ?? []) as $option)
                                                <option value="{{ $option }}" @selected((string) $rawValue === (string) $option)>{{ $option }}</option>
                                            @endforeach
                                        </select>
                                    @elseif ($setting->input_type === 'multiselect')
                                        <select id="{{ $fieldName }}" name="{{ $fieldName }}[]" multiple>
                                            @foreach (($setting->options ?? $multiValue) as $option)
                                                <option value="{{ $option }}" @selected(in_array($option, $multiValue, true))>{{ $option }}</option>
                                            @endforeach
                                        </select>
                                    @elseif ($setting->input_type === 'checkbox')
                                        <input
                                            id="{{ $fieldName }}"
                                            name="{{ $fieldName }}"
                                            type="checkbox"
                                            value="1"
                                            @checked((string) $rawValue === '1')
                                        >
                                    @else
                                        <input
                                            id="{{ $fieldName }}"
                                            name="{{ $fieldName }}"
                                            type="{{ in_array($setting->input_type, ['text', 'email', 'url', 'number', 'tel'], true) ? $setting->input_type : 'text' }}"
                                            value="{{ $rawValue }}"
                                        >
                                    @endif

                                    @if ($setting->description)
                                        <small>{{ $setting->description }}</small>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="settings-actions">
                            <button class="settings-save" type="submit" :disabled="isSaving" :class="{ 'is-loading': isSaving }">
                                <span x-show="!isSaving">Enregistrer les paramètres</span>
                                <span x-show="isSaving" x-cloak>Enregistrement...</span>
                            </button>
                        </div>
                    </form>
                @endif
            </section>
        @endforeach
    </div>

    <script>
        function configurationApp(config) {
            return {
                activeTab: config.activeTab,
                csrfToken: config.csrfToken,
                updateUrlTemplate: config.updateUrlTemplate,
                isSaving: false,
                statusMessage: '',
                errors: [],

                setTab(tab) {
                    this.activeTab = tab;
                    this.statusMessage = '';
                    this.errors = [];
                },

                async saveSection(event, section) {
                    this.isSaving = true;
                    this.statusMessage = '';
                    this.errors = [];

                    const form = event.target;
                    const formData = new FormData(form);
                    formData.append('_method', 'PUT');

                    try {
                        const response = await fetch(this.updateUrlTemplate.replace('__SECTION__', section), {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': this.csrfToken,
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        const payload = await response.json();

                        if (! response.ok) {
                            this.errors = Object.values(payload.errors ?? {}).flat();

                            if (! this.errors.length && payload.message) {
                                this.errors = [payload.message];
                            }

                            return;
                        }

                        this.statusMessage = payload.status ?? 'Paramètres mis à jour.';
                    } catch (error) {
                        this.errors = ['Erreur réseau. Veuillez réessayer.'];
                    } finally {
                        this.isSaving = false;
                    }
                }
            }
        }
    </script>
@endsection
