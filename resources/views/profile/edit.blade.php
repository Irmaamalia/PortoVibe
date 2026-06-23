<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: { 50:'#F5F3FF', 100:'#EDE9FE', 500:'#8B5CF6', 600:'#7C3AED', 700:'#6D28D9' }
                    }
                }
            }
        }
    </script>

    <style>
        /* ── Global surface ── */
        body {
            background-color: #F4F3F7;
            background-image:
                radial-gradient(circle at 1px 1px, rgba(109,40,217,0.055) 1px, transparent 0);
            background-size: 24px 24px;
        }
        .dark body {
            background-color: #0F1117;
            background-image:
                radial-gradient(circle at 1px 1px, rgba(139,92,246,0.09) 1px, transparent 0);
        }

        /* ── Scroll offset for anchor links ── */
        [id] { scroll-margin-top: 90px; }

        /* ── Card hover lift ── */
        .profile-card {
            transition: box-shadow .22s ease, transform .22s ease;
        }
        .profile-card:hover {
            box-shadow: 0 12px 40px -8px rgba(109,40,217,.12), 0 2px 6px -1px rgba(0,0,0,.05);
            transform: translateY(-1px);
        }
        .dark .profile-card:hover {
            box-shadow: 0 12px 40px -8px rgba(139,92,246,.18), 0 2px 6px -1px rgba(0,0,0,.3);
        }

        /* ── Sidebar nav link ── */
        .snav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 10px;
            font-size: 13.5px; font-weight: 500;
            color: #6B7280;
            transition: background .18s ease, color .18s ease;
            text-decoration: none;
        }
        .snav-link:hover  { background: #EDE9FE; color: #6D28D9; }
        .snav-link.danger:hover { background: #FEF2F2; color: #DC2626; }
        .snav-link.active { background: #EDE9FE; color: #6D28D9; font-weight: 600; }
        .dark .snav-link  { color: #9CA3AF; }
        .dark .snav-link:hover  { background: rgba(139,92,246,.15); color: #A78BFA; }
        .dark .snav-link.danger:hover { background: rgba(220,38,38,.12); color: #F87171; }
        .dark .snav-link.active { background: rgba(139,92,246,.15); color: #A78BFA; }

        /* ── Avatar gradient ring ── */
        .avatar-ring {
            padding: 2.5px;
            border-radius: 9999px;
            background: linear-gradient(135deg, #7C3AED 0%, #EC4899 55%, #F59E0B 100%);
        }

        /* ── Section icon badges ── */
        .icon-violet { background: linear-gradient(135deg, #7C3AED, #A78BFA); }
        .icon-blue   { background: linear-gradient(135deg, #2563EB, #60A5FA); }
        .icon-red    { background: linear-gradient(135deg, #DC2626, #F87171); }

        /* ── Card header ── */
        .card-head {
            border-bottom: 1px solid rgba(0,0,0,.05);
            padding: 16px 24px;
            display: flex; align-items: center; gap: 12px;
        }
        .dark .card-head { border-bottom-color: rgba(255,255,255,.06); }
        .card-head-danger {
            background: linear-gradient(135deg, #FFF5F5 0%, #FFF 60%);
            border-bottom-color: rgba(220,38,38,.09);
        }
        .dark .card-head-danger {
            background: linear-gradient(135deg, rgba(127,29,29,.18) 0%, transparent 60%);
            border-bottom-color: rgba(220,38,38,.15);
        }

        /* ── Entrance animation ── */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .anim-1 { animation: fadeSlideUp .38s ease both; }
        .anim-2 { animation: fadeSlideUp .38s .08s ease both; }
        .anim-3 { animation: fadeSlideUp .38s .16s ease both; }
        .anim-4 { animation: fadeSlideUp .38s .22s ease both; }

        /* ── Top rainbow stripe ── */
        .rainbow-stripe {
            height: 3px;
            background: linear-gradient(90deg, #7C3AED 0%, #EC4899 50%, #F59E0B 100%);
        }

        /* ── Progress indicator dots on sidebar ── */
        .dot-connector {
            width: 1px; height: 18px;
            background: linear-gradient(to bottom, #DDD6FE, transparent);
            margin: 2px 0 2px 19px;
        }
        .dark .dot-connector { background: linear-gradient(to bottom, rgba(139,92,246,.3), transparent); }

        @media (prefers-reduced-motion: reduce) {
            * { animation: none !important; transition: none !important; }
        }
    </style>
</head>

<body class="font-sans antialiased min-h-screen dark:bg-gray-900 dark:text-gray-100">

<!-- ════════════════════════════ HEADER ════════════════════════════ -->
<header class="sticky top-0 z-30 bg-white/90 dark:bg-gray-900/90 backdrop-blur border-b border-gray-200/70 dark:border-gray-700/70">
    <!-- Rainbow accent stripe -->
    <div class="rainbow-stripe"></div>

    <div class="max-w-7xl mx-auto px-6 py-3.5 flex items-center justify-between gap-4">
        <!-- Left: icon + title -->
        <div class="flex items-center gap-3">
            <!-- Tombol Kembali -->
            <a href="{{ url()->previous() }}"
            class="flex items-center justify-center w-10 h-10 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 transition shadow-sm">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 text-gray-600 dark:text-gray-300"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="w-9 h-9 rounded-xl bg-brand-100 dark:bg-brand-700/30 flex items-center justify-center shrink-0">
                <svg viewBox="0 0 24 24" class="w-4.5 h-4.5 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <div>
                <h2 class="font-semibold text-gray-900 dark:text-gray-100 text-[15px] leading-tight">
                    Profil
                </h2>
                <p class="text-[11.5px] text-gray-400 dark:text-gray-500 leading-tight">
                    Kelola informasi &amp; keamanan akun
                </p>
            </div>
        </div>

        <!-- Right: breadcrumb pill -->
        <div class="hidden sm:flex items-center gap-1.5 text-[11.5px] text-gray-400 dark:text-gray-500 font-medium">
            <span>Dashboard</span>
            <svg viewBox="0 0 24 24" class="w-3 h-3 opacity-50" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            <span class="text-brand-600 dark:text-brand-400">Profil</span>
        </div>
    </div>
</header>

<!-- ════════════════════════════ CONTENT ════════════════════════════ -->
<main class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        <div class="flex gap-7 items-start">

            <!-- ─────── SIDEBAR NAVIGATION ─────── -->
            <aside class="hidden lg:block w-56 shrink-0 sticky top-[88px] anim-1">
                <div class="rounded-2xl bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">

                    <!-- Avatar area -->
                    <div class="p-5 pb-4 text-center border-b border-gray-50 dark:border-gray-700">
                        <div class="avatar-ring w-14 h-14 mx-auto mb-3">
                            <div class="w-full h-full rounded-full bg-gradient-to-br from-brand-500 to-purple-700 dark:from-brand-400 dark:to-purple-600 flex items-center justify-center text-white font-bold text-lg">
                                <!-- Initial or avatar image can go here -->
                                <svg viewBox="0 0 24 24" class="w-7 h-7 opacity-90" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-[12px] font-semibold text-gray-700 dark:text-gray-200 leading-tight">Pengaturan Akun</p>
                        <p class="text-[11px] text-gray-400 dark:text-gray-500 mt-0.5">Kelola data Anda</p>
                    </div>

                    <!-- Nav links -->
                    <div class="p-3 space-y-0.5">
                        <a href="#profile-info" class="snav-link active" id="snav-profile">
                            <span class="w-7 h-7 rounded-lg icon-violet flex items-center justify-center shrink-0">
                                <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </span>
                            Informasi Profil
                        </a>

                        <div class="dot-connector"></div>

                        <a href="#password" class="snav-link" id="snav-password">
                            <span class="w-7 h-7 rounded-lg icon-blue flex items-center justify-center shrink-0">
                                <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2.2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </span>
                            Kata Sandi
                        </a>

                        <div class="dot-connector" style="background: linear-gradient(to bottom, #BFDBFE, transparent);"></div>

                        <a href="#delete-account" class="snav-link danger" id="snav-delete">
                            <span class="w-7 h-7 rounded-lg icon-red flex items-center justify-center shrink-0">
                                <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                    <path d="M10 11v6M14 11v6"/>
                                </svg>
                            </span>
                            Hapus Akun
                        </a>
                    </div>

                    <!-- Footer hint -->
                    <div class="px-4 py-3 border-t border-gray-50 dark:border-gray-700">
                        <p class="text-[10.5px] text-gray-400 dark:text-gray-500 leading-relaxed">
                            Perubahan disimpan secara terpisah per bagian.
                        </p>
                    </div>
                </div>
            </aside>

            <!-- ─────── FORM SECTIONS ─────── -->
            <div class="flex-1 min-w-0 space-y-5">

                <!-- ── PROFILE INFORMATION ── -->
                <section id="profile-info"
                    class="profile-card anim-2 rounded-2xl bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">

                    <!-- Card header -->
                    <div class="card-head">
                        <span class="w-9 h-9 rounded-xl icon-violet flex items-center justify-center shrink-0 shadow-sm">
                            <svg viewBox="0 0 24 24" class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <h3 class="font-semibold text-[14px] text-gray-900 dark:text-gray-100 leading-tight">
                                Informasi Profil
                            </h3>
                            <p class="text-[12px] text-gray-400 dark:text-gray-500 mt-0.5">
                                Perbarui nama dan alamat email akun Anda
                            </p>
                        </div>
                        <!-- Status badge -->
                        <span class="ml-auto shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-brand-50 dark:bg-brand-700/20 text-[11px] font-semibold text-brand-600 dark:text-brand-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-500 dark:bg-brand-400"></span>
                            Aktif
                        </span>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <div class="max-w-xl">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>
                </section>

                <!-- ── UPDATE PASSWORD ── -->
                <section id="password"
                    class="profile-card anim-3 rounded-2xl bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">

                    <!-- Card header -->
                    <div class="card-head">
                        <span class="w-9 h-9 rounded-xl icon-blue flex items-center justify-center shrink-0 shadow-sm">
                            <svg viewBox="0 0 24 24" class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px">
                                <rect x="3" y="11" width="18" height="11" rx="2.2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <h3 class="font-semibold text-[14px] text-gray-900 dark:text-gray-100 leading-tight">
                                Perbarui Kata Sandi
                            </h3>
                            <p class="text-[12px] text-gray-400 dark:text-gray-500 mt-0.5">
                                Gunakan kata sandi panjang dan acak agar tetap aman
                            </p>
                        </div>
                        <!-- Security tip badge -->
                        <span class="ml-auto shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 dark:bg-blue-900/20 text-[11px] font-semibold text-blue-600 dark:text-blue-300">
                            <svg viewBox="0 0 24 24" class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            Keamanan
                        </span>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <div class="max-w-xl">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </section>

                <!-- ── DELETE ACCOUNT ── -->
                <section id="delete-account"
                    class="profile-card anim-4 rounded-2xl bg-white dark:bg-gray-800 border border-red-100/60 dark:border-red-900/30 shadow-sm overflow-hidden">

                    <!-- Card header (danger tint) -->
                    <div class="card-head card-head-danger dark:card-head-danger">
                        <span class="w-9 h-9 rounded-xl icon-red flex items-center justify-center shrink-0 shadow-sm">
                            <svg viewBox="0 0 24 24" class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                <path d="M10 11v6M14 11v6"/>
                                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <h3 class="font-semibold text-[14px] text-red-700 dark:text-red-400 leading-tight">
                                Hapus Akun
                            </h3>
                            <p class="text-[12px] text-red-400 dark:text-red-500 mt-0.5">
                                Setelah dihapus, semua data tidak dapat dipulihkan
                            </p>
                        </div>
                        <!-- Warning badge -->
                        <span class="ml-auto shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-50 dark:bg-red-900/20 text-[11px] font-semibold text-red-600 dark:text-red-400">
                            <svg viewBox="0 0 24 24" class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.1L1.6 18a2 2 0 0 0 1.7 3h17.4a2 2 0 0 0 1.7-3L13.7 3.1a2 2 0 0 0-3.4 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            Peringatan
                        </span>
                    </div>

                    <!-- Danger notice banner -->
                    <div class="mx-6 mt-5 flex items-start gap-3 px-4 py-3 rounded-xl bg-red-50 dark:bg-red-900/15 border border-red-100 dark:border-red-800/30">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 text-red-500 dark:text-red-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <p class="text-[12.5px] text-red-600 dark:text-red-400 leading-relaxed">
                            Tindakan ini bersifat <strong>permanen</strong> dan tidak dapat dibatalkan.
                            Semua data, proyek, dan pengaturan akan dihapus selamanya.
                        </p>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <div class="max-w-xl">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
</main>

<!-- ── Scroll spy: highlight active sidebar link ── -->
<script>
    const sections = [
        { id: 'profile-info', nav: 'snav-profile' },
        { id: 'password',     nav: 'snav-password' },
        { id: 'delete-account', nav: 'snav-delete' },
    ];

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const match = sections.find(s => s.id === entry.target.id);
            if (!match) return;
            sections.forEach(s => {
                const el = document.getElementById(s.nav);
                if (!el) return;
                el.classList.toggle('active', s.id === match.id);
            });
        });
    }, { rootMargin: '-30% 0px -60% 0px', threshold: 0 });

    sections.forEach(s => {
        const el = document.getElementById(s.id);
        if (el) observer.observe(el);
    });
</script>

</body>
</html>