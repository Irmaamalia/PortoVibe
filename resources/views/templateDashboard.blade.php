<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PortoVibe — Dashboard</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.5/cdn.min.js" defer></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg: #09090f;
      --surface: #111118;
      --surface2: #18181f;
      --border: #252530;
      --accent: #c8ff00;
      --accent2: #7c3aed;
      --accent3: #f97316;
      --text: #f0f0f8;
      --muted: #6b6b80;
      --card-hover: #1e1e28;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
      overflow-x: hidden;
    }
    h1, h2, h3, h4, h5, h6, .font-display { font-family: 'Syne', sans-serif; }
 
    /* SCROLLBAR */
    ::-webkit-scrollbar { width: 4px; }
    ::-webkit-scrollbar-track { background: var(--bg); }
    ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }
 
    /* NOISE OVERLAY */
    body::before {
      content: '';
      position: fixed; inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
      pointer-events: none;
      z-index: 9999;
      opacity: .5;
    }
 
    /* SIDEBAR */
    .sidebar {
      position: fixed; left: 0; top: 0; bottom: 0;
      width: 240px;
      background: var(--surface);
      border-right: 1px solid var(--border);
      display: flex; flex-direction: column;
      z-index: 100;
      transition: transform .3s cubic-bezier(.4,0,.2,1);
    }
    .sidebar-logo {
      padding: 28px 24px 24px;
      border-bottom: 1px solid var(--border);
    }
    .logo-mark {
      display: inline-flex; align-items: center; gap: 10px;
    }
    .logo-icon {
      width: 32px; height: 32px;
      background: var(--accent);
      border-radius: 8px;
      display: grid; place-items: center;
    }
    .logo-icon svg { width: 18px; height: 18px; color: #000; }
    .logo-text { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.2rem; letter-spacing: -.02em; }
    .logo-text span { color: var(--accent); }
 
    .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
    .nav-section-label {
      font-size: .65rem; font-weight: 600; letter-spacing: .12em;
      text-transform: uppercase; color: var(--muted);
      padding: 8px 12px 6px;
    }
    .nav-item {
      display: flex; align-items: center; gap: 12px;
      padding: 10px 12px;
      border-radius: 10px;
      font-size: .875rem; font-weight: 500;
      color: var(--muted);
      cursor: pointer;
      transition: all .2s;
      margin-bottom: 2px;
      text-decoration: none;
      position: relative;
    }
    .nav-item:hover { background: var(--surface2); color: var(--text); }
    .nav-item.active {
      background: rgba(200,255,0,.1);
      color: var(--accent);
    }
    .nav-item.active svg { color: var(--accent); }
    .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }
    .nav-badge {
      margin-left: auto;
      background: var(--accent2);
      color: #fff;
      font-size: .65rem; font-weight: 700;
      padding: 2px 7px;
      border-radius: 20px;
    }
    .nav-badge.green { background: var(--accent); color: #000; }
 
    .sidebar-bottom {
      padding: 16px 12px;
      border-top: 1px solid var(--border);
    }
    .user-card {
      display: flex; align-items: center; gap: 12px;
      padding: 10px 12px;
      border-radius: 10px;
      cursor: pointer;
      transition: background .2s;
    }
    .user-card:hover { background: var(--surface2); }
    .avatar {
      width: 36px; height: 36px; border-radius: 50%;
      background: linear-gradient(135deg, var(--accent2), var(--accent3));
      display: grid; place-items: center;
      font-family: 'Syne', sans-serif; font-weight: 700; font-size: .85rem;
      flex-shrink: 0;
    }
    .user-info { flex: 1; min-width: 0; }
    .user-name { font-size: .85rem; font-weight: 600; line-height: 1.2; }
    .user-plan {
      font-size: .7rem; color: var(--accent);
      font-weight: 600;
    }
 
    /* MAIN */
    .main { margin-left: 240px; min-height: 100vh; }
 
    /* TOPBAR */
    .topbar {
      position: sticky; top: 0;
      background: rgba(9,9,15,.85);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--border);
      padding: 0 32px;
      height: 64px;
      display: flex; align-items: center; justify-content: space-between;
      z-index: 50;
    }
    .topbar-title { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.1rem; }
    .topbar-actions { display: flex; align-items: center; gap: 12px; }
 
    .btn {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 9px 18px;
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: .85rem;
      cursor: pointer; border: none; transition: all .2s;
      text-decoration: none;
    }
    .btn-accent {
      background: var(--accent); color: #000;
    }
    .btn-accent:hover { background: #d4ff33; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(200,255,0,.25); }
    .btn-ghost {
      background: transparent; color: var(--muted);
      border: 1px solid var(--border);
    }
    .btn-ghost:hover { background: var(--surface2); color: var(--text); }
    .btn-purple {
      background: var(--accent2); color: #fff;
    }
    .btn-purple:hover { background: #6d28d9; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(124,58,237,.3); }
    .btn svg { width: 16px; height: 16px; }
 
    /* PAGE CONTENT */
    .page-content { padding: 32px; max-width: 1200px; }
 
    /* HERO STATS */
    .hero-section {
      background: linear-gradient(135deg, var(--surface2) 0%, rgba(124,58,237,.12) 100%);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 32px;
      margin-bottom: 32px;
      position: relative;
      overflow: hidden;
    }
    .hero-section::before {
      content: '';
      position: absolute; right: -40px; top: -40px;
      width: 240px; height: 240px;
      background: radial-gradient(circle, rgba(200,255,0,.12) 0%, transparent 70%);
      pointer-events: none;
    }
    .hero-greeting { font-size: .85rem; color: var(--muted); margin-bottom: 6px; }
    .hero-title { font-family: 'Syne', sans-serif; font-size: 1.75rem; font-weight: 800; margin-bottom: 20px; }
    .hero-title span { color: var(--accent); }
 
    .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
    .stat-card {
      background: rgba(255,255,255,.04);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 16px 20px;
      transition: all .25s;
    }
    .stat-card:hover { border-color: rgba(200,255,0,.3); background: rgba(200,255,0,.04); }
    .stat-label { font-size: .72rem; color: var(--muted); font-weight: 500; text-transform: uppercase; letter-spacing: .08em; margin-bottom: 8px; }
    .stat-value { font-family: 'Syne', sans-serif; font-size: 1.75rem; font-weight: 800; line-height: 1; }
    .stat-sub { font-size: .72rem; color: var(--accent); margin-top: 4px; font-weight: 500; }
 
    /* SECTION HEADING */
    .section-heading {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 20px;
    }
    .section-title { font-family: 'Syne', sans-serif; font-size: 1.1rem; font-weight: 700; }
    .section-link {
      font-size: .8rem; color: var(--accent); font-weight: 600;
      cursor: pointer; text-decoration: none;
      transition: opacity .2s;
    }
    .section-link:hover { opacity: .7; }
 
    /* PORTFOLIO CARDS */
    .portfolio-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 36px; }
    .portfolio-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
      cursor: pointer;
      transition: all .3s cubic-bezier(.4,0,.2,1);
      position: relative;
    }
    .portfolio-card:hover {
      border-color: rgba(200,255,0,.4);
      transform: translateY(-4px);
      box-shadow: 0 20px 40px rgba(0,0,0,.4), 0 0 0 1px rgba(200,255,0,.15);
    }
    .card-preview {
      height: 160px;
      position: relative;
      overflow: hidden;
    }
    .card-preview-inner {
      width: 100%; height: 100%;
      display: flex; align-items: center; justify-content: center;
      font-size: 2rem;
      position: relative;
    }
    .preview-1 { background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460); }
    .preview-2 { background: linear-gradient(135deg, #0d1117, #1c1c1c, #2d2d2d); }
    .preview-3 { background: linear-gradient(135deg, #1a0533, #2d1b69, #11998e); }
    .preview-new {
      background: var(--surface2);
      border: 2px dashed var(--border);
      flex-direction: column; gap: 8px;
      color: var(--muted);
      font-size: .875rem; font-family: 'DM Sans', sans-serif;
    }
    .preview-new svg { width: 28px; height: 28px; }
 
    .card-status {
      position: absolute; top: 10px; left: 10px;
      font-size: .65rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
      padding: 3px 10px; border-radius: 20px;
    }
    .status-published { background: rgba(200,255,0,.15); color: var(--accent); border: 1px solid rgba(200,255,0,.3); }
    .status-draft { background: rgba(107,107,128,.15); color: var(--muted); border: 1px solid var(--border); }
    .status-premium { background: rgba(124,58,237,.2); color: #a78bfa; border: 1px solid rgba(124,58,237,.3); }
 
    .card-actions {
      position: absolute; top: 10px; right: 10px;
      display: flex; gap: 6px;
      opacity: 0; transition: opacity .2s;
    }
    .portfolio-card:hover .card-actions { opacity: 1; }
    .card-action-btn {
      width: 30px; height: 30px;
      background: rgba(0,0,0,.6); backdrop-filter: blur(8px);
      border: 1px solid rgba(255,255,255,.1);
      border-radius: 8px; cursor: pointer;
      display: grid; place-items: center;
      transition: all .15s;
    }
    .card-action-btn:hover { background: var(--accent); }
    .card-action-btn:hover svg { color: #000; }
    .card-action-btn svg { width: 14px; height: 14px; color: #fff; }
 
    .card-body { padding: 16px; }
    .card-title { font-family: 'Syne', sans-serif; font-size: .95rem; font-weight: 700; margin-bottom: 4px; }
    .card-meta { font-size: .75rem; color: var(--muted); display: flex; align-items: center; gap: 8px; }
    .card-meta span { display: flex; align-items: center; gap: 4px; }
    .card-meta svg { width: 12px; height: 12px; }
    .card-footer {
      padding: 12px 16px;
      border-top: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between;
    }
    .card-template { font-size: .72rem; color: var(--muted); display: flex; align-items: center; gap: 6px; }
    .card-template svg { width: 12px; height: 12px; }
 
    /* TEMPLATES SECTION */
    .templates-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 36px; }
    .template-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      overflow: hidden;
      cursor: pointer;
      transition: all .25s;
      position: relative;
    }
    .template-card:hover { border-color: rgba(200,255,0,.4); transform: translateY(-3px); }
    .template-preview {
      height: 120px;
      position: relative;
      overflow: hidden;
    }
    .tpl-1 { background: linear-gradient(160deg, #ffecd2, #fcb69f); }
    .tpl-2 { background: linear-gradient(160deg, #a18cd1, #fbc2eb); }
    .tpl-3 { background: linear-gradient(160deg, #667eea, #764ba2); }
    .tpl-4 { background: linear-gradient(160deg, #11998e, #38ef7d); }
    .tpl-5 { background: linear-gradient(160deg, #fc4a1a, #f7b733); }
    .tpl-6 { background: linear-gradient(160deg, #2b5876, #4e4376); }
    .tpl-7 { background: linear-gradient(160deg, #c94b4b, #4b134f); }
    .tpl-8 { background: linear-gradient(160deg, #1a1a2e, #e94560); }
 
    .tpl-overlay {
      position: absolute; inset: 0;
      background: rgba(0,0,0,.6);
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      gap: 8px;
      opacity: 0; transition: opacity .2s;
    }
    .template-card:hover .tpl-overlay { opacity: 1; }
 
    .template-lock {
      position: absolute; top: 8px; right: 8px;
      width: 24px; height: 24px;
      background: rgba(124,58,237,.8);
      border-radius: 6px;
      display: grid; place-items: center;
    }
    .template-lock svg { width: 12px; height: 12px; color: #fff; }
    .template-free {
      position: absolute; top: 8px; right: 8px;
      background: rgba(200,255,0,.9); color: #000;
      font-size: .6rem; font-weight: 800; text-transform: uppercase;
      padding: 2px 8px; border-radius: 20px;
    }
 
    .template-info { padding: 12px; }
    .template-name { font-family: 'Syne', sans-serif; font-size: .85rem; font-weight: 700; margin-bottom: 2px; }
    .template-cat { font-size: .7rem; color: var(--muted); }
    .template-price {
      display: flex; align-items: center; justify-content: space-between;
      padding: 8px 12px;
      border-top: 1px solid var(--border);
    }
    .price-free { font-size: .75rem; color: var(--accent); font-weight: 700; }
    .price-paid { font-size: .75rem; color: #a78bfa; font-weight: 700; }
    .price-owned { font-size: .75rem; color: var(--muted); font-weight: 600; }
 
    /* ACTIVITY & QUICK ACTIONS */
    .bottom-grid { display: grid; grid-template-columns: 1fr 340px; gap: 24px; margin-bottom: 36px; }
 
    .activity-feed {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
    }
    .activity-header {
      padding: 18px 20px;
      border-bottom: 1px solid var(--border);
      font-family: 'Syne', sans-serif; font-weight: 700; font-size: .95rem;
    }
    .activity-item {
      display: flex; align-items: flex-start; gap: 14px;
      padding: 14px 20px;
      border-bottom: 1px solid rgba(37,37,48,.5);
      transition: background .15s;
    }
    .activity-item:last-child { border-bottom: none; }
    .activity-item:hover { background: var(--surface2); }
    .activity-icon {
      width: 34px; height: 34px; border-radius: 10px;
      display: grid; place-items: center; flex-shrink: 0;
    }
    .ai-view { background: rgba(200,255,0,.1); }
    .ai-view svg { color: var(--accent); }
    .ai-edit { background: rgba(124,58,237,.1); }
    .ai-edit svg { color: #a78bfa; }
    .ai-pub { background: rgba(249,115,22,.1); }
    .ai-pub svg { color: var(--accent3); }
    .ai-buy { background: rgba(16,185,129,.1); }
    .ai-buy svg { color: #34d399; }
    .activity-icon svg { width: 16px; height: 16px; }
    .activity-text { flex: 1; }
    .activity-desc { font-size: .825rem; line-height: 1.4; }
    .activity-desc strong { color: var(--text); font-weight: 600; }
    .activity-time { font-size: .7rem; color: var(--muted); margin-top: 2px; }
 
    /* QUICK ACTIONS */
    .quick-actions {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
    }
    .quick-header {
      padding: 18px 20px;
      border-bottom: 1px solid var(--border);
      font-family: 'Syne', sans-serif; font-weight: 700; font-size: .95rem;
    }
    .quick-list { padding: 12px; }
    .quick-item {
      display: flex; align-items: center; gap: 14px;
      padding: 12px;
      border-radius: 12px;
      cursor: pointer;
      transition: all .2s;
      margin-bottom: 4px;
    }
    .quick-item:last-child { margin-bottom: 0; }
    .quick-item:hover { background: var(--surface2); }
    .quick-icon {
      width: 40px; height: 40px;
      border-radius: 12px;
      display: grid; place-items: center; flex-shrink: 0;
    }
    .qi-1 { background: rgba(200,255,0,.1); }
    .qi-1 svg { color: var(--accent); }
    .qi-2 { background: rgba(124,58,237,.1); }
    .qi-2 svg { color: #a78bfa; }
    .qi-3 { background: rgba(249,115,22,.1); }
    .qi-3 svg { color: var(--accent3); }
    .qi-4 { background: rgba(16,185,129,.1); }
    .qi-4 svg { color: #34d399; }
    .quick-icon svg { width: 18px; height: 18px; }
    .quick-text { flex: 1; }
    .quick-label { font-size: .875rem; font-weight: 600; }
    .quick-desc { font-size: .72rem; color: var(--muted); }
    .quick-arrow { color: var(--muted); }
    .quick-arrow svg { width: 14px; height: 14px; }
 
    /* EDITOR CTA */
    .editor-cta {
      background: linear-gradient(135deg, rgba(124,58,237,.2), rgba(200,255,0,.08));
      border: 1px solid rgba(124,58,237,.3);
      border-radius: 20px;
      padding: 28px 32px;
      display: flex; align-items: center; gap: 24px;
      margin-bottom: 36px;
      position: relative; overflow: hidden;
    }
    .editor-cta::after {
      content: '';
      position: absolute; right: -60px; top: -60px;
      width: 200px; height: 200px;
      background: radial-gradient(circle, rgba(124,58,237,.2) 0%, transparent 70%);
    }
    .cta-icon {
      width: 64px; height: 64px; flex-shrink: 0;
      background: rgba(124,58,237,.2);
      border: 1px solid rgba(124,58,237,.4);
      border-radius: 16px;
      display: grid; place-items: center;
    }
    .cta-icon svg { width: 28px; height: 28px; color: #a78bfa; }
    .cta-content { flex: 1; }
    .cta-title { font-family: 'Syne', sans-serif; font-size: 1.1rem; font-weight: 800; margin-bottom: 6px; }
    .cta-desc { font-size: .85rem; color: var(--muted); line-height: 1.5; max-width: 480px; }
    .cta-actions { display: flex; gap: 10px; align-items: center; flex-shrink: 0; }
 
    /* PLAN BADGE */
    .plan-banner {
      background: linear-gradient(135deg, rgba(249,115,22,.15), rgba(249,115,22,.05));
      border: 1px solid rgba(249,115,22,.25);
      border-radius: 14px;
      padding: 16px 20px;
      display: flex; align-items: center; gap: 16px;
      margin-bottom: 36px;
    }
    .plan-icon { font-size: 1.5rem; }
    .plan-text { flex: 1; }
    .plan-title { font-family: 'Syne', sans-serif; font-size: .95rem; font-weight: 700; color: var(--accent3); }
    .plan-desc { font-size: .78rem; color: var(--muted); margin-top: 2px; }
    .plan-progress { margin-top: 8px; }
    .progress-bar {
      height: 4px;
      background: rgba(255,255,255,.08);
      border-radius: 99px;
      overflow: hidden;
      margin-bottom: 4px;
    }
    .progress-fill {
      height: 100%;
      background: var(--accent3);
      border-radius: 99px;
      transition: width 1s ease;
    }
    .progress-label { font-size: .65rem; color: var(--muted); }
 
    /* NOTIFICATIONS DOT */
    .notif-dot {
      width: 8px; height: 8px;
      background: var(--accent);
      border-radius: 50%;
      position: absolute; top: 6px; right: 6px;
    }
 
    /* MODAL */
    .modal-overlay {
      position: fixed; inset: 0;
      background: rgba(0,0,0,.75);
      backdrop-filter: blur(8px);
      z-index: 500;
      display: flex; align-items: center; justify-content: center;
      padding: 20px;
    }
    .modal {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 20px;
      width: 100%; max-width: 560px;
      overflow: hidden;
    }
    .modal-header {
      padding: 24px 28px;
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between;
    }
    .modal-title { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.1rem; }
    .modal-close {
      width: 32px; height: 32px;
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 8px;
      cursor: pointer; display: grid; place-items: center;
      transition: all .15s;
    }
    .modal-close:hover { background: rgba(255,80,80,.15); border-color: rgba(255,80,80,.3); }
    .modal-close svg { width: 16px; height: 16px; color: var(--muted); }
    .modal-body { padding: 28px; }
    .form-group { margin-bottom: 20px; }
    .form-label {
      display: block; font-size: .8rem; font-weight: 600;
      color: var(--muted); text-transform: uppercase; letter-spacing: .08em;
      margin-bottom: 8px;
    }
    .form-input {
      width: 100%; background: var(--surface2);
      border: 1px solid var(--border); color: var(--text);
      padding: 11px 14px; border-radius: 10px;
      font-family: 'DM Sans', sans-serif; font-size: .875rem;
      transition: border-color .2s; outline: none;
    }
    .form-input:focus { border-color: var(--accent); }
    .form-input::placeholder { color: var(--muted); }
    .modal-footer {
      padding: 20px 28px;
      border-top: 1px solid var(--border);
      display: flex; gap: 12px; justify-content: flex-end;
    }
 
    /* ANIMATIONS */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(16px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    .animate-fade-in { animation: fadeIn .4s ease both; }
    .animate-up { animation: fadeInUp .5s ease both; }
    .delay-1 { animation-delay: .05s; }
    .delay-2 { animation-delay: .1s; }
    .delay-3 { animation-delay: .15s; }
    .delay-4 { animation-delay: .2s; }
    .delay-5 { animation-delay: .25s; }
 
    /* TABS */
    .tab-bar {
      display: flex; gap: 4px;
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 4px;
      margin-bottom: 24px;
      width: fit-content;
    }
    .tab-btn {
      padding: 8px 18px;
      border-radius: 8px;
      font-size: .825rem; font-weight: 600;
      cursor: pointer; border: none;
      background: transparent; color: var(--muted);
      transition: all .2s;
      font-family: 'DM Sans', sans-serif;
    }
    .tab-btn.active {
      background: var(--surface);
      color: var(--text);
      box-shadow: 0 2px 8px rgba(0,0,0,.3);
    }
    .tab-btn:hover:not(.active) { color: var(--text); }
 
    /* PUBLISH TOGGLE */
    .publish-chip {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 4px 10px; border-radius: 20px;
      font-size: .7rem; font-weight: 700; cursor: pointer;
    }
    .publish-chip.live {
      background: rgba(200,255,0,.12);
      color: var(--accent);
      border: 1px solid rgba(200,255,0,.25);
    }
    .publish-chip.offline {
      background: rgba(107,107,128,.1);
      color: var(--muted);
      border: 1px solid var(--border);
    }
    .publish-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .live .publish-dot { animation: pulse 1.5s infinite; }
    @keyframes pulse { 0%,100%{opacity:1}50%{opacity:.4} }
 
    /* SCROLLABLE TEMPLATE ROW */
    .templates-scroll {
      display: flex; gap: 16px;
      overflow-x: auto;
      padding-bottom: 8px;
      margin-bottom: 36px;
      scrollbar-width: none;
    }
    .templates-scroll::-webkit-scrollbar { display: none; }
    .template-card-h {
      flex-shrink: 0; width: 200px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      overflow: hidden;
      cursor: pointer;
      transition: all .25s;
    }
    .template-card-h:hover { border-color: rgba(200,255,0,.4); transform: translateY(-3px); }
    .tpl-preview-h { height: 110px; position: relative; overflow: hidden; }
 
    /* RESPONSIVE HINTS */
    @media (max-width: 1100px) {
      .portfolio-grid { grid-template-columns: repeat(2, 1fr); }
      .templates-grid { grid-template-columns: repeat(3, 1fr); }
      .bottom-grid { grid-template-columns: 1fr; }
      .stats-row { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
      .sidebar { transform: translateX(-100%); }
      .main { margin-left: 0; }
      .portfolio-grid { grid-template-columns: 1fr; }
    }
 
    /* TOOLTIP */
    [data-tip] { position: relative; }
    [data-tip]:hover::after {
      content: attr(data-tip);
      position: absolute; bottom: calc(100% + 6px); left: 50%;
      transform: translateX(-50%);
      background: #fff; color: #000;
      font-size: .7rem; font-weight: 600;
      padding: 4px 10px; border-radius: 6px;
      white-space: nowrap; pointer-events: none;
    }
 
    .chip {
      display: inline-flex; align-items: center; gap: 4px;
      padding: 3px 10px; border-radius: 20px;
      font-size: .7rem; font-weight: 700;
    }
    .chip-green { background: rgba(200,255,0,.12); color: var(--accent); border: 1px solid rgba(200,255,0,.25); }
    .chip-purple { background: rgba(124,58,237,.12); color: #a78bfa; border: 1px solid rgba(124,58,237,.25); }
    .chip-orange { background: rgba(249,115,22,.12); color: var(--accent3); border: 1px solid rgba(249,115,22,.25); }
  </style>
</head>
<body x-data="{
  activeTab: 'semua',
  showNewModal: false,
  showPublishModal: false,
  selectedPortfolio: null,
  showUpgradeModal: false,
  activePage: 'dashboard',
  portfolios: [
    { id:1, title:'My Creative Portfolio', template:'Lumina Dark', status:'published', views:1284, updated:'2 hari lalu', preview:'preview-1' },
    { id:2, title:'Freelance Dev Hub', template:'CodeStack', status:'draft', views:47, updated:'5 hari lalu', preview:'preview-2' },
    { id:3, title:'Design Showcase', template:'Aurora Premium', status:'draft', views:0, updated:'Hari ini', preview:'preview-3', premium:true }
  ]
}">
 
  <!-- ─── SIDEBAR ─────────────────────────────────────── -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="logo-mark">
        <div class="logo-icon">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5"/>
          </svg>
        </div>
        <span class="logo-text">Porto<span>Vibe</span></span>
      </div>
    </div>
 
    <nav class="sidebar-nav">
      <div class="nav-section-label">Menu Utama</div>
 
      <a class="nav-item active" @click="activePage='dashboard'">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        Dashboard
      </a>
      <a class="nav-item" @click="activePage='portofolio'">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
        Portofolio Saya
        <span class="nav-badge green">3</span>
      </a>
      <a class="nav-item">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm0 8a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zm10 1a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1v-2zm0 5a1 1 0 011-1h4a1 1 0 011 1v1a1 1 0 01-1 1h-4a1 1 0 01-1-1v-1z"/></svg>
        Template
      </a>
      <a class="nav-item">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        Analitik
      </a>
 
      <div class="nav-section-label" style="margin-top:8px;">Akun</div>
      <a class="nav-item" style="position:relative;">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
        Notifikasi
        <div class="notif-dot"></div>
        <span class="nav-badge">2</span>
      </a>
      <a class="nav-item">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
        Pengaturan
      </a>
      <a class="nav-item" @click="showUpgradeModal=true">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
        Upgrade Plan
        <span class="nav-badge" style="background:var(--accent3);">PRO</span>
      </a>
    </nav>
 
    <div class="sidebar-bottom">
      <div class="user-card">
        <div class="avatar">AR</div>
        <div class="user-info">
          <div class="user-name">Andi Rizki</div>
          <div class="user-plan">✦ Free Plan</div>
        </div>
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;color:var(--muted)"><path stroke-linecap="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/></svg>
      </div>
    </div>
  </aside>
 
  <!-- ─── MAIN CONTENT ─────────────────────────────────── -->
  <main class="main">
    <!-- TOPBAR -->
    <header class="topbar">
      <div class="topbar-title">Dashboard</div>
      <div class="topbar-actions">
        <button class="btn btn-ghost" style="padding:9px 12px;">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="m21 21-4.35-4.35"/></svg>
        </button>
        <button class="btn btn-ghost" style="padding:9px 12px;position:relative;">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;"><path stroke-linecap="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
          <div class="notif-dot"></div>
        </button>
        <button class="btn btn-accent" @click="showNewModal=true">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
          Buat Portofolio
        </button>
      </div>
    </header>
 
    <!-- PAGE BODY -->
    <div class="page-content">
 
      <!-- PLAN BANNER -->
      <div class="plan-banner animate-up delay-1">
        <div class="plan-icon">🚀</div>
        <div class="plan-text">
          <div class="plan-title">Free Plan — 3/3 Portofolio Digunakan</div>
          <div class="plan-desc">Upgrade ke Pro untuk portofolio tak terbatas, template premium, custom domain, dan analitik lengkap.</div>
          <div class="plan-progress">
            <div class="progress-bar"><div class="progress-fill" style="width:100%"></div></div>
            <div class="progress-label">3 dari 3 slot portofolio terpakai</div>
          </div>
        </div>
        <button class="btn btn-accent" @click="showUpgradeModal=true">Upgrade Sekarang</button>
      </div>
 
      <!-- HERO STATS -->
      <div class="hero-section animate-up delay-2">
        <div class="hero-greeting">Selamat datang kembali, 👋</div>
        <div class="hero-title">Halo, <span>Andi Rizki</span></div>
        <div class="stats-row">
          <div class="stat-card">
            <div class="stat-label">Total Tayangan</div>
            <div class="stat-value">1,331</div>
            <div class="stat-sub">↑ +12% bulan ini</div>
          </div>
          <div class="stat-card">
            <div class="stat-label">Portofolio Aktif</div>
            <div class="stat-value">3</div>
            <div class="stat-sub">1 dipublish</div>
          </div>
          <div class="stat-card">
            <div class="stat-label">Template Dimiliki</div>
            <div class="stat-value">4</div>
            <div class="stat-sub">1 premium</div>
          </div>
          <div class="stat-card">
            <div class="stat-label">Link Dibagikan</div>
            <div class="stat-value">28</div>
            <div class="stat-sub">7 hari terakhir</div>
          </div>
        </div>
      </div>
 
      <!-- PORTFOLIO SECTION -->
      <div class="animate-up delay-3">
        <div class="section-heading">
          <div class="section-title">Portofolio Saya</div>
          <div style="display:flex;gap:10px;align-items:center;">
            <div class="tab-bar">
              <button class="tab-btn" :class="{active:activeTab==='semua'}" @click="activeTab='semua'">Semua</button>
              <button class="tab-btn" :class="{active:activeTab==='publish'}" @click="activeTab='publish'">Dipublish</button>
              <button class="tab-btn" :class="{active:activeTab==='draft'}" @click="activeTab='draft'">Draft</button>
            </div>
          </div>
        </div>
 
        <div class="portfolio-grid">
          <!-- Card 1 -->
          <div class="portfolio-card">
            <div class="card-preview">
              <div class="card-preview-inner preview-1">
                <span style="font-size:2.5rem;filter:drop-shadow(0 0 20px rgba(200,255,0,.5))">🎨</span>
              </div>
              <div class="card-status status-published">
                <span class="publish-dot" style="width:5px;height:5px;border-radius:50%;background:var(--accent);display:inline-block;margin-right:4px;animation:pulse 1.5s infinite;"></span>Live
              </div>
              <div class="card-actions">
                <div class="card-action-btn" data-tip="Edit">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <div class="card-action-btn" data-tip="Preview">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </div>
                <div class="card-action-btn" data-tip="Share">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.59 13.51 6.83 3.98M15.41 6.51l-6.82 3.98"/></svg>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="card-title">My Creative Portfolio</div>
              <div class="card-meta">
                <span><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>1,284 tayangan</span>
                <span>·</span>
                <span>2 hari lalu</span>
              </div>
            </div>
            <div class="card-footer">
              <div class="card-template"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg> Lumina Dark</div>
              <div class="publish-chip live"><span class="publish-dot"></span> Published</div>
            </div>
          </div>
 
          <!-- Card 2 -->
          <div class="portfolio-card">
            <div class="card-preview">
              <div class="card-preview-inner preview-2">
                <span style="font-size:2.5rem">💻</span>
              </div>
              <div class="card-status status-draft">Draft</div>
              <div class="card-actions">
                <div class="card-action-btn">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <div class="card-action-btn">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </div>
                <div class="card-action-btn" @click="showPublishModal=true;selectedPortfolio='Freelance Dev Hub'">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="card-title">Freelance Dev Hub</div>
              <div class="card-meta">
                <span><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>47 tayangan</span>
                <span>·</span>
                <span>5 hari lalu</span>
              </div>
            </div>
            <div class="card-footer">
              <div class="card-template"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg> CodeStack</div>
              <div class="publish-chip offline"><span class="publish-dot"></span> Draft</div>
            </div>
          </div>
 
          <!-- Card 3 Premium -->
          <div class="portfolio-card">
            <div class="card-preview">
              <div class="card-preview-inner preview-3">
                <span style="font-size:2.5rem">✨</span>
              </div>
              <div class="card-status status-premium">
                <span>⭐ Premium</span>
              </div>
              <div class="card-actions">
                <div class="card-action-btn">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <div class="card-action-btn">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="card-title">Design Showcase</div>
              <div class="card-meta">
                <span><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>0 tayangan</span>
                <span>·</span>
                <span>Hari ini</span>
              </div>
            </div>
            <div class="card-footer">
              <div class="card-template"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;"><path d="M12 15V3m0 12l-4-4m4 4l4-4M2 17l.621 2.485A2 2 0 004.561 21h14.878a2 2 0 001.94-1.515L22 17"/></svg> Aurora Premium</div>
              <span class="chip chip-purple">🔒 Locked</span>
            </div>
          </div>
        </div>
      </div>
 
      <!-- TEMPLATES SECTION -->
      <div class="animate-up delay-3">
        <div class="section-heading">
          <div class="section-title">Jelajahi Template</div>
          <a class="section-link">Lihat semua →</a>
        </div>
 
        <div class="templates-scroll">
          <!-- Template cards horizontal scroll -->
          <template x-for="(tpl, i) in [
            {name:'Lumina Dark', cat:'Kreatif', price:'Free', owned:true, cls:'tpl-1', emoji:'🎨'},
            {name:'CodeStack', cat:'Developer', price:'Free', owned:true, cls:'tpl-2', emoji:'💻'},
            {name:'Aurora', cat:'Premium', price:'Rp 49K', owned:false, cls:'tpl-3', emoji:'✨', premium:true},
            {name:'Minimal Slate', cat:'Profesional', price:'Free', owned:false, cls:'tpl-4', emoji:'📐'},
            {name:'Vibrant', cat:'Kreatif', price:'Rp 39K', owned:false, cls:'tpl-5', emoji:'🎭', premium:true},
            {name:'Dark Nexus', cat:'Tech', price:'Rp 59K', owned:false, cls:'tpl-6', emoji:'🚀', premium:true},
            {name:'Crimson Fold', cat:'Desainer', price:'Free', owned:false, cls:'tpl-7', emoji:'🔮'},
            {name:'Noir Studio', cat:'Fotografer', price:'Rp 49K', owned:false, cls:'tpl-8', emoji:'📸', premium:true},
          ]">
            <div class="template-card-h">
              <div class="tpl-preview-h">
                <div :class="'card-preview-inner ' + tpl.cls" style="height:100%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;">
                  <span x-text="tpl.emoji"></span>
                </div>
                <template x-if="tpl.premium && !tpl.owned">
                  <div class="template-lock" style="position:absolute;top:8px;right:8px;">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                  </div>
                </template>
                <template x-if="!tpl.premium">
                  <div class="template-free" style="position:absolute;top:8px;right:8px;">FREE</div>
                </template>
                <template x-if="tpl.owned">
                  <div style="position:absolute;top:8px;left:8px;background:rgba(200,255,0,.9);color:#000;font-size:.6rem;font-weight:800;padding:2px 8px;border-radius:20px;">Dimiliki</div>
                </template>
              </div>
              <div class="template-info">
                <div class="template-name" x-text="tpl.name"></div>
                <div class="template-cat" x-text="tpl.cat"></div>
              </div>
              <div class="template-price">
                <span :class="tpl.owned ? 'price-owned' : tpl.premium ? 'price-paid' : 'price-free'" x-text="tpl.owned ? 'Sudah dimiliki' : tpl.price"></span>
                <button class="btn" :class="tpl.owned ? 'btn-ghost' : tpl.premium ? 'btn-purple' : 'btn-accent'" style="padding:5px 12px;font-size:.72rem;" x-text="tpl.owned ? 'Pakai' : tpl.premium ? 'Beli' : 'Pakai Gratis'"></button>
              </div>
            </div>
          </template>
        </div>
      </div>
 
      <!-- BOTTOM GRID: ACTIVITY + QUICK ACTIONS -->
      <div class="bottom-grid animate-up delay-4">
        <!-- Activity Feed -->
        <div class="activity-feed">
          <div class="activity-header">Aktivitas Terbaru</div>
          <div class="activity-item">
            <div class="activity-icon ai-view">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </div>
            <div class="activity-text">
              <div class="activity-desc"><strong>My Creative Portfolio</strong> mendapat <strong>48 tayangan baru</strong> hari ini</div>
              <div class="activity-time">2 jam lalu</div>
            </div>
            <span class="chip chip-green">+48</span>
          </div>
          <div class="activity-item">
            <div class="activity-icon ai-edit">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </div>
            <div class="activity-text">
              <div class="activity-desc">Kamu mengedit <strong>Freelance Dev Hub</strong> — bagian Pengalaman diperbarui</div>
              <div class="activity-time">5 jam lalu</div>
            </div>
          </div>
          <div class="activity-item">
            <div class="activity-icon ai-pub">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
            </div>
            <div class="activity-text">
              <div class="activity-desc"><strong>Design Showcase</strong> berhasil dibuat menggunakan template <strong>Aurora Premium</strong></div>
              <div class="activity-time">Kemarin, 14:30</div>
            </div>
          </div>
          <div class="activity-item">
            <div class="activity-icon ai-buy">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div class="activity-text">
              <div class="activity-desc">Kamu membeli template <strong>Aurora Premium</strong> — Rp 49.000</div>
              <div class="activity-time">2 hari lalu</div>
            </div>
            <span class="chip chip-purple">Beli</span>
          </div>
          <div class="activity-item">
            <div class="activity-icon ai-view">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
            </div>
            <div class="activity-text">
              <div class="activity-desc"><strong>My Creative Portfolio</strong> mendapat kunjungan dari LinkedIn — referral traffic</div>
              <div class="activity-time">3 hari lalu</div>
            </div>
          </div>
        </div>
 
        <!-- Quick Actions + Editor CTA -->
        <div style="display:flex;flex-direction:column;gap:20px;">
          <div class="quick-actions">
            <div class="quick-header">Aksi Cepat</div>
            <div class="quick-list">
              <div class="quick-item" @click="showNewModal=true">
                <div class="quick-icon qi-1">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
                </div>
                <div class="quick-text">
                  <div class="quick-label">Buat Portofolio Baru</div>
                  <div class="quick-desc">Pilih template & mulai mengisi data</div>
                </div>
                <div class="quick-arrow"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg></div>
              </div>
              <div class="quick-item">
                <div class="quick-icon qi-2">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm0 8a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zm10 1a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1v-2zm0 5a1 1 0 011-1h4a1 1 0 011 1v1a1 1 0 01-1 1h-4a1 1 0 01-1-1v-1z"/></svg>
                </div>
                <div class="quick-text">
                  <div class="quick-label">Jelajahi Template</div>
                  <div class="quick-desc">40+ template siap pakai</div>
                </div>
                <div class="quick-arrow"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg></div>
              </div>
              <div class="quick-item" @click="showPublishModal=true;selectedPortfolio='Freelance Dev Hub'">
                <div class="quick-icon qi-3">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                </div>
                <div class="quick-text">
                  <div class="quick-label">Publish Draft</div>
                  <div class="quick-desc">Freelance Dev Hub siap dipublish</div>
                </div>
                <div class="quick-arrow"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg></div>
              </div>
              <div class="quick-item">
                <div class="quick-icon qi-4">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <div class="quick-text">
                  <div class="quick-label">Lihat Analitik</div>
                  <div class="quick-desc">Statistik tayangan & trafik</div>
                </div>
                <div class="quick-arrow"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg></div>
              </div>
            </div>
          </div>
 
          <!-- Editor CTA Compact -->
          <div style="background:linear-gradient(135deg,rgba(124,58,237,.2),rgba(200,255,0,.06));border:1px solid rgba(124,58,237,.3);border-radius:16px;padding:20px;position:relative;overflow:hidden;">
            <div style="position:absolute;right:-30px;top:-30px;width:120px;height:120px;background:radial-gradient(circle,rgba(124,58,237,.25) 0%,transparent 70%);pointer-events:none;"></div>
            <div style="font-family:'Syne',sans-serif;font-size:1rem;font-weight:800;margin-bottom:6px;">Jadi Editor Template 🎨</div>
            <div style="font-size:.78rem;color:var(--muted);line-height:1.5;margin-bottom:16px;">Buat & jual template karyamu. Raih penghasilan dari komunitas PortoVibe.</div>
            <button class="btn btn-purple" style="width:100%;justify-content:center;">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:15px;height:15px;"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              Daftar Jadi Editor
            </button>
          </div>
        </div>
      </div>
 
    </div><!-- /page-content -->
  </main>
 
  <!-- ─── MODAL: BUAT PORTOFOLIO ─────────────────────── -->
  <div class="modal-overlay animate-fade-in" x-show="showNewModal" x-cloak @click.self="showNewModal=false" style="display:none;">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-title">✨ Buat Portofolio Baru</div>
        <div class="modal-close" @click="showNewModal=false">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </div>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Nama Portofolio</label>
          <input type="text" class="form-input" placeholder="Contoh: My Design Portfolio" />
        </div>
        <div class="form-group">
          <label class="form-label">Pilih Template</label>
          <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;">
            <template x-for="(t, i) in ['Lumina Dark','Minimal Slate','CodeStack']">
              <div :style="i===0?'border:2px solid var(--accent);border-radius:10px;overflow:hidden;cursor:pointer;':'border:1px solid var(--border);border-radius:10px;overflow:hidden;cursor:pointer;'">
                <div :class="['tpl-1','tpl-4','tpl-2'][i]" style="height:60px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;">
                  <span x-text="['🎨','📐','💻'][i]"></span>
                </div>
                <div style="padding:8px;text-align:center;">
                  <div style="font-size:.72rem;font-weight:700;font-family:'Syne',sans-serif;" x-text="t"></div>
                  <div style="font-size:.65rem;color:var(--accent);font-weight:600;">Free</div>
                </div>
              </div>
            </template>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">URL Portofolio</label>
          <div style="display:flex;gap:0;">
            <div style="background:var(--border);color:var(--muted);padding:11px 14px;border-radius:10px 0 0 10px;font-size:.8rem;border:1px solid var(--border);border-right:none;white-space:nowrap;">portovibe.id/</div>
            <input type="text" class="form-input" placeholder="username" style="border-radius:0 10px 10px 0;" />
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-ghost" @click="showNewModal=false">Batal</button>
        <button class="btn btn-accent" @click="showNewModal=false">Buat Sekarang</button>
      </div>
    </div>
  </div>
 
  <!-- ─── MODAL: PUBLISH ─────────────────────────────── -->
  <div class="modal-overlay animate-fade-in" x-show="showPublishModal" x-cloak @click.self="showPublishModal=false" style="display:none;">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-title">🚀 Publish Portofolio</div>
        <div class="modal-close" @click="showPublishModal=false">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </div>
      </div>
      <div class="modal-body">
        <div style="background:rgba(200,255,0,.06);border:1px solid rgba(200,255,0,.2);border-radius:12px;padding:16px;margin-bottom:20px;display:flex;gap:12px;align-items:flex-start;">
          <div style="font-size:1.2rem;flex-shrink:0;">✅</div>
          <div>
            <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:.9rem;color:var(--accent);" x-text="selectedPortfolio + ' siap dipublish!'"></div>
            <div style="font-size:.78rem;color:var(--muted);margin-top:4px;">Pastikan semua konten sudah lengkap sebelum mempublikasikan.</div>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">URL Publik</label>
          <div style="display:flex;gap:8px;align-items:center;">
            <input type="text" class="form-input" value="portovibe.id/andi-freelance" style="flex:1;" />
            <button class="btn btn-ghost" style="flex-shrink:0;">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path stroke-linecap="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
              Salin
            </button>
          </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
          <div style="display:flex;justify-content:space-between;align-items:center;padding:12px;background:var(--surface2);border-radius:10px;border:1px solid var(--border);">
            <div>
              <div style="font-size:.85rem;font-weight:600;">Indeks Mesin Pencari (SEO)</div>
              <div style="font-size:.72rem;color:var(--muted);">Portofolio bisa ditemukan di Google</div>
            </div>
            <div style="width:40px;height:22px;background:var(--accent);border-radius:99px;position:relative;cursor:pointer;">
              <div style="width:18px;height:18px;background:#000;border-radius:50%;position:absolute;top:2px;right:2px;transition:left .2s;"></div>
            </div>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center;padding:12px;background:var(--surface2);border-radius:10px;border:1px solid var(--border);">
            <div>
              <div style="font-size:.85rem;font-weight:600;">Izinkan Komentar</div>
              <div style="font-size:.72rem;color:var(--muted);">Pengunjung dapat memberi komentar</div>
            </div>
            <div style="width:40px;height:22px;background:var(--border);border-radius:99px;position:relative;cursor:pointer;">
              <div style="width:18px;height:18px;background:var(--muted);border-radius:50%;position:absolute;top:2px;left:2px;"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-ghost" @click="showPublishModal=false">Batal</button>
        <button class="btn btn-accent" @click="showPublishModal=false">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:15px;height:15px;"><path stroke-linecap="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
          Publish Sekarang
        </button>
      </div>
    </div>
  </div>
 
  <!-- ─── MODAL: UPGRADE ─────────────────────────────── -->
  <div class="modal-overlay animate-fade-in" x-show="showUpgradeModal" x-cloak @click.self="showUpgradeModal=false" style="display:none;">
    <div class="modal" style="max-width:520px;">
      <div class="modal-header" style="background:linear-gradient(135deg,rgba(249,115,22,.15),rgba(124,58,237,.1));">
        <div class="modal-title">⚡ Upgrade ke Pro</div>
        <div class="modal-close" @click="showUpgradeModal=false">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </div>
      </div>
      <div class="modal-body" style="padding-bottom:8px;">
        <div style="text-align:center;margin-bottom:24px;">
          <div style="font-family:'Syne',sans-serif;font-size:2.5rem;font-weight:800;line-height:1;">Rp <span style="color:var(--accent3);">79K</span></div>
          <div style="font-size:.8rem;color:var(--muted);margin-top:4px;">/bulan · Batalkan kapan saja</div>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:20px;">
          <template x-for="f in [
            'Portofolio tak terbatas',
            'Akses semua template premium',
            'Custom domain gratis',
            'Analitik lengkap & ekspor data',
            'Tanpa watermark PortoVibe',
            'Prioritas dukungan 24/7',
            'Daftar jadi editor template'
          ]">
            <div style="display:flex;align-items:center;gap:12px;font-size:.85rem;">
              <span style="width:20px;height:20px;background:rgba(200,255,0,.15);border-radius:50%;display:grid;place-items:center;flex-shrink:0;">
                <svg fill="none" viewBox="0 0 24 24" stroke="var(--accent)" stroke-width="2.5" style="width:12px;height:12px;"><path stroke-linecap="round" d="M5 13l4 4L19 7"/></svg>
              </span>
              <span x-text="f"></span>
            </div>
          </template>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-ghost" @click="showUpgradeModal=false">Mungkin Nanti</button>
        <button class="btn btn-accent" style="flex:1;justify-content:center;" @click="showUpgradeModal=false">
          Mulai Pro Sekarang 🚀
        </button>
      </div>
    </div>
  </div>
 
</body>
</html>