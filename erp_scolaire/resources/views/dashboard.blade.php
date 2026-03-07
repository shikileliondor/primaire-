@extends('layouts.dashboard')

@section('title', 'Tableau de bord')

@section('content')
    <div class="topbar">
        <div class="top-title">▦ Tableau de bord</div>
        <div class="right-actions">
            <div class="time-box">
                <div>samedi 7 mars 2026</div>
                <strong>07:49:08</strong>
            </div>
            <div class="icon-pill">🔔</div>
            <div class="avatar">M</div>
            <div>Morel</div>
            <div class="icon-pill">↻</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="icon-pill" style="cursor:pointer; border:none;">⎋</button>
            </form>
        </div>
    </div>

    <div class="content">
        <div class="headline">
            <h1>Tableau de bord</h1>
            <p>Bienvenue sur DYM STOCK - Aperçu de votre inventaire</p>
        </div>

        <section class="cards">
            <article class="card" style="border-color:#3b82f6;">
                <h3>Total des produits</h3>
                <div class="value">1033</div>
                <div class="hint" style="color:#10b981;">↗ +2.5% ce mois</div>
            </article>
            <article class="card" style="border-color:#7c3aed;">
                <h3>Catégories</h3>
                <div class="value">13</div>
                <div class="hint" style="color:#7c3aed;">Groupes de produits</div>
            </article>
            <article class="card" style="border-color:#ef4444;">
                <h3>Produits en alerte</h3>
                <div class="value">2528</div>
                <div class="hint" style="color:#ef4444;">⚠ Stock faible ou épuisé</div>
            </article>
            <article class="card" style="border-color:#10b981;">
                <h3>Valeur du stock</h3>
                <div class="value">---</div>
                <div class="hint" style="color:#10b981;">$ Estimation actuelle</div>
            </article>
        </section>

        <div class="grid-2">
            <section class="panel">
                <h2>Activité récente</h2>
                <ul class="activity">
                    <li><strong>Sortie de 3 Mastic Americain 1 kg</strong><span>06 mars, 18:14</span></li>
                    <li><strong>Sortie de 5 Wash Primer - Apprêt Primocolor Filler</strong><span>06 mars, 18:12</span></li>
                    <li><strong>Sortie de 12 Cheville plastique gris 10</strong><span>06 mars, 18:10</span></li>
                    <li><strong>Sortie de 1 Disque à Poncer ø115x22.23</strong><span>06 mars, 18:07</span></li>
                </ul>
            </section>

            <section class="panel">
                <h2>Actions rapides</h2>
                <div class="quick-actions">
                    <button style="background:#10b981;">Entrée</button>
                    <button style="background:#ef4444;">Sortie</button>
                    <button style="background:#020617;">Inventaire</button>
                    <button style="background:#7c3aed;">Transfert</button>
                </div>
            </section>
        </div>

        <section class="panel">
            <h2>Évolution du stock</h2>
            <div class="chart">
                <div class="line" style="top:20%;"></div>
                <div class="line" style="top:40%;"></div>
                <div class="line" style="top:60%;"></div>
                <div class="line" style="top:80%;"></div>
                <svg viewBox="0 0 1000 260" preserveAspectRatio="none" aria-hidden="true">
                    <polyline points="20,220 130,80 210,190 300,110 390,180 470,120 560,170 650,90 740,200 840,130 960,170"
                              fill="none" stroke="#3b82f6" stroke-width="4" />
                    <polyline points="20,190 140,160 230,200 320,170 420,210 520,140 620,220 720,130 820,180 930,90"
                              fill="none" stroke="#ef4444" stroke-width="4" />
                </svg>
            </div>
        </section>
    </div>
@endsection
