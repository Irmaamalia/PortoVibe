<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard Editor — PortoKit</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.5/cdn.min.js" defer></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg:        #0D0F14;
      --surface:   #13161E;
      --surface2:  #1A1E2A;
      --border:    #252A3A;
      --accent:    #7C6EF8;
      --accent2:   #56CFB2;
      --danger:    #F46060;
      --warn:      #F5A623;
      --text:      #E8EAF2;
      --muted:     #6B7280;
      --glass:     rgba(124,110,248,0.08);
    }
 
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
 
    html { scroll-behavior: smooth; }
 
    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      overflow-x: hidden;
    }
 
    /* ─── Sidebar ─────────────────────────────────────── */
    .sidebar {
      width: 260px;
      min-height: 100vh;
      background: var(--surface);
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      position: fixed;
      left: 0; top: 0; bottom: 0;
      z-index: 40;
      transition: transform .3s ease;
    }
 
    .sidebar-logo {
      padding: 28px 24px 20px;
      border-bottom: 1px solid var(--border);
    }
 
    .logo-mark {
      display: flex; align-items: center; gap: 10px;
    }
 
    .logo-icon {
      width: 36px; height: 36px;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-family: 'Syne', sans-serif;
      font-weight: 800; font-size: 15px;
      color: white;
      letter-spacing: -1px;
    }
 
    .logo-name {
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 18px;
      background: linear-gradient(90deg, var(--accent), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
 
    .logo-badge {
      font-size: 10px;
      color: var(--muted);
      font-weight: 300;
      margin-top: 2px;
      letter-spacing: .5px;
    }
 
    .sidebar-nav {
      flex: 1;
      padding: 16px 12px;
      overflow-y: auto;
    }
 
    .nav-label {
      font-size: 10px;
      font-weight: 600;
      letter-spacing: 1.4px;
      color: var(--muted);
      text-transform: uppercase;
      padding: 8px 12px 6px;
      margin-top: 8px;
    }
 
    .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 14px;
      border-radius: 10px;
      cursor: pointer;
      color: var(--muted);
      font-size: 14px;
      font-weight: 400;
      transition: all .18s;
      text-decoration: none;
      position: relative;
    }
 
    .nav-item:hover {
      background: var(--surface2);
      color: var(--text);
    }
 
    .nav-item.active {
      background: var(--glass);
      color: var(--accent);
      font-weight: 500;
    }
 
    .nav-item.active::before {
      content: '';
      position: absolute;
      left: 0; top: 20%; bottom: 20%;
      width: 3px;
      background: var(--accent);
      border-radius: 0 4px 4px 0;
    }
 
    .nav-icon {
      width: 18px; height: 18px;
      opacity: .7;
      flex-shrink: 0;
    }
 
    .nav-item.active .nav-icon { opacity: 1; }
 
    .nav-badge {
      margin-left: auto;
      background: var(--accent);
      color: white;
      font-size: 10px;
      font-weight: 600;
      padding: 2px 7px;
      border-radius: 99px;
    }
 
    .sidebar-footer {
      padding: 16px;
      border-top: 1px solid var(--border);
    }
 
    .user-card {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 12px;
      border-radius: 10px;
      background: var(--surface2);
      cursor: pointer;
    }
 
    .user-avatar {
      width: 34px; height: 34px;
      border-radius: 9px;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      display: flex; align-items: center; justify-content: center;
      font-family: 'Syne', sans-serif;
      font-weight: 700; font-size: 13px;
      color: white; flex-shrink: 0;
    }
 
    .user-info .user-name {
      font-size: 13px; font-weight: 500;
      color: var(--text);
    }
 
    .user-info .user-role {
      font-size: 11px; color: var(--muted);
    }
 
    /* ─── Main Content ────────────────────────────────── */
    .main {
      margin-left: 260px;
      flex: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
 
    /* ─── Topbar ──────────────────────────────────────── */
    .topbar {
      position: sticky; top: 0; z-index: 30;
      background: rgba(13,15,20,.85);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--border);
      padding: 0 32px;
      height: 64px;
      display: flex; align-items: center; justify-content: space-between;
      gap: 16px;
    }
 
    .topbar-title {
      font-family: 'Syne', sans-serif;
      font-size: 20px;
      font-weight: 700;
    }
 
    .topbar-actions {
      display: flex; align-items: center; gap: 12px;
    }
 
    .btn {
      display: inline-flex; align-items: center; gap: 7px;
      padding: 9px 18px;
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      border: none;
      transition: all .2s;
    }
 
    .btn-primary {
      background: linear-gradient(135deg, var(--accent), #9B6EF8);
      color: white;
      box-shadow: 0 4px 14px rgba(124,110,248,.35);
    }
 
    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(124,110,248,.45);
    }
 
    .btn-ghost {
      background: var(--surface2);
      color: var(--muted);
      border: 1px solid var(--border);
    }
 
    .btn-ghost:hover {
      color: var(--text);
      border-color: var(--accent);
    }
 
    .btn-sm {
      padding: 6px 12px;
      font-size: 12px;
      border-radius: 8px;
    }
 
    .notif-btn {
      width: 38px; height: 38px;
      border-radius: 10px;
      background: var(--surface2);
      border: 1px solid var(--border);
      display: flex; align-items: center; justify-content: center;
      cursor: pointer;
      position: relative;
      transition: border-color .2s;
    }
 
    .notif-btn:hover { border-color: var(--accent); }
 
    .notif-dot {
      width: 8px; height: 8px;
      background: var(--danger);
      border-radius: 50%;
      position: absolute;
      top: 7px; right: 7px;
      border: 1.5px solid var(--bg);
    }
 
    /* ─── Page Content ────────────────────────────────── */
    .page {
      padding: 32px;
      flex: 1;
    }
 
    /* ─── Stats Row ───────────────────────────────────── */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-bottom: 28px;
    }
 
    .stat-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 20px 22px;
      position: relative;
      overflow: hidden;
      transition: border-color .2s, transform .2s;
    }
 
    .stat-card:hover {
      border-color: var(--accent);
      transform: translateY(-2px);
    }
 
    .stat-card::after {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 2px;
    }
 
    .stat-card.purple::after { background: linear-gradient(90deg, var(--accent), #9B6EF8); }
    .stat-card.teal::after   { background: linear-gradient(90deg, var(--accent2), #38BDF8); }
    .stat-card.orange::after { background: linear-gradient(90deg, var(--warn), #F97316); }
    .stat-card.red::after    { background: linear-gradient(90deg, var(--danger), #FB7185); }
 
    .stat-label {
      font-size: 12px;
      color: var(--muted);
      font-weight: 500;
      letter-spacing: .3px;
    }
 
    .stat-val {
      font-family: 'Syne', sans-serif;
      font-size: 32px;
      font-weight: 800;
      margin: 8px 0 4px;
      line-height: 1;
    }
 
    .stat-card.purple .stat-val { color: var(--accent); }
    .stat-card.teal   .stat-val { color: var(--accent2); }
    .stat-card.orange .stat-val { color: var(--warn); }
    .stat-card.red    .stat-val { color: var(--danger); }
 
    .stat-sub {
      font-size: 12px;
      color: var(--muted);
    }
 
    .stat-icon {
      position: absolute;
      right: 18px; top: 18px;
      width: 36px; height: 36px;
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 18px;
    }
 
    .stat-card.purple .stat-icon { background: rgba(124,110,248,.12); }
    .stat-card.teal   .stat-icon { background: rgba(86,207,178,.12); }
    .stat-card.orange .stat-icon { background: rgba(245,166,35,.12); }
    .stat-card.red    .stat-icon { background: rgba(244,96,96,.12); }
 
    /* ─── Two-col Layout ──────────────────────────────── */
    .two-col {
      display: grid;
      grid-template-columns: 1fr 340px;
      gap: 20px;
      margin-bottom: 28px;
    }
 
    /* ─── Section card ────────────────────────────────── */
    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
    }
 
    .card-header {
      padding: 18px 22px 14px;
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between;
    }
 
    .card-title {
      font-family: 'Syne', sans-serif;
      font-size: 15px;
      font-weight: 700;
    }
 
    .card-body { padding: 20px 22px; }
 
    /* ─── Template Table ──────────────────────────────── */
    .table-wrap { overflow-x: auto; }
 
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13.5px;
    }
 
    thead th {
      text-align: left;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--muted);
      padding: 10px 14px;
      border-bottom: 1px solid var(--border);
    }
 
    tbody tr {
      border-bottom: 1px solid rgba(37,42,58,.7);
      transition: background .15s;
    }
 
    tbody tr:hover { background: var(--surface2); }
    tbody tr:last-child { border-bottom: none; }
 
    tbody td {
      padding: 13px 14px;
      vertical-align: middle;
    }
 
    .tmpl-thumb {
      width: 50px; height: 34px;
      border-radius: 6px;
      object-fit: cover;
      background: var(--surface2);
      border: 1px solid var(--border);
      display: flex; align-items: center; justify-content: center;
      font-size: 9px; color: var(--muted);
    }
 
    .tmpl-name {
      font-weight: 500;
      color: var(--text);
    }
 
    .tmpl-cat {
      font-size: 11px;
      color: var(--muted);
    }
 
    /* Status badges */
    .badge {
      display: inline-flex; align-items: center; gap: 5px;
      padding: 4px 10px;
      border-radius: 99px;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: .2px;
    }
 
    .badge-pending  { background: rgba(245,166,35,.12); color: var(--warn); }
    .badge-approved { background: rgba(86,207,178,.12); color: var(--accent2); }
    .badge-rejected { background: rgba(244,96,96,.12);  color: var(--danger); }
 
    .badge-dot {
      width: 6px; height: 6px;
      border-radius: 50%;
      background: currentColor;
    }
 
    /* Tier badge */
    .tier-badge {
      display: inline-flex; align-items: center; gap: 4px;
      padding: 3px 9px;
      border-radius: 99px;
      font-size: 11px;
      font-weight: 600;
    }
 
    .tier-free    { background: rgba(107,114,128,.15); color: var(--muted); }
    .tier-premium { background: rgba(245,166,35,.12);  color: var(--warn); }
 
    /* Usage bar */
    .usage-bar {
      background: var(--border);
      border-radius: 99px;
      height: 6px;
      overflow: hidden;
      width: 80px;
    }
 
    .usage-fill {
      height: 100%;
      border-radius: 99px;
      background: linear-gradient(90deg, var(--accent), var(--accent2));
    }
 
    .usage-num {
      font-size: 12px;
      font-weight: 500;
      color: var(--text);
      margin-top: 3px;
    }
 
    /* Row actions */
    .row-actions {
      display: flex; gap: 6px;
    }
 
    .act-btn {
      width: 30px; height: 30px;
      border-radius: 8px;
      background: var(--surface2);
      border: 1px solid var(--border);
      display: flex; align-items: center; justify-content: center;
      cursor: pointer;
      transition: all .15s;
      font-size: 14px;
    }
 
    .act-btn:hover { border-color: var(--accent); color: var(--accent); }
    .act-btn.del:hover { border-color: var(--danger); color: var(--danger); }
 
    /* ─── Status Breakdown ───────────────────────────── */
    .status-item {
      display: flex; align-items: center; justify-content: space-between;
      padding: 12px 0;
      border-bottom: 1px solid var(--border);
    }
 
    .status-item:last-child { border-bottom: none; }
 
    .status-label {
      display: flex; align-items: center; gap: 9px;
      font-size: 13.5px;
    }
 
    .status-dot {
      width: 10px; height: 10px;
      border-radius: 3px;
    }
 
    .status-count {
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 18px;
    }
 
    
 
    
    @keyframes slideUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
 
    .modal-header {
      padding: 22px 24px 16px;
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between;
    }
 
    .modal-title {
      font-family: 'Syne', sans-serif;
      font-size: 17px;
      font-weight: 700;
    }
 
    .modal-close {
      width: 32px; height: 32px;
      border-radius: 8px;
      background: var(--surface2);
      border: 1px solid var(--border);
      cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      font-size: 16px; color: var(--muted);
      transition: all .15s;
    }
 
    .modal-close:hover { color: var(--danger); border-color: var(--danger); }
 
    .modal-body { padding: 22px 24px; }
    .modal-footer {
      padding: 16px 24px;
      border-top: 1px solid var(--border);
      display: flex; justify-content: flex-end; gap: 10px;
    }
 
    /* Form */
    .form-group { margin-bottom: 18px; }
 
    .form-label {
      font-size: 12px;
      font-weight: 600;
      color: var(--muted);
      letter-spacing: .4px;
      text-transform: uppercase;
      margin-bottom: 7px;
      display: block;
    }
 
    .form-input {
      width: 100%;
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 10px 14px;
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      outline: none;
      transition: border-color .2s;
    }
 
    .form-input:focus { border-color: var(--accent); }
    .form-input::placeholder { color: var(--muted); }
 
    select.form-input option { background: var(--surface2); }
 
    .upload-zone {
      border: 2px dashed var(--border);
      border-radius: 12px;
      padding: 24px;
      text-align: center;
      cursor: pointer;
      transition: all .2s;
    }
 
    .upload-zone:hover {
      border-color: var(--accent);
      background: var(--glass);
    }
 
    .upload-icon { font-size: 28px; margin-bottom: 8px; }
 
    .upload-text {
      font-size: 13px;
      color: var(--muted);
    }
 
    .upload-text span {
      color: var(--accent);
      font-weight: 500;
    }
 
    .two-upload {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
 
    /* ─── Filter bar ──────────────────────────────────── */
    .filter-bar {
      display: flex; align-items: center; gap: 10px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }
 
    .filter-btn {
      padding: 7px 16px;
      border-radius: 99px;
      font-size: 12px;
      font-weight: 500;
      cursor: pointer;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--muted);
      transition: all .15s;
    }
 
    .filter-btn:hover, .filter-btn.active {
      background: var(--glass);
      border-color: var(--accent);
      color: var(--accent);
    }
 
    .search-input-wrap {
      display: flex; align-items: center;
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 8px 12px;
      gap: 8px;
      transition: border-color .2s;
      margin-left: auto;
    }
 
    .search-input-wrap:focus-within { border-color: var(--accent); }
 
    .search-input-wrap input {
      background: none;
      border: none;
      outline: none;
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      width: 180px;
    }
 
    .search-input-wrap input::placeholder { color: var(--muted); }
 
    /* ─── Toast ───────────────────────────────────────── */
    .toast-wrap {
      position: fixed;
      bottom: 28px; right: 28px;
      z-index: 200;
      display: flex; flex-direction: column; gap: 10px;
    }
 
    .toast {
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 12px 18px;
      display: flex; align-items: center; gap: 12px;
      font-size: 13px;
      box-shadow: 0 8px 24px rgba(0,0,0,.35);
      animation: toastIn .25s ease;
    }
 
    @keyframes toastIn {
      from { opacity: 0; transform: translateX(20px); }
      to   { opacity: 1; transform: translateX(0); }
    }
 
    .toast-icon { font-size: 18px; }
 
    /* ─── Scrollbar ───────────────────────────────────── */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 99px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--muted); }
 
    /* ─── Empty state ─────────────────────────────────── */
    .empty-state {
      padding: 48px 0;
      text-align: center;
      color: var(--muted);
    }
 
    .empty-state .empty-icon { font-size: 36px; margin-bottom: 12px; }
    .empty-state p { font-size: 14px; }
 
    /* ─── Responsive ──────────────────────────────────── */
    @media (max-width: 1200px) {
      .stats-grid { grid-template-columns: repeat(2,1fr); }
      .two-col { grid-template-columns: 1fr; }
    }
 
    @media (max-width: 768px) {
      .sidebar { transform: translateX(-100%); }
      .sidebar.open { transform: translateX(0); }
      .main { margin-left: 0; }
      .stats-grid { grid-template-columns: 1fr 1fr; }
      .page { padding: 16px; }
      .topbar { padding: 0 16px; }
    }
 
    /* ─── Glow accents ────────────────────────────────── */
    .glow-purple {
      position: fixed;
      top: -200px; left: -100px;
      width: 500px; height: 500px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(124,110,248,.07) 0%, transparent 70%);
      pointer-events: none;
    }
 
    .glow-teal {
      position: fixed;
      bottom: -150px; right: -100px;
      width: 400px; height: 400px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(86,207,178,.05) 0%, transparent 70%);
      pointer-events: none;
    }
 
    /* ─── Tooltip ─────────────────────────────────────── */
    [data-tip] { position: relative; }
    [data-tip]:hover::after {
      content: attr(data-tip);
      position: absolute;
      bottom: calc(100% + 6px);
      left: 50%;
      transform: translateX(-50%);
      background: var(--surface2);
      border: 1px solid var(--border);
      color: var(--text);
      font-size: 11px;
      white-space: nowrap;
      padding: 4px 9px;
      border-radius: 6px;
      z-index: 99;
    }
  </style>
</head>
<body x-data="dashboardApp()" x-init="init()">
 
  <!-- Background glows -->
  <div class="glow-purple"></div>
  <div class="glow-teal"></div>
 
  <!-- ───── SIDEBAR ───── -->
  <aside class="sidebar" :class="{'open': sidebarOpen}">
    <div class="sidebar-logo">
      <div class="logo-mark">
        <div class="logo-icon">PK</div>
        <div>
          <div class="logo-name">PortoVibet</div>
          <div class="logo-badge">Portfolio Platform</div>
        </div>
      </div>
    </div>
 
    <nav class="sidebar-nav">
      <div class="nav-label">Main</div>
      <a class="nav-item active" :class="{active: page==='templates'}" @click="page='templates'" href="{{ route('editor.index') }}">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5z"/><path d="M4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6z"/><path d="M16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
        Template Saya
        <span class="nav-badge" x-text="templates.length"></span>
      </a>
  
      <div class="nav-label">Akun</div>
 
      <a class="nav-item" href="#">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Profil
      </a>
 
    <div class="sidebar-footer">

    <a href="{{ route('profile.edit') }}"
       class="user-card"
       style="text-decoration:none;color:inherit;display:flex;align-items:center;">

        <div class="user-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <div class="user-info">
            <div class="user-name">
                {{ auth()->user()->name }}
            </div>

            <div class="user-role">
                ✦ {{ auth()->user()->role->name }}
            </div>
        </div>

        <!-- Icon Edit -->
        <svg xmlns="http://www.w3.org/2000/svg"
             style="margin-left:auto;width:18px;height:18px;color:var(--muted)"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor"
             stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M16.5 3.5a2.121 2.121 0 113 3L12 14l-4 1 1-4 7.5-7.5z"/>
        </svg>

    </a>

</div>
  </aside>
 
 <main class="main">

    <!-- TOPBAR -->
    <header class="topbar">
        <div>
            <div class="topbar-title">Edit Template</div>
            <div style="font-size:12px;color:var(--muted)">
                Perbarui informasi template Anda
            </div>
        </div>
    </header>

    <div class="page">

        <div class="card">

            <div class="card-header">
                <div class="card-title">
                    ✏️ Edit Template
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('editor.update', $template->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <!-- Nama Template -->
                    <div class="form-group">
                        <label class="form-label">
                            Nama Template *
                        </label>

                        <input type="text"
                               name="title"
                               class="form-input"
                               value="{{ old('title', $template->title) }}"
                               required>
                    </div>

                    <!-- Kategori -->
                    <div class="form-group">
                        <label class="form-label">
                            Kategori *
                        </label>

                        <select name="category_id"
                                class="form-input"
                                required>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $template->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label class="form-label">
                            Deskripsi Singkat
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  class="form-input">{{ old('description', $template->description) }}</textarea>
                    </div>

                    <!-- Thumbnail Saat Ini -->
                    @if($template->thumbnail)
                    <div class="form-group">
                        <label class="form-label">
                            Thumbnail Saat Ini
                        </label>

                        <div>
                            <img src="{{ asset('storage/'.$template->thumbnail) }}"
                                 alt="{{ $template->title }}"
                                 style="max-width:250px;border-radius:10px;border:1px solid #ddd;">
                        </div>
                    </div>
                    @endif

                    <!-- Upload Thumbnail Baru -->
                    <div class="form-group">
                        <label class="form-label">
                            Ganti Thumbnail
                        </label>

                        <input type="file"
                               name="thumbnail"
                               class="form-input"
                               accept="image/*">

                        <small style="color:var(--muted)">
                            Kosongkan jika tidak ingin mengganti thumbnail.
                        </small>
                    </div>

                    <!-- Link Preview -->
                    <div class="form-group">
                        <label class="form-label">
                            Link Preview *
                        </label>

                        <input type="url"
                               name="demo_url"
                               class="form-input"
                               value="{{ old('demo_url', $template->demo_url) }}"
                               required>

                        <small style="color:var(--muted)">
                            Masukkan URL demo template yang dapat diakses publik.
                        </small>
                    </div>

                    <!-- File ZIP -->
                    <div class="form-group">
                        <label class="form-label">
                            Ganti File Template (ZIP)
                        </label>

                        <input type="file"
                               name="template_file"
                               class="form-input"
                               accept=".zip">

                        <small style="color:var(--muted)">
                            Kosongkan jika tidak ingin mengganti file ZIP.
                        </small>
                    </div>

                    <!-- Tipe Template -->
                    <div class="form-group">
                        <label class="form-label">
                            Tipe Template *
                        </label>

                        <select name="type"
                                class="form-input"
                                required>

                            <option value="free"
                                {{ old('type', $template->type) == 'free' ? 'selected' : '' }}>
                                Free
                            </option>

                            <option value="premium"
                                {{ old('type', $template->type) == 'premium' ? 'selected' : '' }}>
                                Premium
                            </option>

                        </select>
                    </div>

                    <!-- Tombol -->
                    <div style="display:flex;gap:10px;margin-top:20px">

                        <a href="{{ route('editor.index') }}"
                           class="btn btn-ghost">
                            Batal
                        </a>

                        <button type="submit"
                                class="btn btn-primary">
                            Update Template
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</main>
 
  <!-- ───── TOAST ───── -->
  <div class="toast-wrap">
    <template x-for="(t, i) in toasts" :key="t.id">
      <div class="toast">
        <span class="toast-icon" x-text="t.icon"></span>
        <div>
          <div style="font-weight:600;font-size:13px" x-text="t.title"></div>
          <div style="color:var(--muted);font-size:12px" x-text="t.msg"></div>
        </div>
      </div>
    </template>
  </div>
 
  
 
</body>
</html>