@extends('layouts.dashboard')

@section('title', 'Configuration App')

@section('content')
    <div class="topbar">
        <div class="top-title">⚙️ Configuration App</div>
        <div class="right-actions">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
            <div>{{ auth()->user()->name }}</div>
        </div>
    </div>

    <div class="content">
        <div class="headline">
            <h1>Paramètres de l'application</h1>
            <p>Configurez les sections Général, Académique, Financier, Notifications, Présence/Discipline et Sécurité.</p>
        </div>

        @if (session('status'))
            <div style="background:#dcfce7;color:#166534;border:1px solid #86efac;border-radius:12px;padding:12px;margin-bottom:16px;">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:12px;padding:12px;margin-bottom:16px;">
                <ul style="padding-left: 16px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="panel" style="margin-bottom:16px;">
            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                @foreach ($sectionLabels as $sectionKey => $label)
                    @php($isAccessible = in_array($sectionKey, $accessibleSections, true))
                    <a
                        href="{{ $isAccessible ? route('configuration-app.index', ['tab' => $sectionKey]) : '#' }}"
                        style="padding:8px 12px;border-radius:10px;text-decoration:none;font-weight:700;
                            {{ $activeSection === $sectionKey ? 'background:#2563eb;color:#fff;' : 'background:#e2e8f0;color:#334155;' }}
                            {{ $isAccessible ? '' : 'opacity:.45;pointer-events:none;' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        @foreach ($sectionLabels as $sectionKey => $label)
            @continue($activeSection !== $sectionKey)

            @php($settings = $settingsBySection[$sectionKey] ?? collect())

            @if (! in_array($sectionKey, $accessibleSections, true))
                <section class="panel">
                    <p class="empty-state">Vous n'avez pas la permission de modifier cette section.</p>
                </section>
            @else
                <section class="panel">
                    <h2 style="margin-bottom: 16px;">{{ $label }}</h2>

                    <form method="POST" action="{{ route('configuration-app.update', $sectionKey) }}">
                        @csrf
                        @method('PUT')

                        <div style="display:grid;grid-template-columns: repeat(2,minmax(0,1fr));gap:14px;">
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

                                <div style="display:flex;flex-direction:column;gap:6px;{{ $setting->input_type === 'textarea' ? 'grid-column: span 2;' : '' }}">
                                    <label for="{{ $fieldName }}" style="font-weight:700;">{{ str_replace('_', ' ', ucfirst($setting->cle)) }}</label>

                                    @if ($setting->input_type === 'textarea')
                                        <textarea id="{{ $fieldName }}" name="{{ $fieldName }}" rows="3" style="border:1px solid #cbd5e1;border-radius:10px;padding:10px;">{{ $rawValue }}</textarea>
                                    @elseif ($setting->input_type === 'select')
                                        <select id="{{ $fieldName }}" name="{{ $fieldName }}" style="border:1px solid #cbd5e1;border-radius:10px;padding:10px;">
                                            <option value="">-- Sélectionner --</option>
                                            @foreach (($setting->options ?? []) as $option)
                                                <option value="{{ $option }}" @selected((string) $rawValue === (string) $option)>{{ $option }}</option>
                                            @endforeach
                                        </select>
                                    @elseif ($setting->input_type === 'multiselect')
                                        <select id="{{ $fieldName }}" name="{{ $fieldName }}[]" multiple style="border:1px solid #cbd5e1;border-radius:10px;padding:10px;min-height:120px;">
                                            @foreach (($setting->options ?? $multiValue) as $option)
                                                <option value="{{ $option }}" @selected(in_array($option, $multiValue, true))>{{ $option }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input
                                            id="{{ $fieldName }}"
                                            name="{{ $fieldName }}"
                                            type="{{ in_array($setting->input_type, ['text', 'email', 'url', 'number', 'tel'], true) ? $setting->input_type : 'text' }}"
                                            value="{{ $rawValue }}"
                                            style="border:1px solid #cbd5e1;border-radius:10px;padding:10px;"
                                        >
                                    @endif

                                    @if ($setting->description)
                                        <small style="color:#64748b;">{{ $setting->description }}</small>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div style="margin-top:16px;display:flex;justify-content:flex-end;">
                            <button type="submit" style="border:none;border-radius:10px;background:#2563eb;color:#fff;padding:10px 16px;font-weight:700;cursor:pointer;">
                                Enregistrer {{ $label }}
                            </button>
                        </div>
                    </form>
                </section>
            @endif
        @endforeach
    </div>
@endsection
