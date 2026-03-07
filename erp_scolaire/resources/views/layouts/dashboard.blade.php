<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tableau de bord')</title>
    <style>
        :root {
            --bg: #f3f4f6;
            --panel: #ffffff;
            --sidebar: #17253f;
            --sidebar-soft: #203251;
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --text: #0f172a;
            --muted: #64748b;
            --danger: #ef4444;
            --success: #10b981;
            --purple: #7c3aed;
            --shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            --radius: 16px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Inter, "Segoe UI", system-ui, -apple-system, sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
        }

        .app {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 270px 1fr;
        }

        .sidebar {
            background: var(--sidebar);
            color: #d8e2f0;
            padding: 18px 14px;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .brand {
            background: linear-gradient(135deg, #5662f6, #3b82f6);
            border-radius: 14px;
            padding: 18px;
            font-weight: 700;
            box-shadow: var(--shadow);
        }

        .brand small {
            display: block;
            font-weight: 500;
            color: #dbeafe;
            margin-top: 2px;
        }

        .section-title {
            color: #96a8c3;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin: 4px 0 10px;
            font-weight: 600;
        }

        .menu {
            list-style: none;
            display: grid;
            gap: 6px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #d8e2f0;
            text-decoration: none;
            padding: 11px 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            transition: .2s;
        }

        .menu a span {
            font-size: 14px;
        }

        .menu a small {
            font-size: 14px;
            font-weight: 600;
        }

        .menu a.active {
            background: linear-gradient(90deg, #3b82f6, #5b5df2);
            color: #fff;
        }

        .menu a:hover {
            background: rgba(148, 163, 184, .15);
        }

        main {
            padding: 20px;
            overflow: auto;
        }

        .topbar {
            background: var(--panel);
            border-radius: var(--radius);
            padding: 14px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
        }

        .top-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 22px;
            font-weight: 800;
        }

        .right-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            color: var(--muted);
        }

        .time-box, .icon-pill {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 10px 14px;
        }

        .time-box strong {
            display: block;
            color: var(--primary-dark);
            font-size: 20px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #5b5df2, #3b82f6);
        }

        .content {
            margin-top: 18px;
            background: #f1f5f9;
            border-radius: var(--radius);
            padding: 26px;
            min-height: calc(100vh - 130px);
        }

        .headline h1 {
            font-size: 32px;
            margin-bottom: 6px;
        }

        .headline p {
            color: #475569;
            font-size: 22px;
            margin-bottom: 24px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .card {
            border-radius: var(--radius);
            background: #fff;
            border-top: 4px solid;
            box-shadow: var(--shadow);
            padding: 18px;
            min-height: 140px;
        }

        .card h3 { color: #64748b; font-weight: 600; margin-bottom: 6px; font-size: 18px; }
        .card .value { font-size: 30px; font-weight: 800; margin-bottom: 8px; }
        .card .hint { font-weight: 700; font-size: 18px; }

        .grid-2 {
            display: grid;
            grid-template-columns: 1.1fr 1.9fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        .panel {
            background: #fff;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 20px;
        }

        .panel h2 { font-size: 26px; margin-bottom: 14px; }

        .activity {
            list-style: none;
            display: grid;
            gap: 12px;
        }

        .activity li {
            border-left: 4px solid var(--danger);
            padding-left: 12px;
        }

        .activity strong { display: block; margin-bottom: 4px; font-size: 18px; }
        .activity span { color: #64748b; font-size: 15px; }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .quick-actions button {
            border: none;
            border-radius: 14px;
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            padding: 16px 12px;
            cursor: pointer;
        }

        .empty-state {
            color: var(--muted);
            font-size: 15px;
            font-weight: 500;
            line-height: 1.5;
        }

        .chart {
            height: 210px;
            margin-top: 12px;
            border-radius: 14px;
            background: linear-gradient(180deg, #f8fafc, #edf2f7);
            position: relative;
            overflow: hidden;
        }

        .line {
            position: absolute;
            left: 0;
            right: 0;
            border-top: 1px solid #dbe2eb;
        }

        .chart svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        @media (max-width: 1200px) {
            .top-title { font-size: 20px; }
            .headline h1 { font-size: 28px; }
            .headline p { font-size: 18px; }
            .cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-2 { grid-template-columns: 1fr; }
            .quick-actions { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 900px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { display: none; }
            .content { padding: 18px; }
            .cards { grid-template-columns: 1fr; }
            .topbar { flex-direction: column; align-items: flex-start; gap: 12px; }
        }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            DYM STOCK
            <small>Gestion de stock</small>
        </div>

        <div>
            <p class="section-title">Navigation</p>
            <ul class="menu">
                <li><a href="{{ route('dashboard') }}" class="active"><span>▦</span><small>Tableau de bord</small></a></li>
                <li><a href="#"><span>☑</span><small>Liste des produits</small></a></li>
                <li><a href="#"><span>⊕</span><small>Entrée de produit</small></a></li>
                <li><a href="#"><span>⊖</span><small>Sortie de produit</small></a></li>
                <li><a href="#"><span>☰</span><small>Réservations</small></a></li>
            </ul>
        </div>

        <div>
            <p class="section-title">Gestion</p>
            <ul class="menu">
                <li><a href="#"><span>⇄</span><small>Transferts</small></a></li>
                <li><a href="#"><span>☷</span><small>Inventaire</small></a></li>
                <li><a href="#"><span>⇌</span><small>Entrées/Sorties</small></a></li>
                <li><a href="#"><span>🛒</span><small>Commandes en cours</small></a></li>
                <li><a href="#"><span>✕</span><small>Commandes annulées</small></a></li>
            </ul>
        </div>

        <div>
            <p class="section-title">Administration</p>
            <ul class="menu">
                <li><a href="#"><span>⊕</span><small>Ajouter un produit</small></a></li>
            </ul>
        </div>
    </aside>

    <main>
        @yield('content')
    </main>
</div>
</body>
</html>
