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
 
      <a class="nav-item active" href="{{ route('user.index') }}" >
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        Dashboard
      </a>
      <a class="nav-item" href="{{ route('Template.index') }}">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm0 8a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zm10 1a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1v-2zm0 5a1 1 0 011-1h4a1 1 0 011 1v1a1 1 0 01-1 1h-4a1 1 0 01-1-1v-1z"/></svg>
        Template
      </a>
      <a class="nav-item" href="{{ route('FromEditor.create') }}">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        Daftar Menjadi Editor
      </a>
 
      <div class="nav-section-label" style="margin-top:8px;">Akun</div>
      
      <a class="nav-item" href="{{ route('subscription.index') }}" >
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
        Upgrade Plan
        <span class="nav-badge" style="background:var(--accent3);">PRO</span>
      </a>
       <!-- Tombol Logout -->
            <form action="{{ route('logout') }}" method="POST" style="margin-top:10px;">
             @csrf
            <button type="submit" class="nav-item" style="width:100%;border:none;background:none;">
            <div class="nav-icon">
                <i class="fa-solid fa-right-from-bracket"></i>
            </div>
            <span>Logout</span>
            </button>
            </form>
        
    </nav>
 
    <div class="sidebar-bottom">
    <a href="{{ route('profile.edit') }}"
       style="text-decoration:none;color:inherit;display:block;">

        <div class="user-card">
            <div class="avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div class="user-info">
                <div class="user-name">
                    {{ Auth::user()->name }}
                </div>

                <div class="user-plan">
                    @if(Auth::user()->isPremium())
                        ✦ Premium Plan
                    @else
                        ✦ Free Plan
                    @endif
                </div>
            </div>

            <svg fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2"
                 style="width:14px;height:14px;color:var(--muted)">
                <path stroke-linecap="round"
                      d="M8 9l4-4 4 4m0 6l-4 4-4-4"/>
            </svg>
        </div>

    </a>
</div>
  </aside>
  <main class="main">

    <!-- HEADER -->
    <header class="topbar">
        <div class="topbar-title">🎨 Jelajahi Template</div>
    </header>

    <div class="page-content">

        <!-- Heading -->
        <div style="margin-bottom:25px;">
            <h2 style="font-size:1.5rem;font-weight:700;">
                Semua Template
            </h2>

            <p style="color:var(--muted);margin-top:5px;">
               Lihat preview template dan unduh template yang dibuat oleh editor.
            </p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">

          <button onclick="filterTemplate('all')" class="btn btn-ghost">Semua</button>
          <button onclick="filterTemplate('free')" class="btn btn-ghost">Free</button>
          <button onclick="filterTemplate('premium')" class="btn btn-ghost">Premium</button>

          @foreach($categories as $cat)
              <button onclick="filterTemplate('{{ $cat->id }}')" class="btn btn-ghost">
                  {{ $cat->name }}
              </button>
          @endforeach

      </div>
        <!-- Template Grid -->
        <div id="templateGrid"
          style="
              display:grid;
              grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
              gap:20px;
          ">

            @forelse($templates as $template)

                <div
                    style="
                        background:var(--surface);
                        border:1px solid var(--border);
                        border-radius:16px;
                        overflow:hidden;
                    "
                >

                    <!-- Thumbnail -->
                    <div style="height:200px;">
                        <img
                            src="{{ asset('storage/'.$template->thumbnail) }}"
                            alt="{{ $template->title }}"
                            style="
                                width:100%;
                                height:100%;
                                object-fit:cover;
                            "
                        >
                    </div>

                    <!-- Content -->
                    <div style="padding:15px;">

                        <h3
                            style="
                                font-size:1rem;
                                font-weight:700;
                                margin-bottom:8px;
                            "
                        >
                            {{ $template->title }}
                        </h3>

                        <p
                            style="
                                color:var(--muted);
                                font-size:.8rem;
                                margin-bottom:12px;
                            "
                        >
                            {{ Str::limit($template->description, 80) }}
                        </p>

                        <!-- Category -->
                        <div style="margin-bottom:10px;">
                            <small>
                                📂 {{ $template->category->name ?? '-' }}
                            </small>
                        </div>

                        <!-- Type -->
                        <div style="margin-bottom:10px;">

                            @if($template->type == 'premium')
                                <span
                                    style="
                                        background:#f59e0b;
                                        color:white;
                                        padding:4px 10px;
                                        border-radius:20px;
                                        font-size:.7rem;
                                    "
                                >
                                    ⭐ Premium
                                </span>
                            @else
                                <span
                                    style="
                                        background:#22c55e;
                                        color:white;
                                        padding:4px 10px;
                                        border-radius:20px;
                                        font-size:.7rem;
                                    "
                                >
                                    Free
                                </span>
                            @endif

                        </div>

                        <!-- Usage -->
                        <div
                            style="
                                font-size:.75rem;
                                color:var(--muted);
                                margin-bottom:15px;
                            "
                        >
                            👥 Digunakan
                            {{ $template->total_usage ?? 0 }}
                            kali
                        </div>

                        <!-- Action -->
                        <div style="display:flex;gap:10px;">

                          @if($template->demo_url)
                      <a
                          href="{{ $template->demo_url }}"
                          target="_blank"
                          class="btn btn-ghost"
                          style="flex:1;text-align:center;"
                      >
                          👁 Preview
                      </a>
                      @endif

                          <a
                            href="#"
                            onclick="handleDownload('{{ $template->type }}', '{{ route('Template.download',$template->id) }}')"
                            class="btn btn-accent"
                            style="flex:1;text-align:center;"
                        >
                            ⬇ Download
                        </a>

                      </div>
                    </div>

                </div>

            @empty

                <div
                    style="
                        grid-column:1/-1;
                        text-align:center;
                        padding:50px;
                    "
                >
                    <h3>Belum Ada Template</h3>

                    <p style="color:var(--muted);">
                        Saat ini editor belum mengupload template.
                    </p>
                </div>

            @endforelse

        </div>

    </div>

</main>
<script>
function handleDownload(type, url) {

    const userRole = "{{ auth()->user()->role->name ?? 'User' }}";

    if (type === 'premium' && userRole === 'User') {
        alert("🚀 Upgrade ke akun premium untuk mendownload template premium");
        return;
    }

    window.location.href = url;
}

function filterTemplate(filter) {

    fetch(`/templates/filter?type=${filter}`)
        .then(res => res.json())
        .then(data => {

            let html = '';

            if (data.length === 0) {
                html = `<div style="grid-column:1/-1;text-align:center;padding:50px;">
                            <h3>Tidak ada template</h3>
                        </div>`;
            }

            data.forEach(t => {
                html += `
                <div style="background:#fff;border:1px solid #ddd;border-radius:16px;overflow:hidden;">

                    <div style="height:200px;">
                        <img src="/storage/${t.thumbnail}" style="width:100%;height:100%;object-fit:cover;">
                    </div>

                    <div style="padding:15px;">
                        <h3>${t.title}</h3>
                        <p>${t.description.substring(0,80)}</p>

                        <small>📂 ${t.category_name ?? '-'}</small>

                        <div style="margin-top:10px;">
                            ${t.type === 'premium'
                                ? `<span style="background:#f59e0b;color:#fff;padding:4px 10px;border-radius:20px;">Premium</span>`
                                : `<span style="background:#22c55e;color:#fff;padding:4px 10px;border-radius:20px;">Free</span>`
                            }
                        </div>

                        <div style="margin-top:15px;display:flex;gap:10px;">
                            <a href="${t.demo_url}" target="_blank">Preview</a>
                            <a href="/template/${t.id}/download">Download</a>
                        </div>

                    </div>
                </div>`;
            });

            document.getElementById('templateGrid').innerHTML = html;
        });
}

</script>
</body>
</html>