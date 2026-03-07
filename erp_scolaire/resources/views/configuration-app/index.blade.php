@extends('layouts.dashboard')

@section('title', 'Paramètres')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/configuration-app.css') }}">
@endpush

@section('content')
    <div class="settings-page">
        <header class="settings-header">
            <div>
                <h1>Tableau de bord</h1>
                <p>{{ now()->locale('fr')->translatedFormat('l j F Y à H:i') }} · Bienvenue, {{ auth()->user()->name }}</p>
            </div>
            <button type="button" class="header-refresh">⟳ Actualiser</button>
        </header>

        <div class="settings-section-title">
            <h2>Paramètres</h2>
            <p>Gérez les paramètres généraux, de paiement et d'email de votre application.</p>
        </div>

        @if (session('status'))
            <div class="settings-alert success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="settings-alert error">
                <ul style="padding-left: 16px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="settings-tabs">
            @foreach ($sectionLabels as $sectionKey => $label)
                @php
                    $isAccessible = in_array($sectionKey, $accessibleSections, true);
                @endphp

                <a
                    href="{{ $isAccessible ? route('configuration-app.index', ['tab' => $sectionKey]) : '#' }}"
                    class="tab-link {{ $activeSection === $sectionKey ? 'active' : '' }} {{ $isAccessible ? '' : 'disabled' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @foreach ($sectionLabels as $sectionKey => $label)
            @if ($activeSection === $sectionKey)
                @php
                    $settings = $settingsBySection[$sectionKey] ?? collect();
                @endphp

                <section class="settings-card">
                    @if (! in_array($sectionKey, $accessibleSections, true))
                        <p class="empty-state">Vous n'avez pas la permission de modifier cette section.</p>
                    @else
                        <h2>{{ $label }}</h2>
                        <p class="settings-subtitle">Tous les champs ci-dessous proviennent des paramètres seedés/migrés.</p>

                        <form method="POST" action="{{ route('configuration-app.update', $sectionKey) }}">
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
                                <button class="settings-save" type="submit">Enregistrer les paramètres</button>
                            </div>
                        </form>
                    @endif
                </section>
            @endif
        @endforeach
    </div>
@endsection
