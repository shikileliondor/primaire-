<aside class="sidebar">
    <div class="brand">
        ERP SCOLAIRE
        <small>Administration</small>
    </div>

    <div>
        <p class="section-title">Menu principal</p>
        <ul class="menu">
            <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><span>▦</span><small>Tableau de bord</small></a></li>
            <li><a href="#"><span>👨‍🎓</span><small>Gestion des élèves</small></a></li>
            <li><a href="#"><span>👩‍🏫</span><small>Gestion des enseignants</small></a></li>
            <li><a href="#"><span>🏫</span><small>Gestion des classes</small></a></li>
            <li><a href="#"><span>📘</span><small>Gestion des matières</small></a></li>
            <li><a href="#"><span>📝</span><small>Compositions / Évaluations</small></a></li>
            <li><a href="#"><span>💳</span><small>Paiements scolaires</small></a></li>
            @php($settingsOpen = request()->routeIs('configuration-app.*'))
            <li class="menu-group">
                <details class="menu-dropdown" {{ $settingsOpen ? "open" : "" }}>
                    <summary class="{{ $settingsOpen ? 'active' : '' }}">
                        <span>⚙️</span>
                        <small>Paramètres</small>
                    </summary>

                    <ul class="submenu">
                        <li><a href="{{ route('configuration-app.index') }}" class="{{ request()->fullUrlIs('*tab=general') || (! request()->has('tab') && request()->routeIs('configuration-app.index')) ? 'active' : '' }}"><span>•</span><small>Configuration App</small></a></li>
                        <li><a href="{{ route('configuration-app.index', ['tab' => 'academique']) }}" class="{{ request('tab') === 'academique' ? 'active' : '' }}"><span>•</span><small>Utilisateurs</small></a></li>
                        <li><a href="{{ route('configuration-app.index', ['tab' => 'admin_securite']) }}" class="{{ request('tab') === 'admin_securite' ? 'active' : '' }}"><span>•</span><small>Rôles & Permissions</small></a></li>
                        <li><a href="{{ route('configuration-app.index', ['tab' => 'notifications']) }}" class="{{ request('tab') === 'notifications' ? 'active' : '' }}"><span>•</span><small>Journal d'activités</small></a></li>
                        <li><a href="{{ route('configuration-app.index', ['tab' => 'presence_discipline']) }}" class="{{ request('tab') === 'presence_discipline' ? 'active' : '' }}"><span>•</span><small>Formation vidéos</small></a></li>
                        <li><a href="{{ route('configuration-app.index', ['tab' => 'financier']) }}" class="{{ request('tab') === 'financier' ? 'active' : '' }}"><span>•</span><small>Feedbacks & Bugs</small></a></li>
                    </ul>
                </details>
            </li>
        </ul>
    </div>
</aside>
