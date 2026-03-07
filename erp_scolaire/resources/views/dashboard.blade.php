@extends('layouts.dashboard')

@section('title', 'Tableau de bord')

@section('content')
    <div class="topbar">
        <div class="top-title">▦ Tableau de bord</div>
        <div class="right-actions">
            <div class="time-box">
                <div>{{ now()->translatedFormat('l j F Y') }}</div>
                <strong>{{ now()->format('H:i:s') }}</strong>
            </div>
            <div class="icon-pill">🔔</div>
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
            <div>{{ auth()->user()->name }}</div>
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
            <p>Aperçu de votre inventaire</p>
        </div>

        <section class="cards">
            <article class="card" style="border-color:#3b82f6;">
                <h3>Total des produits</h3>
                <div class="value">--</div>
                <div class="hint" style="color:#64748b;">Aucune donnée</div>
            </article>
            <article class="card" style="border-color:#7c3aed;">
                <h3>Catégories</h3>
                <div class="value">--</div>
                <div class="hint" style="color:#64748b;">Aucune donnée</div>
            </article>
            <article class="card" style="border-color:#ef4444;">
                <h3>Produits en alerte</h3>
                <div class="value">--</div>
                <div class="hint" style="color:#64748b;">Aucune donnée</div>
            </article>
            <article class="card" style="border-color:#10b981;">
                <h3>Valeur du stock</h3>
                <div class="value">---</div>
                <div class="hint" style="color:#64748b;">Aucune donnée</div>
            </article>
        </section>

        <div class="grid-2">
            <section class="panel">
                <h2>Activité récente</h2>
                <p class="empty-state">Aucune activité à afficher.</p>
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
                <p class="empty-state" style="padding: 16px;">Aucune donnée d'évolution disponible.</p>
            </div>
        </section>
    </div>
@endsection
