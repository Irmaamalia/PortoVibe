<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PortoVibe — Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Clash+Display:wght@400;500;600;700&family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --ink: #0D0D0F;
            --ink-soft: #1A1A1F;
            --ink-muted: #2A2A32;
            --surface: #141418;
            --surface-2: #1C1C23;
            --border: #2D2D38;
            --border-soft: #222229;
            --gold: #D4A853;
            --gold-light: #E8C17A;
            --gold-dim: #9B7A3A;
            --cream: #F5EDD6;
            --text-primary: #F0EBE0;
            --text-secondary: #9B9A9F;
            --text-muted: #5C5C66;
            --accent-green: #4ADE80;
            --accent-red: #F87171;
            --accent-blue: #60A5FA;
            --accent-amber: #FBBF24;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--ink);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        .font-display { font-family: 'Syne', sans-serif; }
        .font-heading { font-family: 'Clash Display', sans-serif; }

        /* SIDEBAR */
        #sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 50;
            transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
        }

        .sidebar-logo {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border-soft);
            display: flex; align-items: center; gap: 10px;
        }

        .logo-mark {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--gold), var(--gold-dim));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 16px;
            color: var(--ink);
            letter-spacing: -1px;
            flex-shrink: 0;
        }

        .logo-text {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 18px;
            color: var(--text-primary);
            letter-spacing: -0.5px;
        }

        .logo-text span { color: var(--gold); }

        .sidebar-section {
            padding: 16px 12px 8px;
        }

        .sidebar-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 0 8px;
            margin-bottom: 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.18s ease;
            color: var(--text-secondary);
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            position: relative;
        }

        .nav-item:hover {
            background: var(--ink-muted);
            color: var(--text-primary);
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(212,168,83,0.15), rgba(212,168,83,0.05));
            color: var(--gold-light);
            border: 1px solid rgba(212,168,83,0.2);
        }

        .nav-item.active .nav-icon { color: var(--gold); }

        .nav-icon {
            width: 32px; height: 32px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 7px;
            background: var(--ink-muted);
            font-size: 13px;
            flex-shrink: 0;
        }

        .nav-item.active .nav-icon { background: rgba(212,168,83,0.2); }

        .nav-badge {
            margin-left: auto;
            background: var(--gold);
            color: var(--ink);
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
        }

        .nav-badge.red {
            background: var(--accent-red);
            color: white;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 16px 12px;
            border-top: 1px solid var(--border-soft);
        }

        .admin-card {
            display: flex; align-items: center; gap: 10px;
            padding: 10px;
            background: var(--ink-muted);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .admin-card:hover { background: var(--surface-2); }

        .admin-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), var(--gold-dim));
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700;
            color: var(--ink);
            font-family: 'Syne', sans-serif;
        }

        /* MAIN CONTENT */
        #main {
            margin-left: 260px;
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            height: 60px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 28px;
            gap: 16px;
            position: sticky;
            top: 0; z-index: 40;
        }

        .topbar-title {
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--text-primary);
            flex: 1;
        }

        .topbar-search {
            display: flex; align-items: center; gap: 8px;
            background: var(--ink-muted);
            border: 1px solid var(--border-soft);
            border-radius: 8px;
            padding: 7px 14px;
            width: 220px;
        }

        .topbar-search input {
            background: none;
            border: none;
            outline: none;
            color: var(--text-primary);
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            width: 100%;
        }

        .topbar-search input::placeholder { color: var(--text-muted); }

        .topbar-btn {
            width: 36px; height: 36px;
            border-radius: 8px;
            background: var(--ink-muted);
            border: 1px solid var(--border-soft);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all 0.15s;
            color: var(--text-secondary);
            font-size: 14px;
            position: relative;
        }

        .topbar-btn:hover { background: var(--surface-2); color: var(--text-primary); }

        .notif-dot {
            width: 8px; height: 8px;
            background: var(--gold);
            border-radius: 50%;
            position: absolute;
            top: 6px; right: 6px;
            border: 2px solid var(--surface);
        }

        /* PAGE CONTENT */
        .page-content {
            padding: 28px;
            flex: 1;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.5px;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        /* STAT CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px;
            position: relative;
            overflow: hidden;
            transition: border-color 0.2s;
        }

        .stat-card:hover { border-color: var(--gold-dim); }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--gold), transparent);
            opacity: 0;
            transition: opacity 0.2s;
        }

        .stat-card:hover::before { opacity: 1; }

        .stat-icon {
            width: 38px; height: 38px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
            margin-bottom: 14px;
        }

        .stat-value {
            font-family: 'Syne', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -1px;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .stat-change {
            font-size: 11px;
            font-weight: 600;
            margin-top: 8px;
            display: flex; align-items: center; gap: 4px;
        }

        .stat-change.up { color: var(--accent-green); }
        .stat-change.down { color: var(--accent-red); }

        /* TABLES */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-soft);
            display: flex; align-items: center; justify-content: space-between;
        }

        .card-title {
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .card-subtitle {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 1px;
        }

        table { width: 100%; border-collapse: collapse; }

        thead tr {
            border-bottom: 1px solid var(--border-soft);
        }

        th {
            text-align: left;
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            padding: 11px 20px;
        }

        td {
            padding: 13px 20px;
            font-size: 13px;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border-soft);
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,0.015); }

        .badge {
            display: inline-flex; align-items: center;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .badge-green { background: rgba(74,222,128,0.12); color: var(--accent-green); border: 1px solid rgba(74,222,128,0.2); }
        .badge-red { background: rgba(248,113,113,0.12); color: var(--accent-red); border: 1px solid rgba(248,113,113,0.2); }
        .badge-amber { background: rgba(251,191,36,0.12); color: var(--accent-amber); border: 1px solid rgba(251,191,36,0.2); }
        .badge-blue { background: rgba(96,165,250,0.12); color: var(--accent-blue); border: 1px solid rgba(96,165,250,0.2); }
        .badge-gold { background: rgba(212,168,83,0.12); color: var(--gold-light); border: 1px solid rgba(212,168,83,0.2); }
        .badge-gray { background: rgba(255,255,255,0.06); color: var(--text-muted); border: 1px solid var(--border-soft); }

        /* BUTTONS */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: all 0.15s;
            border: none;
            text-decoration: none;
        }

        .btn-gold {
            background: linear-gradient(135deg, var(--gold), var(--gold-dim));
            color: var(--ink);
        }
        .btn-gold:hover { filter: brightness(1.1); transform: translateY(-1px); }

        .btn-outline {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border);
        }
        .btn-outline:hover { border-color: var(--gold-dim); color: var(--gold-light); }

        .btn-ghost {
            background: var(--ink-muted);
            color: var(--text-secondary);
        }
        .btn-ghost:hover { color: var(--text-primary); }

        .btn-danger {
            background: rgba(248,113,113,0.12);
            color: var(--accent-red);
            border: 1px solid rgba(248,113,113,0.2);
        }
        .btn-danger:hover { background: rgba(248,113,113,0.2); }

        .btn-success {
            background: rgba(74,222,128,0.12);
            color: var(--accent-green);
            border: 1px solid rgba(74,222,128,0.2);
        }
        .btn-success:hover { background: rgba(74,222,128,0.2); }

        .btn-sm { padding: 5px 11px; font-size: 11.5px; border-radius: 6px; gap: 5px; }

        /* AVATAR */
        .user-avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px;
            font-weight: 700;
            font-family: 'Syne', sans-serif;
            flex-shrink: 0;
        }

        /* CHART PLACEHOLDER */
        .chart-area {
            height: 160px;
            display: flex;
            align-items: flex-end;
            gap: 6px;
            padding: 16px 20px;
        }

        .chart-bar {
            flex: 1;
            border-radius: 4px 4px 0 0;
            background: rgba(212,168,83,0.15);
            border: 1px solid rgba(212,168,83,0.2);
            border-bottom: none;
            transition: all 0.2s;
            position: relative;
            cursor: pointer;
        }

        .chart-bar:hover { background: rgba(212,168,83,0.3); }
        .chart-bar.active { background: rgba(212,168,83,0.5); border-color: var(--gold-dim); }

        .chart-tooltip {
            position: absolute;
            top: -32px;
            left: 50%; transform: translateX(-50%);
            background: var(--gold);
            color: var(--ink);
            font-size: 10px;
            font-weight: 700;
            padding: 3px 7px;
            border-radius: 4px;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.15s;
        }

        .chart-bar:hover .chart-tooltip { opacity: 1; }

        /* GRID LAYOUTS */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
        .grid-1-2 { display: grid; grid-template-columns: 1fr 2fr; gap: 16px; }
        .grid-2-1 { display: grid; grid-template-columns: 2fr 1fr; gap: 16px; }

        /* ACTIONS BAR */
        .actions-bar {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 16px;
        }

        /* THUMBNAIL */
        .template-thumb {
            width: 48px; height: 36px;
            border-radius: 6px;
            border: 1px solid var(--border);
            overflow: hidden;
            flex-shrink: 0;
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: var(--ink); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

        /* SECTION TABS */
        .tabs {
            display: flex;
            border-bottom: 1px solid var(--border);
            padding: 0 20px;
            gap: 4px;
        }

        .tab {
            padding: 12px 16px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
            cursor: pointer;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
            transition: all 0.15s;
            white-space: nowrap;
        }

        .tab:hover { color: var(--text-secondary); }
        .tab.active { color: var(--gold-light); border-bottom-color: var(--gold); }

        /* PULSE */
        .pulse {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--accent-green);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); box-shadow: 0 0 0 0 rgba(74,222,128,0.4); }
            50% { opacity: 0.8; transform: scale(1.1); box-shadow: 0 0 0 6px rgba(74,222,128,0); }
        }


        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* MOBILE TOGGLE */
        .sidebar-toggle {
            display: none;
            width: 36px; height: 36px;
            align-items: center; justify-content: center;
            background: var(--ink-muted);
            border: 1px solid var(--border-soft);
            border-radius: 8px;
            cursor: pointer;
            color: var(--text-secondary);
        }

        /* MINI SPARKLINE */
        .sparkline {
            display: flex; align-items: flex-end; gap: 2px;
            height: 28px; margin-top: 8px;
        }

        .spark-bar {
            width: 4px;
            border-radius: 2px;
            background: rgba(212,168,83,0.3);
            transition: all 0.15s;
        }

        .spark-bar.highlight { background: var(--gold); }

        /* USER INFO */
        td .user-info { display: flex; align-items: center; gap: 10px; }
        td .user-name { color: var(--text-primary); font-weight: 500; font-size: 13px; }
        td .user-email { color: var(--text-muted); font-size: 11.5px; }

        /* EMPTY STATE */
        .empty-state {
            text-align: center; padding: 40px;
            color: var(--text-muted);
        }
        .empty-state i { font-size: 32px; margin-bottom: 12px; color: var(--border); }

        /* MODAL OVERLAY */
        .modal-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(4px);
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.open { display: flex; animation: fadeIn 0.15s ease; }

        .modal {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            width: 460px;
            max-width: 95vw;
            overflow: hidden;
        }

        .modal-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex; align-items: center; justify-content: space-between;
        }

        .modal-title {
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
        }

        .modal-body { padding: 22px; }

        .form-group { margin-bottom: 16px; }

        .form-label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 7px;
        }

        .form-input {
            width: 100%;
            background: var(--ink-muted);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 9px 13px;
            color: var(--text-primary);
            font-size: 13.5px;
            font-family: 'DM Sans', sans-serif;
            outline: none;
            transition: border-color 0.15s;
        }

        .form-input:focus { border-color: var(--gold-dim); }

        .form-select {
            width: 100%;
            background: var(--ink-muted);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 9px 13px;
            color: var(--text-primary);
            font-size: 13.5px;
            font-family: 'DM Sans', sans-serif;
            outline: none;
            cursor: pointer;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--border-soft);
            display: flex; justify-content: flex-end; gap: 8px;
        }

        /* PROGRESS */
        .progress-bar {
            height: 4px;
            background: var(--ink-muted);
            border-radius: 2px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 2px;
            background: linear-gradient(90deg, var(--gold), var(--gold-light));
        }

        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .grid-2, .grid-2-1, .grid-1-2, .grid-3 { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            #main { margin-left: 0; }
            .sidebar-toggle { display: flex; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .page-content { padding: 16px; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside id="sidebar">
    <div class="sidebar-logo" style="justify-content:space-between;">

    <div style="display:flex;align-items:center;gap:12px;">
        <div class="logo-mark">PV</div>

        <div>
            <div class="logo-text">Porto<span>Vibe</span></div>
            <div style="font-size:10px;color:var(--text-muted);">
                Admin Panel
            </div>
        </div>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"
            style="
                background:none;
                border:none;
                color:var(--gold);
                cursor:pointer;
                font-size:18px;
            ">
            <i class="fa-solid fa-right-from-bracket"></i>
        </button>
    </form>

</div>
    <div class="sidebar-section">
        <div class="sidebar-label">Utama</div>
        <a class="nav-item active" href="{{ route('admin.index') }}">
            <div class="nav-icon"><i class="fa-solid fa-chart-pie"></i></div>
            <span>Dashboard</span>
        </a>
        <a class="nav-item" href="{{ route('subscription-plan.index') }}" >
            <div class="nav-icon" ><i class="fa-solid fa-file-chart-column"></i></div>
            <span>Paket Premium</span>
        </a>
    </div>

    <div class="sidebar-section">
        <div class="sidebar-label">Manajemen</div>
        <a class="nav-item" href="{{ route('kelolauser.index') }}">
            <div class="nav-icon"><i class="fa-solid fa-users"></i></div>
            <span>Kelola User</span>
            <span class="nav-badge">128</span>
        </a>
        <a class="nav-item" href="{{ route('VerifikasiEditor.index') }}">
            <div class="nav-icon"><i class="fa-solid fa-user-check"></i></div>
            <span>Verifikasi Editor</span>
            <span class="nav-badge red">7</span>
        </a>
    </div>

    <div class="sidebar-section">
        <div class="sidebar-label">Template</div>
        <a class="nav-item"  href="{{ route('KelolaTemplate.index') }}">
            <div class="nav-icon"><i class="fa-solid fa-layer-group"></i></div>
            <span>Kategori Template</span>
        </a>
        
       
    </div>

    <div class="sidebar-footer">
    <a href="{{ route('profile.edit') }}" style="text-decoration:none;display:flex;align-items:center;gap:10px;">

    <div class="admin-card">

        <div class="admin-avatar">
            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
        </div>

        <div style="flex:1;min-width:0;">
            <div style="font-size:12.5px;font-weight:600;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                {{ Auth::user()->name }}
            </div>

            <div style="font-size:11px;color:var(--text-muted);">
                {{ Auth::user()->email }}
            </div>
        </div>

        <div style="color:var(--text-muted);font-size:13px;">
            <i class="fa-solid fa-ellipsis-vertical"></i>
        </div>

    </div>

</a>
</div>
</aside>
<main id="main">
    <header class="topbar">
        <div class="sidebar-toggle"><i class="fa-solid fa-bars"></i></div>
        <div class="topbar-title" id="topbar-title">Dashboard</div>
        <div class="topbar-search">
            <i class="fa-solid fa-magnifying-glass" style="color:var(--text-muted);font-size:12px;"></i>
            <input type="text" placeholder="Cari...">
        </div>
        <div class="topbar-btn">
            <i class="fa-solid fa-bell"></i>
            <div class="notif-dot"></div>
        </div>
        <div class="topbar-btn">
            <i class="fa-solid fa-gear"></i>
        </div>
        <div class="admin-avatar" style="width:32px;height:32px;font-size:11px;cursor:pointer;">SA</div>
    </header>

    <div class="page-content">
       
   
    <div class="max-w-4xl mx-auto">
         @if ($errors->any())
    <div class="mb-5 rounded-xl bg-red-500/10 border border-red-500/20 p-4">
        <ul class="text-red-300 text-sm space-y-1">
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
        <!-- HEADER -->
        <div class="mb-8">
            <h1 class="font-syne text-3xl font-bold text-white">
                Tambah User
            </h1>

            <p class="text-slate-400 mt-2 text-sm">
                Tambahkan akun user baru ke sistem PortoVibe
            </p>
        </div>

        <!-- CARD -->
        <div class="bg-[#12122a] border border-indigo-500/10 rounded-3xl overflow-hidden shadow-2xl">

            <!-- CARD HEADER -->
            <div class="px-8 py-6 border-b border-indigo-500/10 flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-indigo-500/10 flex items-center justify-center">
                    <i class="fas fa-user-plus text-indigo-400 text-xl"></i>
                </div>

                <div>
                    <h2 class="text-white font-semibold text-lg">
                        Form Tambah User
                    </h2>

                    <p class="text-slate-500 text-sm">
                        Isi data user dengan lengkap
                    </p>
                </div>

            </div>

            <!-- FORM -->
            <form action="{{ route('kelolauser.store') }}" method="POST">

                @csrf

                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- NAMA -->
                    <div class="md:col-span-2">
                        <label class="block text-sm text-slate-300 mb-2">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Masukkan nama lengkap"
                               class="w-full bg-[#0d0d21] border border-indigo-500/20 rounded-2xl px-5 py-4 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition">

                        @error('name')
                            <p class="text-rose-400 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="contoh@email.com"
                               class="w-full bg-[#0d0d21] border border-indigo-500/20 rounded-2xl px-5 py-4 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition">

                        @error('email')
                            <p class="text-rose-400 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- ROLE -->
                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Role User
                        </label>

                        <select
                            name="role_id"
                            class="w-full bg-[#0d0d21] border border-indigo-500/20 rounded-2xl px-5 py-4 text-white">

                            <option value="">-- Pilih Role --</option>

                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('role_id')
                        <p class="text-rose-400 text-sm mt-2">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Password
                        </label>

                        <input type="password"
                               name="password"
                               placeholder="Masukkan password"
                               class="w-full bg-[#0d0d21] border border-indigo-500/20 rounded-2xl px-5 py-4 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition">

                        @error('password')
                            <p class="text-rose-400 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                   
                

                </div>

                <!-- FOOTER -->
                <div class="px-8 py-6 border-t border-indigo-500/10 flex items-center justify-end gap-4">

                    <a href="{{ route('kelolauser.index') }}"
                       class="px-6 py-3 rounded-2xl bg-slate-700/40 hover:bg-slate-700/60 transition text-slate-300 text-sm font-medium">
                        Kembali
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-2xl bg-gradient-to-r from-indigo-600 to-violet-500 hover:opacity-90 transition text-white text-sm font-semibold shadow-lg shadow-indigo-500/20">

                        <i class="fas fa-save mr-2"></i>
                        Simpan User

                    </button>

                </div>

            </form>

        </div>

    </div>
    @if(session('success'))
    <div class="mb-5 rounded-xl bg-green-500/10 border border-green-500/20 p-4">
        <p class="text-green-300">
            {{ session('success') }}
        </p>
    </div>
    @endif
 </div>
</main>
</body>
</html>
