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
            <li><a href="{{ route('configuration-app.index') }}" class="{{ request()->routeIs('configuration-app.*') ? 'active' : '' }}"><span>⚙️</span><small>Configuration App</small></a></li>
            <li><a href="#"><span>👥</span><small>Utilisateurs</small></a></li>
            <li><a href="#"><span>🔐</span><small>Rôles & Permissions</small></a></li>
            <li><a href="#"><span>📜</span><small>Journal d'activités</small></a></li>
            <li><a href="#"><span>🎥</span><small>Formation vidéos</small></a></li>
            <li><a href="#"><span>🛠️</span><small>Feedbacks & Bugs</small></a></li>
        </ul>
    </div>
</aside>
