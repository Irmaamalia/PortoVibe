<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PortoVibe — Template Portfolio Siap Pakai</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <style>
    :root {
      --void:    #0A0A0F;
      --plum:    #2D2040;
      --violet:  #7C3AED;
      --softv:   #A855F7;
      --ghost:   #F0EAFB;
      --muted:   #8B7FA8;
      --amber:   #FACC15;
      --card:    #13101E;
    }

    *, *::before, *::after { box-sizing: border-box; }

    body {
      background: var(--void);
      color: var(--ghost);
      font-family: 'Inter', sans-serif;
      font-size: 16px;
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }

    .font-display { font-family: 'Syne', sans-serif; }

    /* ── Gradient text ── */
    .grad-text {
      background: linear-gradient(135deg, #A855F7 0%, #7C3AED 50%, #60A5FA 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* ── Glow effects ── */
    .glow-violet {
      box-shadow: 0 0 40px rgba(124, 58, 237, 0.35), 0 0 80px rgba(124, 58, 237, 0.15);
    }
    .glow-violet-sm {
      box-shadow: 0 0 20px rgba(124, 58, 237, 0.4);
    }

    /* ── Ambient background orbs ── */
    .orb {
      position: absolute;
      border-radius: 50%;
      filter: blur(100px);
      pointer-events: none;
    }
    .orb-1 {
      width: 500px; height: 500px;
      background: radial-gradient(circle, rgba(124,58,237,0.3) 0%, transparent 70%);
      top: -100px; left: -100px;
    }
    .orb-2 {
      width: 400px; height: 400px;
      background: radial-gradient(circle, rgba(168,85,247,0.2) 0%, transparent 70%);
      top: 200px; right: -50px;
    }
    .orb-3 {
      width: 600px; height: 300px;
      background: radial-gradient(circle, rgba(96,165,250,0.1) 0%, transparent 70%);
      bottom: 0; left: 50%;
      transform: translateX(-50%);
    }

    /* ── Navigation ── */
    .nav-blur {
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      background: rgba(10, 10, 15, 0.75);
      border-bottom: 1px solid rgba(124, 58, 237, 0.15);
    }

    /* ── ZIP hero illustration ── */
    .zip-card {
      position: relative;
      width: 260px;
      height: 320px;
      background: linear-gradient(160deg, #1E1535 0%, var(--card) 100%);
      border: 1px solid rgba(124, 58, 237, 0.4);
      border-radius: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 16px;
      animation: floatZip 4s ease-in-out infinite;
    }
    .zip-card::before {
      content: '';
      position: absolute;
      inset: -1px;
      border-radius: 20px;
      background: linear-gradient(135deg, rgba(124,58,237,0.6), transparent 50%, rgba(168,85,247,0.3));
      -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
      mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
      -webkit-mask-composite: xor;
      mask-composite: exclude;
      padding: 1px;
      pointer-events: none;
    }
    .zip-stripe {
      width: 90px;
      height: 12px;
      border-radius: 4px;
      background: linear-gradient(90deg, var(--violet), var(--softv));
      opacity: 0.7;
    }
    .zip-stripe:nth-child(2) { width: 65px; opacity: 0.4; }
    .zip-stripe:nth-child(3) { width: 50px; opacity: 0.25; }

    @keyframes floatZip {
      0%, 100% { transform: translateY(0px) rotate(-2deg); }
      50%       { transform: translateY(-16px) rotate(2deg); }
    }

    .zip-icon-wrap {
      width: 80px; height: 80px;
      background: linear-gradient(135deg, var(--violet), var(--softv));
      border-radius: 16px;
      display: flex; align-items: center; justify-content: center;
      font-size: 36px;
    }

    .zip-badge {
      position: absolute;
      top: -12px; right: -12px;
      background: var(--amber);
      color: #0A0A0F;
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 11px;
      padding: 4px 10px;
      border-radius: 20px;
      letter-spacing: 0.5px;
    }

    /* ── Template cards ── */
    .template-card {
      background: var(--card);
      border: 1px solid rgba(255,255,255,0.06);
      border-radius: 16px;
      overflow: hidden;
      transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
    }
    .template-card:hover {
      transform: translateY(-6px);
      border-color: rgba(124, 58, 237, 0.5);
      box-shadow: 0 20px 60px rgba(124, 58, 237, 0.2);
    }

    .card-thumb {
      height: 180px;
      position: relative;
      overflow: hidden;
    }

    /* Fake browser chrome for template previews */
    .browser-chrome {
      background: #1A1625;
      border-bottom: 1px solid rgba(255,255,255,0.06);
      padding: 8px 12px;
      display: flex;
      gap: 6px;
      align-items: center;
    }
    .dot { width: 8px; height: 8px; border-radius: 50%; }
    .dot-r { background: #FF5F57; }
    .dot-y { background: #FEBC2E; }
    .dot-g { background: #28C840; }

    .preview-body {
      height: 148px;
      padding: 12px;
      display: flex;
      flex-direction: column;
      gap: 6px;
      position: relative;
      overflow: hidden;
    }

    /* Mini template layouts inside cards */
    .mini-bar  { height: 6px; border-radius: 3px; background: rgba(255,255,255,0.12); }
    .mini-bar.accent { background: linear-gradient(90deg, var(--violet), var(--softv)); }
    .mini-box  { border-radius: 4px; background: rgba(255,255,255,0.06); }
    .mini-avatar { width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(135deg, var(--violet), var(--softv)); flex-shrink: 0; }

    /* Badge */
    .badge-free {
      background: rgba(34,197,94,0.15);
      color: #4ADE80;
      border: 1px solid rgba(34,197,94,0.3);
    }
    .badge-premium {
      background: rgba(250,204,21,0.12);
      color: var(--amber);
      border: 1px solid rgba(250,204,21,0.3);
    }
    .badge-cat {
      background: rgba(124,58,237,0.15);
      color: #C4B5FD;
      border: 1px solid rgba(124,58,237,0.25);
    }

    /* ── Filter tabs ── */
    .filter-tab {
      padding: 8px 20px;
      border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.1);
      color: var(--muted);
      font-family: 'Syne', sans-serif;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.2s ease;
      background: transparent;
    }
    .filter-tab:hover, .filter-tab.active {
      background: var(--violet);
      border-color: var(--violet);
      color: white;
    }

    /* ── CTA Button ── */
    .btn-primary {
      background: linear-gradient(135deg, var(--violet), var(--softv));
      color: white;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      padding: 14px 32px;
      border-radius: 10px;
      border: none;
      cursor: pointer;
      transition: opacity 0.2s, transform 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .btn-primary:hover { opacity: 0.9; transform: translateY(-2px); }

    .btn-outline {
      background: transparent;
      color: var(--ghost);
      font-family: 'Syne', sans-serif;
      font-weight: 600;
      padding: 14px 32px;
      border-radius: 10px;
      border: 1px solid rgba(255,255,255,0.2);
      cursor: pointer;
      transition: border-color 0.2s, transform 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .btn-outline:hover { border-color: var(--violet); transform: translateY(-2px); }

    /* ── Download CTA on card ── */
    .card-btn {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 14px;
      cursor: pointer;
      border: none;
      transition: all 0.2s;
    }
    .card-btn-free {
      background: rgba(124,58,237,0.15);
      color: #C4B5FD;
      border: 1px solid rgba(124,58,237,0.3);
    }
    .card-btn-free:hover { background: var(--violet); color: white; }
    .card-btn-premium {
      background: linear-gradient(135deg, #78350F, #92400E);
      color: var(--amber);
      border: 1px solid rgba(250,204,21,0.3);
    }
    .card-btn-premium:hover { background: linear-gradient(135deg, #92400E, #B45309); }

    /* ── Steps ── */
    .step-line {
      position: absolute;
      top: 28px; left: 50%;
      width: calc(100% - 60px);
      height: 1px;
      background: linear-gradient(90deg, var(--violet), rgba(124,58,237,0.1));
      transform: translateX(-50%);
    }
    .step-num {
      width: 56px; height: 56px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--violet), var(--softv));
      display: flex; align-items: center; justify-content: center;
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 20px;
      color: white;
      position: relative;
      z-index: 1;
    }

    /* ── Stat counter ── */
    .stat-num {
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 40px;
      background: linear-gradient(135deg, #fff, #C4B5FD);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* ── Testimonial ── */
    .testi-card {
      background: var(--card);
      border: 1px solid rgba(255,255,255,0.06);
      border-radius: 16px;
      padding: 28px;
      transition: border-color 0.3s;
    }
    .testi-card:hover { border-color: rgba(124,58,237,0.3); }

    /* ── Separator line ── */
    .sep { border: none; border-top: 1px solid rgba(255,255,255,0.06); }

    /* ── Scroll reveal ── */
    .reveal { opacity: 0; transform: translateY(30px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal.visible { opacity: 1; transform: none; }

    /* ── Stagger children ── */
    .stagger > *:nth-child(1) { transition-delay: 0.05s; }
    .stagger > *:nth-child(2) { transition-delay: 0.15s; }
    .stagger > *:nth-child(3) { transition-delay: 0.25s; }
    .stagger > *:nth-child(4) { transition-delay: 0.35s; }
    .stagger > *:nth-child(5) { transition-delay: 0.45s; }
    .stagger > *:nth-child(6) { transition-delay: 0.55s; }

    /* ── Pulse dot ── */
    .pulse-dot {
      width: 10px; height: 10px;
      border-radius: 50%;
      background: #4ADE80;
      box-shadow: 0 0 0 0 rgba(74,222,128,0.4);
      animation: pulse 2s ease-in-out infinite;
    }
    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(74,222,128,0.4); }
      70% { box-shadow: 0 0 0 8px rgba(74,222,128,0); }
      100% { box-shadow: 0 0 0 0 rgba(74,222,128,0); }
    }

    /* ── Ticker ── */
    .ticker-wrap { overflow: hidden; }
    .ticker-track {
      display: flex;
      gap: 40px;
      animation: ticker 20s linear infinite;
      width: max-content;
    }
    @keyframes ticker {
      0%   { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    .ticker-item {
      display: flex; align-items: center; gap: 8px;
      white-space: nowrap;
      font-family: 'Syne', sans-serif;
      font-size: 13px;
      color: var(--muted);
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    /* ── Hidden template items for filter ── */
    .tmpl-item { transition: opacity 0.3s, transform 0.3s; }
    .tmpl-item.hidden-item { opacity: 0; pointer-events: none; display: none; }

    /* ── Footer gradient ── */
    .footer-grad {
      background: linear-gradient(180deg, transparent 0%, rgba(124,58,237,0.05) 100%);
    }

    @media (prefers-reduced-motion: reduce) {
      .reveal, .tmpl-item, .template-card, .btn-primary, .btn-outline { transition: none !important; }
      .zip-card { animation: none !important; }
      .ticker-track { animation: none !important; }
    }
  </style>
</head>
<body>

<!-- ═══════════════════════════════════════════
     NAVBAR
════════════════════════════════════════════ -->
<nav class="nav-blur sticky top-0 z-50">
  <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
    <!-- Logo -->
    <a href="#" class="font-display font-extrabold text-xl tracking-tight flex items-center gap-2">
      <span class="inline-block w-7 h-7 rounded-lg" style="background: linear-gradient(135deg, #7C3AED, #A855F7)"></span>
      Porto<span class="grad-text">Vibe</span>
    </a>

    <!-- Nav links (desktop) -->
    <div class="hidden md:flex items-center gap-8">
      <a href="#templates" class="text-sm font-medium" style="color: var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">Template</a>
      <a href="#cara-kerja" class="text-sm font-medium" style="color: var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">Cara Kerja</a>
      <a href="#harga" class="text-sm font-medium" style="color: var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">Harga</a>
    </div>

    <!-- CTA -->
    <div class="flex items-center gap-3">
      <a href="{{ route('login') }}" class="hidden md:inline text-sm font-semibold" style="color: var(--muted);">Masuk</a>
      <a href="{{ route('register') }}" class="btn-primary text-sm py-2 px-5">
        Daftar Gratis
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
  </div>
</nav>


<!-- ═══════════════════════════════════════════
     HERO
════════════════════════════════════════════ -->
<section class="relative overflow-hidden pt-20 pb-28 px-6">
  <!-- Ambient orbs -->
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>

  <div class="max-w-6xl mx-auto relative z-10">
    <div class="grid md:grid-cols-2 gap-16 items-center">

      <!-- Left: copy -->
      <div>
        <!-- Pill badge -->
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full mb-8" style="background: rgba(124,58,237,0.12); border: 1px solid rgba(124,58,237,0.3);">
          <div class="pulse-dot"></div>
          <span class="text-xs font-semibold" style="color:#C4B5FD;">80+ Template Tersedia Sekarang</span>
        </div>

        <h1 class="font-display font-extrabold text-5xl md:text-6xl leading-[1.05] tracking-tight mb-6">
          Portfolio<br />
          <span class="grad-text">Keren</span> dalam<br />
          Satu Klik ZIP
        </h1>

        <p class="text-lg mb-10 leading-relaxed max-w-md" style="color: var(--muted);">
          Download template portfolio siap pakai berformat <strong style="color: var(--ghost);">.zip</strong> — tinggal ekstrak, isi datamu, dan publish. Tersedia versi <span style="color:#4ADE80;">gratis</span> maupun <span style="color: var(--amber);">premium</span>.
        </p>

        <div class="flex flex-wrap gap-4">
          <a href="#templates" class="btn-primary">
            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
            Jelajahi Template
          </a>
          <a href="#cara-kerja" class="btn-outline">
            Cara Kerja
          </a>
        </div>

        <!-- Trust bar -->
        <div class="flex flex-wrap items-center gap-6 mt-12 pt-8" style="border-top: 1px solid rgba(255,255,255,0.07);">
          <div class="flex -space-x-2">
            <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold" style="border-color: var(--void); background: linear-gradient(135deg, #7C3AED, #60A5FA)">R</div>
            <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold" style="border-color: var(--void); background: linear-gradient(135deg, #A855F7, #EC4899)">D</div>
            <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold" style="border-color: var(--void); background: linear-gradient(135deg, #F59E0B, #EF4444)">A</div>
            <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold" style="border-color: var(--void); background: linear-gradient(135deg, #10B981, #3B82F6)">S</div>
            <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs" style="border-color: var(--void); background: var(--plum); color: var(--muted)">+</div>
          </div>
          <p class="text-sm" style="color: var(--muted);">
            Dipakai oleh <strong style="color: var(--ghost);">3.200+</strong> developer & desainer Indonesia
          </p>
        </div>
      </div>

      <!-- Right: ZIP hero illustration -->
      <div class="flex items-center justify-center">
        <div class="relative">
          <!-- Glow ring -->
          <div class="absolute inset-0 rounded-full" style="filter: blur(60px); background: radial-gradient(circle, rgba(124,58,237,0.5) 0%, transparent 70%); width: 300px; height: 300px; margin: auto; top: 50%; left: 50%; transform: translate(-50%,-50%);"></div>

          <!-- Main ZIP card -->
          <div class="zip-card glow-violet" style="position: relative; z-index: 1;">
            <div class="zip-badge">⚡ SIAP PAKAI</div>
            <div class="zip-icon-wrap">📦</div>
            <div class="text-center px-6">
              <div class="font-display font-bold text-base mb-1" style="color: var(--ghost);">developer-dark.zip</div>
              <div class="text-xs" style="color: var(--muted);">HTML · CSS · JS · README</div>
            </div>
            <div class="flex flex-col items-center gap-2 w-full px-6">
              <div class="zip-stripe"></div>
              <div class="zip-stripe"></div>
              <div class="zip-stripe"></div>
            </div>
            <div class="w-full px-6">
              <div class="card-btn card-btn-free text-center">⬇ Download Gratis</div>
            </div>
          </div>

          <!-- Floating mini cards -->
          <div class="absolute -left-16 top-8 p-3 rounded-xl text-xs font-semibold" style="background: var(--card); border: 1px solid rgba(124,58,237,0.3); color: #4ADE80;">
            ✓ Free Forever
          </div>
          <div class="absolute -right-14 bottom-16 p-3 rounded-xl text-xs font-semibold" style="background: var(--card); border: 1px solid rgba(250,204,21,0.3); color: var(--amber);">
            ⭐ Premium
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════════
     TICKER
════════════════════════════════════════════ -->
<div class="py-5" style="border-top: 1px solid rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.05);">
  <div class="ticker-wrap">
    <div class="ticker-track">
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> HTML & CSS</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Tailwind CSS</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> React Template</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Vue.js</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Laravel Blade</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Next.js</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Dark Mode</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Responsive</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> SEO Ready</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Format ZIP</span>
      <!-- duplicate for seamless loop -->
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> HTML & CSS</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Tailwind CSS</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> React Template</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Vue.js</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Laravel Blade</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Next.js</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Dark Mode</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Responsive</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> SEO Ready</span>
      <span class="ticker-item"><span style="color:var(--violet)">⬡</span> Format ZIP</span>
    </div>
  </div>
</div>


<!-- ═══════════════════════════════════════════
     STATS
════════════════════════════════════════════ -->
<section class="py-20 px-6 reveal">
  <div class="max-w-5xl mx-auto">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 stagger">
      <div class="text-center reveal">
        <div class="stat-num">80+</div>
        <div class="text-sm mt-1" style="color: var(--muted);">Template Tersedia</div>
      </div>
      <div class="text-center reveal">
        <div class="stat-num">3.2K</div>
        <div class="text-sm mt-1" style="color: var(--muted);">Pengguna Aktif</div>
      </div>
      <div class="text-center reveal">
        <div class="stat-num">12K+</div>
        <div class="text-sm mt-1" style="color: var(--muted);">Total Download</div>
      </div>
      <div class="text-center reveal">
        <div class="stat-num">100%</div>
        <div class="text-sm mt-1" style="color: var(--muted);">Format ZIP Siap Pakai</div>
      </div>
    </div>
  </div>
</section>

<hr class="sep max-w-6xl mx-auto" />


<!-- ═══════════════════════════════════════════
     TEMPLATE GRID
════════════════════════════════════════════ -->
<section id="templates" class="py-20 px-6">
  <div class="max-w-6xl mx-auto">

    <!-- Heading -->
    <div class="text-center mb-12 reveal">
      <div class="inline-block text-xs font-bold tracking-widest uppercase mb-4 px-3 py-1 rounded-full" style="background: rgba(124,58,237,0.12); color: #C4B5FD; border: 1px solid rgba(124,58,237,0.25);">Template</div>
      <h2 class="font-display font-extrabold text-4xl md:text-5xl mb-4">
        Pilih Template<br /><span class="grad-text">Favoritmu</span>
      </h2>
      <p class="text-lg max-w-lg mx-auto" style="color: var(--muted);">Tersedia template gratis & premium untuk berbagai profesi dan gaya visual.</p>
    </div>

    <!-- Filter tabs -->
    <div class="flex flex-wrap justify-center gap-3 mb-12 reveal">
      <button class="filter-tab active" onclick="filterTemplates('all', this)">Semua</button>
      <button class="filter-tab" onclick="filterTemplates('free', this)">Gratis</button>
      <button class="filter-tab" onclick="filterTemplates('premium', this)">Premium</button>
      <button class="filter-tab" onclick="filterTemplates('developer', this)">Developer</button>
      <button class="filter-tab" onclick="filterTemplates('designer', this)">Designer</button>
      <button class="filter-tab" onclick="filterTemplates('photographer', this)">Fotografer</button>
    </div>

    <!-- Grid -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 stagger" id="template-grid">

      <!-- Card 1 — Dev Dark (Free) -->
      <div class="template-card tmpl-item reveal" data-type="free" data-cat="developer">
        <div class="card-thumb">
          <div class="browser-chrome">
            <div class="dot dot-r"></div><div class="dot dot-y"></div><div class="dot dot-g"></div>
          </div>
          <div class="preview-body" style="background: #0D1117;">
            <div class="flex items-center gap-2 mb-2"><div class="mini-avatar"></div><div class="flex-1"><div class="mini-bar accent" style="width:60%;"></div></div></div>
            <div class="mini-bar" style="width:80%;"></div>
            <div class="mini-bar" style="width:60%;"></div>
            <div class="flex gap-2 mt-2">
              <div class="mini-box" style="flex:1; height:40px;"></div>
              <div class="mini-box" style="flex:1; height:40px;"></div>
            </div>
            <div class="mini-bar" style="width:45%;"></div>
          </div>
        </div>
        <div class="p-5">
          <div class="flex items-start justify-between mb-3">
            <div>
              <h3 class="font-display font-bold text-base mb-1">Developer Dark</h3>
              <div class="flex gap-2">
                <span class="badge-free text-xs px-2 py-0.5 rounded-full font-semibold">✓ Gratis</span>
                <span class="badge-cat text-xs px-2 py-0.5 rounded-full font-semibold">Developer</span>
              </div>
            </div>
            <span class="text-xs" style="color:var(--muted);">HTML/CSS</span>
          </div>
          <p class="text-xs mb-4" style="color:var(--muted);">Dark mode dengan aksen neon, cocok untuk developer backend/frontend.</p>
          <button class="card-btn card-btn-free" onclick="downloadTemplate(this, 'developer-dark.zip')">⬇ Download ZIP</button>
        </div>
      </div>

      <!-- Card 2 — Creative Studio (Premium) -->
      <div class="template-card tmpl-item reveal" data-type="premium" data-cat="designer">
        <div class="card-thumb">
          <div class="browser-chrome">
            <div class="dot dot-r"></div><div class="dot dot-y"></div><div class="dot dot-g"></div>
          </div>
          <div class="preview-body" style="background: #FFF8F0;">
            <div class="mini-bar accent" style="width:55%; height:10px; border-radius:5px;"></div>
            <div class="flex gap-2 mt-1">
              <div class="mini-box" style="width:50px; height:50px; background: linear-gradient(135deg,#F59E0B,#EF4444); border-radius:8px;"></div>
              <div class="flex-1 flex flex-col gap-1 justify-center">
                <div class="mini-bar" style="width:80%; background: rgba(0,0,0,0.1);"></div>
                <div class="mini-bar" style="width:55%; background: rgba(0,0,0,0.07);"></div>
              </div>
            </div>
            <div class="mini-bar" style="width:100%; background: rgba(0,0,0,0.06);"></div>
            <div class="mini-bar" style="width:70%; background: rgba(0,0,0,0.06);"></div>
          </div>
        </div>
        <div class="p-5">
          <div class="flex items-start justify-between mb-3">
            <div>
              <h3 class="font-display font-bold text-base mb-1">Creative Studio</h3>
              <div class="flex gap-2">
                <span class="badge-premium text-xs px-2 py-0.5 rounded-full font-semibold">⭐ Premium</span>
                <span class="badge-cat text-xs px-2 py-0.5 rounded-full font-semibold">Designer</span>
              </div>
            </div>
            <span class="text-sm font-bold" style="color: var(--amber);">Rp 49K</span>
          </div>
          <p class="text-xs mb-4" style="color:var(--muted);">Estetika editorial warm dengan layout asimetris untuk visual desainer.</p>
          <button class="card-btn card-btn-premium" onclick="buyTemplate('creative-studio.zip', 49000)">🔓 Beli & Download</button>
        </div>
      </div>

      <!-- Card 3 — Lens (Fotografer, Premium) -->
      <div class="template-card tmpl-item reveal" data-type="premium" data-cat="photographer">
        <div class="card-thumb">
          <div class="browser-chrome">
            <div class="dot dot-r"></div><div class="dot dot-y"></div><div class="dot dot-g"></div>
          </div>
          <div class="preview-body" style="background: #111; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 4px;">
            <div style="border-radius:4px; background: linear-gradient(135deg, #374151,#1F2937); height:45px;"></div>
            <div style="border-radius:4px; background: linear-gradient(135deg, #4B5563,#374151); height:45px; grid-row: span 2;"></div>
            <div style="border-radius:4px; background: linear-gradient(135deg, #1F2937,#111827); height:45px;"></div>
            <div style="border-radius:4px; background: linear-gradient(135deg, #374151,#4B5563); height:45px;"></div>
            <div style="border-radius:4px; background: linear-gradient(135deg, #6B7280,#374151); height:45px;"></div>
            <div style="border-radius:4px; background: linear-gradient(135deg, #111827,#1F2937); height:45px; grid-column: span 2;"></div>
          </div>
        </div>
        <div class="p-5">
          <div class="flex items-start justify-between mb-3">
            <div>
              <h3 class="font-display font-bold text-base mb-1">Lens Gallery</h3>
              <div class="flex gap-2">
                <span class="badge-premium text-xs px-2 py-0.5 rounded-full font-semibold">⭐ Premium</span>
                <span class="badge-cat text-xs px-2 py-0.5 rounded-full font-semibold">Fotografer</span>
              </div>
            </div>
            <span class="text-sm font-bold" style="color: var(--amber);">Rp 69K</span>
          </div>
          <p class="text-xs mb-4" style="color:var(--muted);">Masonry grid elegan untuk fotografer, dengan lightbox dan lazy load.</p>
          <button class="card-btn card-btn-premium" onclick="buyTemplate('lens-gallery.zip', 69000)">🔓 Beli & Download</button>
        </div>
      </div>

      <!-- Card 4 — Minimal CV (Free) -->
      <div class="template-card tmpl-item reveal" data-type="free" data-cat="developer">
        <div class="card-thumb">
          <div class="browser-chrome">
            <div class="dot dot-r"></div><div class="dot dot-y"></div><div class="dot dot-g"></div>
          </div>
          <div class="preview-body" style="background: #FAFAFA;">
            <div style="height:20px; border-left: 3px solid #7C3AED; padding-left:8px; display:flex; align-items:center;">
              <div class="mini-bar" style="width:60%; background: rgba(0,0,0,0.15); height:5px;"></div>
            </div>
            <div class="mini-bar" style="width:85%; background: rgba(0,0,0,0.08);"></div>
            <div class="mini-bar" style="width:70%; background: rgba(0,0,0,0.08);"></div>
            <div style="display: flex; gap:4px; margin-top:4px;">
              <div style="background: rgba(124,58,237,0.1); border-radius:3px; padding:2px 6px; font-size:9px; color:#7C3AED;">React</div>
              <div style="background: rgba(124,58,237,0.1); border-radius:3px; padding:2px 6px; font-size:9px; color:#7C3AED;">Laravel</div>
              <div style="background: rgba(124,58,237,0.1); border-radius:3px; padding:2px 6px; font-size:9px; color:#7C3AED;">MySQL</div>
            </div>
            <div class="mini-bar" style="width:50%; background: rgba(0,0,0,0.06); margin-top:4px;"></div>
          </div>
        </div>
        <div class="p-5">
          <div class="flex items-start justify-between mb-3">
            <div>
              <h3 class="font-display font-bold text-base mb-1">Minimal CV</h3>
              <div class="flex gap-2">
                <span class="badge-free text-xs px-2 py-0.5 rounded-full font-semibold">✓ Gratis</span>
                <span class="badge-cat text-xs px-2 py-0.5 rounded-full font-semibold">Developer</span>
              </div>
            </div>
            <span class="text-xs" style="color:var(--muted);">Tailwind</span>
          </div>
          <p class="text-xs mb-4" style="color:var(--muted);">Layout bersih ala resume digital dengan skill tags dan timeline.</p>
          <button class="card-btn card-btn-free" onclick="downloadTemplate(this, 'minimal-cv.zip')">⬇ Download ZIP</button>
        </div>
      </div>

      <!-- Card 5 — Neon Freelancer (Premium) -->
      <div class="template-card tmpl-item reveal" data-type="premium" data-cat="designer">
        <div class="card-thumb">
          <div class="browser-chrome">
            <div class="dot dot-r"></div><div class="dot dot-y"></div><div class="dot dot-g"></div>
          </div>
          <div class="preview-body" style="background: #050510;">
            <div class="mini-bar accent" style="width:75%; height:8px;"></div>
            <div class="mini-bar" style="width:50%; background: rgba(168,85,247,0.3);"></div>
            <div style="display:flex; gap:6px; margin-top:6px;">
              <div style="flex:1; height:55px; border-radius:8px; border: 1px solid rgba(168,85,247,0.4); box-shadow: 0 0 12px rgba(124,58,237,0.3);"></div>
              <div style="flex:1; height:55px; border-radius:8px; border: 1px solid rgba(168,85,247,0.2);"></div>
            </div>
          </div>
        </div>
        <div class="p-5">
          <div class="flex items-start justify-between mb-3">
            <div>
              <h3 class="font-display font-bold text-base mb-1">Neon Freelancer</h3>
              <div class="flex gap-2">
                <span class="badge-premium text-xs px-2 py-0.5 rounded-full font-semibold">⭐ Premium</span>
                <span class="badge-cat text-xs px-2 py-0.5 rounded-full font-semibold">Designer</span>
              </div>
            </div>
            <span class="text-sm font-bold" style="color: var(--amber);">Rp 89K</span>
          </div>
          <p class="text-xs mb-4" style="color:var(--muted);">Cyberpunk neon dengan animasi glitch untuk freelancer kreatif.</p>
          <button class="card-btn card-btn-premium" onclick="buyTemplate('neon-freelancer.zip', 89000)">🔓 Beli & Download</button>
        </div>
      </div>

      <!-- Card 6 — Foto Putih (Free, Fotografer) -->
      <div class="template-card tmpl-item reveal" data-type="free" data-cat="photographer">
        <div class="card-thumb">
          <div class="browser-chrome">
            <div class="dot dot-r"></div><div class="dot dot-y"></div><div class="dot dot-g"></div>
          </div>
          <div class="preview-body" style="background: #FFFFFF; display:flex; flex-direction:column; gap:5px;">
            <div style="height:60px; border-radius:6px; background: linear-gradient(135deg, #E5E7EB, #D1D5DB);"></div>
            <div style="display:flex; gap:4px;">
              <div style="height:30px; flex:1; border-radius:4px; background: #F3F4F6;"></div>
              <div style="height:30px; flex:1; border-radius:4px; background: #E5E7EB;"></div>
              <div style="height:30px; flex:1; border-radius:4px; background: #F3F4F6;"></div>
            </div>
          </div>
        </div>
        <div class="p-5">
          <div class="flex items-start justify-between mb-3">
            <div>
              <h3 class="font-display font-bold text-base mb-1">Clean Shot</h3>
              <div class="flex gap-2">
                <span class="badge-free text-xs px-2 py-0.5 rounded-full font-semibold">✓ Gratis</span>
                <span class="badge-cat text-xs px-2 py-0.5 rounded-full font-semibold">Fotografer</span>
              </div>
            </div>
            <span class="text-xs" style="color:var(--muted);">HTML/CSS</span>
          </div>
          <p class="text-xs mb-4" style="color:var(--muted);">White space minimalis untuk fotografer yang ingin karya tampil dominan.</p>
          <button class="card-btn card-btn-free" onclick="downloadTemplate(this, 'clean-shot.zip')">⬇ Download ZIP</button>
        </div>
      </div>

    </div><!-- /grid -->

    <!-- Load more -->
    <div class="text-center mt-12 reveal">
      <button class="btn-outline">
        Lihat Semua Template
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </button>
    </div>

  </div>
</section>


<!-- ═══════════════════════════════════════════
     CARA KERJA
════════════════════════════════════════════ -->
<section id="cara-kerja" class="py-20 px-6" style="background: linear-gradient(180deg, transparent 0%, rgba(124,58,237,0.04) 50%, transparent 100%);">
  <div class="max-w-5xl mx-auto">

    <div class="text-center mb-16 reveal">
      <div class="inline-block text-xs font-bold tracking-widest uppercase mb-4 px-3 py-1 rounded-full" style="background: rgba(124,58,237,0.12); color: #C4B5FD; border: 1px solid rgba(124,58,237,0.25);">Cara Kerja</div>
      <h2 class="font-display font-extrabold text-4xl md:text-5xl">
        Dari ZIP ke<br /><span class="grad-text">Portfolio Live</span>
      </h2>
    </div>

    <div class="grid md:grid-cols-4 gap-6 stagger">
      <div class="text-center reveal">
        <div class="step-num mx-auto mb-5">1</div>
        <div class="text-2xl mb-3">🔍</div>
        <h3 class="font-display font-bold text-base mb-2">Pilih Template</h3>
        <p class="text-sm" style="color:var(--muted);">Browse koleksi dan temukan template yang cocok dengan profesimu.</p>
      </div>
      <div class="text-center reveal">
        <div class="step-num mx-auto mb-5">2</div>
        <div class="text-2xl mb-3">⬇</div>
        <h3 class="font-display font-bold text-base mb-2">Download ZIP</h3>
        <p class="text-sm" style="color:var(--muted);">Gratis langsung download. Premium cukup sekali bayar, ZIP langsung tersedia.</p>
      </div>
      <div class="text-center reveal">
        <div class="step-num mx-auto mb-5">3</div>
        <div class="text-2xl mb-3">✏️</div>
        <h3 class="font-display font-bold text-base mb-2">Edit & Isi Data</h3>
        <p class="text-sm" style="color:var(--muted);">Buka di VS Code, ganti nama/foto/project sesuai profilmu. README tersedia.</p>
      </div>
      <div class="text-center reveal">
        <div class="step-num mx-auto mb-5">4</div>
        <div class="text-2xl mb-3">🚀</div>
        <h3 class="font-display font-bold text-base mb-2">Publish!</h3>
        <p class="text-sm" style="color:var(--muted);">Upload ke GitHub Pages, Netlify, atau Vercel. Portfolio langsung online.</p>
      </div>
    </div>

  </div>
</section>


<!-- ═══════════════════════════════════════════
     PRICING
════════════════════════════════════════════ -->
<section id="harga" class="py-20 px-6">
  <div class="max-w-4xl mx-auto">

    <div class="text-center mb-14 reveal">
      <div class="inline-block text-xs font-bold tracking-widest uppercase mb-4 px-3 py-1 rounded-full" style="background: rgba(124,58,237,0.12); color: #C4B5FD; border: 1px solid rgba(124,58,237,0.25);">Harga</div>
      <h2 class="font-display font-extrabold text-4xl md:text-5xl">
        Mulai <span class="grad-text">Gratis</span>,<br />Upgrade Saat Butuh
      </h2>
    </div>

    <div class="grid md:grid-cols-2 gap-6 stagger">

      <!-- Free -->
      <div class="reveal" style="background: var(--card); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px; padding: 36px;">
        <div class="badge-free inline-block text-xs px-3 py-1 rounded-full font-bold mb-6">GRATIS</div>
        <div class="font-display font-extrabold text-5xl mb-1">Rp 0</div>
        <div class="text-sm mb-8" style="color:var(--muted);">Untuk selamanya</div>
        <ul class="space-y-3 mb-8">
          <li class="flex items-center gap-3 text-sm"><span style="color:#4ADE80;">✓</span> Akses semua template gratis</li>
          <li class="flex items-center gap-3 text-sm"><span style="color:#4ADE80;">✓</span> Download format ZIP</li>
          <li class="flex items-center gap-3 text-sm"><span style="color:#4ADE80;">✓</span> Update template gratis</li>
          <li class="flex items-center gap-3 text-sm"><span style="color:#4ADE80;">✓</span> README & dokumentasi</li>
          <li class="flex items-center gap-3 text-sm" style="color:var(--muted);"><span>✗</span> Template premium</li>
          <li class="flex items-center gap-3 text-sm" style="color:var(--muted);"><span>✗</span> Prioritas support</li>
        </ul>
        <button class="btn-outline w-full justify-center">Mulai Gratis</button>
      </div>

      <!-- Premium -->
      <div class="reveal" style="background: linear-gradient(160deg, #1E1535 0%, #160F2E 100%); border: 1px solid rgba(124,58,237,0.45); border-radius: 20px; padding: 36px; position: relative; overflow: hidden;">
        <!-- corner glow -->
        <div style="position:absolute; top:-30px; right:-30px; width:120px; height:120px; border-radius:50%; background:radial-gradient(circle, rgba(124,58,237,0.5), transparent 70%); filter:blur(30px); pointer-events:none;"></div>

        <div class="badge-premium inline-block text-xs px-3 py-1 rounded-full font-bold mb-6">⭐ PREMIUM</div>
        <div class="font-display font-extrabold text-5xl mb-1 grad-text">Per Template</div>
        <div class="text-sm mb-8" style="color:var(--muted);">Mulai dari Rp 49.000 / template</div>
        <ul class="space-y-3 mb-8">
          <li class="flex items-center gap-3 text-sm"><span style="color:#A855F7;">✓</span> Semua template gratis</li>
          <li class="flex items-center gap-3 text-sm"><span style="color:#A855F7;">✓</span> Template premium eksklusif</li>
          <li class="flex items-center gap-3 text-sm"><span style="color:#A855F7;">✓</span> Bayar sekali, milik selamanya</li>
          <li class="flex items-center gap-3 text-sm"><span style="color:#A855F7;">✓</span> Update gratis seumur hidup</li>
          <li class="flex items-center gap-3 text-sm"><span style="color:#A855F7;">✓</span> Lisensi komersial</li>
          <li class="flex items-center gap-3 text-sm"><span style="color:#A855F7;">✓</span> Prioritas support via Discord</li>
        </ul>
        <button class="btn-primary w-full justify-center">Lihat Template Premium</button>
      </div>

    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════════
     TESTIMONIALS
════════════════════════════════════════════ -->
<section class="py-20 px-6">
  <div class="max-w-6xl mx-auto">

    <div class="text-center mb-14 reveal">
      <h2 class="font-display font-extrabold text-4xl md:text-5xl">
        Kata Mereka yang<br /><span class="grad-text">Sudah Pakai</span>
      </h2>
    </div>

    <div class="grid md:grid-cols-3 gap-6 stagger">

      <div class="testi-card reveal">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm" style="background: linear-gradient(135deg, #7C3AED, #60A5FA);">RA</div>
          <div>
            <div class="font-semibold text-sm">Rizky Aditya</div>
            <div class="text-xs" style="color:var(--muted);">Frontend Developer · Surabaya</div>
          </div>
        </div>
        <div class="text-amber-400 text-sm mb-3">★★★★★</div>
        <p class="text-sm leading-relaxed" style="color:var(--muted);">"Langsung download ZIP, edit nama sama project, 30 menit sudah online di Netlify. Gila banget efisiennya. Template developer dark yang gratis pun kualitasnya kayak template bayar."</p>
      </div>

      <div class="testi-card reveal">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm" style="background: linear-gradient(135deg, #EC4899, #F59E0B);">DS</div>
          <div>
            <div class="font-semibold text-sm">Dinda Safira</div>
            <div class="text-xs" style="color:var(--muted);">UI/UX Designer · Jakarta</div>
          </div>
        </div>
        <div class="text-amber-400 text-sm mb-3">★★★★★</div>
        <p class="text-sm leading-relaxed" style="color:var(--muted);">"Creative Studio yang premium beneran worth it. Layoutnya unik, nggak pasaran. Klien langsung tanya 'website kamu bagus banget pakai apa?' — nggak nyangka cuma dari template ZIP."</p>
      </div>

      <div class="testi-card reveal">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm" style="background: linear-gradient(135deg, #10B981, #3B82F6);">MP</div>
          <div>
            <div class="font-semibold text-sm">Muhammad Pasha</div>
            <div class="text-xs" style="color:var(--muted);">Fotografer Freelance · Yogyakarta</div>
          </div>
        </div>
        <div class="text-amber-400 text-sm mb-3">★★★★☆</div>
        <p class="text-sm leading-relaxed" style="color:var(--muted);">"Lens Gallery cocok banget buat portofolio foto. Masonry grid-nya elegan. Sebelumnya pakai template gratisan yang berantakan, ini beda banget. Rp 69K sangat reasonable."</p>
      </div>

    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════════
     FINAL CTA
════════════════════════════════════════════ -->
<section class="py-24 px-6 relative overflow-hidden">
  <div class="absolute inset-0" style="background: radial-gradient(ellipse at center, rgba(124,58,237,0.15) 0%, transparent 70%); pointer-events:none;"></div>
  <div class="max-w-3xl mx-auto text-center relative z-10 reveal">
    <div class="text-6xl mb-6">📦</div>
    <h2 class="font-display font-extrabold text-4xl md:text-6xl leading-tight mb-6">
      Portfolio-mu<br /><span class="grad-text">Dimulai dari ZIP</span>
    </h2>
    <p class="text-lg mb-10" style="color:var(--muted);">Jangan tunda lagi. Download template gratis sekarang dan portfolio-mu bisa online hari ini.</p>
    <div class="flex flex-wrap gap-4 justify-center">
      <a href="#templates" class="btn-primary text-base px-8 py-4">
        ⬇ Download Gratis Sekarang
      </a>
      <a href="#harga" class="btn-outline text-base px-8 py-4">
        Lihat Harga Premium
      </a>
    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════════
     FOOTER
════════════════════════════════════════════ -->
<footer class="footer-grad pt-16 pb-8 px-6" style="border-top: 1px solid rgba(255,255,255,0.06);">
  <div class="max-w-6xl mx-auto">
    <div class="grid md:grid-cols-4 gap-10 mb-12">

      <!-- Brand -->
      <div class="md:col-span-2">
        <a href="#" class="font-display font-extrabold text-2xl tracking-tight flex items-center gap-2 mb-4">
          <span class="inline-block w-8 h-8 rounded-lg" style="background: linear-gradient(135deg, #7C3AED, #A855F7)"></span>
          Porto<span class="grad-text">Vibe</span>
        </a>
        <p class="text-sm leading-relaxed max-w-xs mb-4" style="color:var(--muted);">Marketplace template portfolio berformat ZIP. Tinggal download, edit, dan publish.</p>
        <div class="flex gap-3">
          <a href="#" class="w-9 h-9 rounded-lg flex items-center justify-center text-sm transition-colors" style="background: rgba(255,255,255,0.05); color:var(--muted);" onmouseover="this.style.background='rgba(124,58,237,0.3)'; this.style.color='white';" onmouseout="this.style.background='rgba(255,255,255,0.05)'; this.style.color='var(--muted)';">𝕏</a>
          <a href="#" class="w-9 h-9 rounded-lg flex items-center justify-center text-sm transition-colors" style="background: rgba(255,255,255,0.05); color:var(--muted);" onmouseover="this.style.background='rgba(124,58,237,0.3)'; this.style.color='white';" onmouseout="this.style.background='rgba(255,255,255,0.05)'; this.style.color='var(--muted)';">in</a>
          <a href="#" class="w-9 h-9 rounded-lg flex items-center justify-center text-xs transition-colors" style="background: rgba(255,255,255,0.05); color:var(--muted);" onmouseover="this.style.background='rgba(124,58,237,0.3)'; this.style.color='white';" onmouseout="this.style.background='rgba(255,255,255,0.05)'; this.style.color='var(--muted)';">gh</a>
        </div>
      </div>

      <!-- Links -->
      <div>
        <h4 class="font-display font-bold text-sm mb-4">Template</h4>
        <ul class="space-y-2">
          <li><a href="#" class="text-sm transition-colors" style="color:var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">Template Gratis</a></li>
          <li><a href="#" class="text-sm transition-colors" style="color:var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">Template Premium</a></li>
          <li><a href="#" class="text-sm transition-colors" style="color:var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">Kategori Developer</a></li>
          <li><a href="#" class="text-sm transition-colors" style="color:var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">Kategori Desainer</a></li>
          <li><a href="#" class="text-sm transition-colors" style="color:var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">Kategori Fotografer</a></li>
        </ul>
      </div>

      <div>
        <h4 class="font-display font-bold text-sm mb-4">Informasi</h4>
        <ul class="space-y-2">
          <li><a href="#" class="text-sm transition-colors" style="color:var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">Cara Kerja</a></li>
          <li><a href="#" class="text-sm transition-colors" style="color:var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">FAQ</a></li>
          <li><a href="#" class="text-sm transition-colors" style="color:var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">Kebijakan Privasi</a></li>
          <li><a href="#" class="text-sm transition-colors" style="color:var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">Syarat & Ketentuan</a></li>
          <li><a href="#" class="text-sm transition-colors" style="color:var(--muted);" onmouseover="this.style.color='#F0EAFB'" onmouseout="this.style.color='var(--muted)'">Kontak</a></li>
        </ul>
      </div>

    </div>

    <hr class="sep mb-8" />

    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
      <p class="text-xs" style="color:var(--muted);">© 2025 PortoVibe. Dibuat dengan ❤️ di Indonesia.</p>
      <p class="text-xs" style="color:var(--muted);">Template berformat ZIP — siap pakai, bukan teori.</p>
    </div>
  </div>
</footer>


<!-- ═══════════════════════════════════════════
     TOAST NOTIFICATION
════════════════════════════════════════════ -->
<div id="toast" class="fixed bottom-6 right-6 z-50 px-5 py-4 rounded-xl text-sm font-semibold transition-all duration-300 opacity-0 translate-y-4 pointer-events-none" style="background: var(--card); border: 1px solid rgba(124,58,237,0.4); max-width: 280px;">
  <div id="toast-msg"></div>
</div>


<script>
  // ── Scroll reveal ───────────────────────────────────
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  // ── Filter templates ────────────────────────────────
  function filterTemplates(filter, btn) {
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');

    document.querySelectorAll('.tmpl-item').forEach(card => {
      const type = card.dataset.type;
      const cat  = card.dataset.cat;
      const show = filter === 'all'
        || filter === type
        || filter === cat;

      if (show) {
        card.classList.remove('hidden-item');
        card.style.display = '';
      } else {
        card.classList.add('hidden-item');
      }
    });
  }

  // ── Toast ───────────────────────────────────────────
  function showToast(msg) {
    const toast = document.getElementById('toast');
    document.getElementById('toast-msg').innerHTML = msg;
    toast.style.opacity = '1';
    toast.style.transform = 'translateY(0)';
    toast.style.pointerEvents = 'auto';
    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(16px)';
      toast.style.pointerEvents = 'none';
    }, 3000);
  }

  // ── Download (gratis) ───────────────────────────────
  function downloadTemplate(btn, filename) {
    const original = btn.textContent;
    btn.textContent = '⏳ Mempersiapkan...';
    btn.disabled = true;
    setTimeout(() => {
      btn.textContent = '✅ Siap!';
      showToast(`<span style="color:#4ADE80;">✓ Download dimulai</span><br/><span style="color:var(--muted);font-weight:400;">${filename}</span>`);
      setTimeout(() => {
        btn.textContent = original;
        btn.disabled = false;
      }, 1500);
    }, 1000);
  }

  // ── Buy (premium) ───────────────────────────────────
  function buyTemplate(filename, price) {
    const formatted = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(price);
    showToast(`<span style="color:var(--amber);">⭐ Menuju pembayaran</span><br/><span style="color:var(--muted);font-weight:400;">${filename} · ${formatted}</span>`);
  }
</script>

</body>
</html>