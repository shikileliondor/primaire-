@extends('layouts.dashboard')

@section('title', 'Paramètres')

@section('content')
    <style>
        @import url('https://fonts.bunny.net/css?family=outfit:400,500,600,700,800&display=swap');

        .settings-page,
        .settings-page * {
            font-family: Outfit, Inter, "Segoe UI", system-ui, -apple-system, sans-serif;
        }

        .settings-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .settings-hero {
            background: linear-gradient(120deg, #1e1b4b 0%, #312e81 40%, #4338ca 100%);
            color: #fff;
            border-radius: 18px;
            padding: 20px 24px;
            box-shadow: 0 12px 35px rgba(49, 46, 129, 0.35);
            display: flex;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .settings-hero h1 {
            font-size: 30px;
            margin-bottom: 4px;
            letter-spacing: -0.01em;
        }

        .settings-hero p {
            color: rgba(224, 231, 255, 0.95);
            max-width: 760px;
            line-height: 1.6;
        }

        .settings-hero .user-badge {
            align-self: flex-start;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            font-weight: 600;
            font-size: 13px;
        }

        .settings-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            background: #ffffff;
            padding: 10px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .tab-link {
            padding: 10px 14px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            color: #334155;
            border: 1px solid transparent;
            transition: all .18s ease;
        }

        .tab-link.active {
            background: #eef2ff;
            color: #3730a3;
            border-color: #c7d2fe;
        }

        .tab-link:hover {
            transform: translateY(-1px);
            background: #f8fafc;
        }

        .tab-link.disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        .settings-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
            padding: 22px;
        }

        .settings-card h2 {
            font-size: 24px;
            margin-bottom: 6px;
            color: #0f172a;
        }

        .settings-subtitle {
            color: #64748b;
            margin-bottom: 18px;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .field-wrap {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field-wrap.full {
            grid-column: span 2;
        }

        .field-wrap label {
            color: #1e293b;
            font-weight: 700;
            font-size: 14px;
        }

        .field-wrap input,
        .field-wrap textarea,
        .field-wrap select {
            width: 100%;
            border: 1px solid #cbd5e1;
            background: #fff;
            border-radius: 11px;
            padding: 10px 12px;
            color: #0f172a;
            font-size: 14px;
        }

        .field-wrap textarea {
            min-height: 110px;
            resize: vertical;
        }

        .field-wrap select[multiple] {
            min-height: 130px;
        }

        .field-wrap small {
            color: #64748b;
            line-height: 1.45;
            font-size: 12px;
        }

        .settings-alert {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid;
            margin-bottom: 14px;
        }

        .settings-alert.success {
            background: #ecfdf5;
            border-color: #86efac;
            color: #166534;
        }

        .settings-alert.error {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .settings-actions {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
        }

        .settings-save {
            border: none;
            border-radius: 11px;
            background: linear-gradient(120deg, #4f46e5, #4338ca);
            color: #fff;
            padding: 11px 18px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .03em;
            cursor: pointer;
            box-shadow: 0 9px 20px rgba(79, 70, 229, 0.35);
        }

        @media (max-width: 900px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }

            .field-wrap.full {
                grid-column: span 1;
            }

            .settings-hero h1 {
                font-size: 26px;
            }
        }
    </style>

    <div class="settings-page">
        <div class="settings-hero">
            <div>
                <h1>Module paramètres</h1>
                <p>
                    Gérez les paramètres généraux, académiques, financiers, notifications et sécurité à partir des clés
                    dynamiques stockées en base de données.
                </p>
            </div>
            <span class="user-badge">{{ auth()->user()->name }}</span>
        </div>

        @if (session('status'))
            <div class="settings-alert success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="settings-alert error">
                <ul style="padding-left:16px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="settings-tabs">
            @foreach ($sectionLabels as $sectionKey => $label)
                @php($isAccessible = in_array($sectionKey, $accessibleSections, true))
                <a
                    href="{{ $isAccessible ? route('configuration-app.index', ['tab' => $sectionKey]) : '#' }}"
                    class="tab-link {{ $activeSection === $sectionKey ? 'active' : '' }} {{ $isAccessible ? '' : 'disabled' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @foreach ($sectionLabels as $sectionKey => $label)
            @continue($activeSection !== $sectionKey)

            @php($settings = $settingsBySection[$sectionKey] ?? collect())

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
                                    $fieldName = 'param_'.$setting->cle;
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
        @endforeach
    </div>
@endsection
