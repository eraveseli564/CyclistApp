<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>CikliSot - Mobile Bike Platform</title>
    
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            500: '#22c55e', 
                            600: '#16a34a',
                            dark: '#05070f', 
                            card: '#0d111d', 
                            accent: '#f59e0b'
                        }
                    }
                }
            }
        }
    </script>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Leaflet Map CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- QR Code Generator Library (QRious) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

    <style>
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #03050a;
            color: #f8fafc;
            overflow-x: hidden;
            -webkit-tap-highlight-color: transparent;
        }
        
        .leaflet-container {
            background: #090d16 !important;
        }
        .leaflet-popup-content-wrapper {
            background-color: #0d111d !important;
            color: #f8fafc !important;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px !important;
            padding: 4px;
        }
        .leaflet-popup-tip {
            background-color: #0d111d !important;
        }
        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 4px;
        }
        ::-webkit-scrollbar-track {
            background: #05070f;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #22c55e;
        }
        /* Pulse Animation for SOS Markers */
        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.8); }
            70% { transform: scale(1.1); box-shadow: 0 0 0 14px rgba(239, 68, 68, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        .sos-pulse {
            animation: pulse 1.6s infinite;
            border-radius: 50%;
        }
        /* Hide map attribution globally for a cleaner mobile app UI */
        .leaflet-control-attribution {
            display: none !important;
        }
        /* Scale animation for modal overlay */
        @keyframes scaleUp {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .animate-scale-up {
            animation: scaleUp 0.25s ease-out forwards;
        }
        /* =========================================================================
           === FUNDI I style.css ===================================================
           ========================================================================= */
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-0 md:p-6 bg-gradient-to-br from-[#03050a] via-[#080d1a] to-[#03050a]">

    <!-- 
      This container wraps the app. On desktop devices, it mimics a premium smartphone bezel. 
      On real mobile devices, it stretches flawlessly to full-screen to look like a native app.
    -->
    <div class="relative w-full h-screen md:h-[840px] md:max-w-[410px] md:rounded-[40px] md:border-8 md:border-slate-800 md:shadow-2xl md:shadow-brand-500/10 bg-brand-dark flex flex-col overflow-hidden transition-all duration-300">
        
        <!-- Mobile notch emulation / Status bar (Only visible on desktop/mockup layout) -->
        <div class="hidden md:flex items-center justify-between px-6 pt-3 pb-2 bg-brand-dark text-slate-400 text-xs font-semibold select-none border-b border-white/5 z-50">
            <span>09:41 🚴</span>
            <div class="w-24 h-4 bg-slate-950 rounded-full mx-auto flex items-center justify-center">
                <span class="w-1.5 h-1.5 bg-brand-500 rounded-full mr-1.5 animate-pulse"></span>
                <span class="text-[8px] text-slate-500">CikliSot GPS</span>
            </div>
            <div class="flex items-center gap-1.5">
                <i class="fa-solid fa-wifi"></i>
                <i class="fa-solid fa-battery-three-quarters text-brand-500"></i>
            </div>
        </div>

        <!-- Global Toast Alert Container -->
        <div id="toast-container" class="absolute top-16 left-4 right-4 z-[9999] flex flex-col gap-2 pointer-events-none"></div>

        <!-- SHARE QR MODAL -->
        <div id="qr-modal" class="hidden absolute inset-0 bg-black/85 backdrop-blur-sm z-[10000] flex items-center justify-center p-6">
            <div class="bg-[#0d111d] border border-white/10 p-6 rounded-3xl w-full max-w-xs text-center flex flex-col items-center gap-4 shadow-2xl animate-scale-up">
                <div class="flex justify-between w-full items-center mb-1">
                    <h3 class="font-extrabold text-sm text-slate-200" data-i18n="qr_share_title">Fto një Shok</h3>
                    <button onclick="closeQRModal()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 text-slate-400 flex items-center justify-center transition">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="bg-white p-3 rounded-2xl shadow-inner inline-block">
                    <canvas id="qr-canvas"></canvas>
                </div>
                <p id="qr-desc" class="text-xs text-slate-400 leading-relaxed"></p>
                <button onclick="copyQRLink()" class="w-full py-2.5 bg-brand-500 hover:bg-brand-600 text-slate-950 text-xs font-extrabold rounded-xl transition flex items-center justify-center gap-1.5">
                    <i class="fa-regular fa-copy"></i> <span data-i18n="copy_link">Kopjo Linkun</span>
                </button>
            </div>
        </div>

        <!-- APP TOP NAVIGATION BAR -->
        <header class="bg-[#05070f]/90 backdrop-blur-md border-b border-white/5 px-4 py-3 flex items-center justify-between z-40">
            <!-- App Logo / Branding -->
            <div class="flex items-center gap-2 cursor-pointer" onclick="navigateTo('landing')">
                <div class="w-8 h-8 rounded-xl bg-brand-500 flex items-center justify-center text-slate-950 font-extrabold shadow-lg shadow-brand-500/20">
                    <i class="fa-solid fa-bicycle text-sm"></i>
                </div>
                <div>
                    <span class="text-sm font-black tracking-tight text-white block">CikliSot</span>
                    <span class="text-[9px] text-brand-500 block font-bold tracking-wider -mt-1" data-i18n="sub_brand">BASHKËSIA RREGULLT</span>
                </div>
            </div>

            <!-- Global Actions (Language & Login indicator) -->
            <div class="flex items-center gap-2">
                <!-- Open App on Phone QR Code Generator -->
                <button onclick="openAppQR()" class="bg-slate-900 border border-white/10 hover:border-brand-500/30 text-brand-500 font-extrabold text-[11px] p-2.5 rounded-xl transition flex items-center justify-center shadow-sm" title="Hap në Telefon / Open on Phone">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                </button>

                <!-- Dual-Language Switcher (SQ / EN) -->
                <button onclick="toggleLanguage()" class="bg-slate-900 border border-white/10 hover:border-brand-500/30 text-slate-300 font-extrabold text-[10px] px-2.5 py-1.5 rounded-xl transition flex items-center gap-1.5 shadow-sm">
                    <span id="lang-flag">🇽🇰</span>
                    <span id="lang-code">SQ</span>
                </button>

                <!-- Profile Small Avatar / Guest Login Indicator -->
                <div id="top-avatar-box" class="hidden" onclick="navigateTo('profile')">
                    <img id="top-avatar" class="w-8 h-8 rounded-xl object-cover border border-brand-500 cursor-pointer hover:scale-105 transition">
                </div>
            </div>
        </header>

        <!-- APP CENTRAL VIEWPORT (SCROLLABLE CONTENT AREA) -->
        <main class="flex-grow overflow-y-auto relative flex flex-col">

            <!-- PAGE 1: LANDING & HERO BANNER (Guest View) -->
            <div id="view-landing" class="view-panel flex flex-col p-5 gap-5 pb-24">
                <div class="text-center space-y-4 my-2">
                    <div class="inline-flex items-center gap-1.5 bg-brand-500/10 border border-brand-500/20 rounded-full px-3 py-1 text-brand-500 text-[10px] font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-500 animate-pulse"></span>
                        <span data-i18n="hack_badge">APLIKACIONI ZYRTAR</span>
                    </div>
                    
                    <h1 class="text-3xl font-extrabold tracking-tight leading-tight">
                        <span data-i18n="hero_title_1">Mos pedalo</span><br>
                        <span class="bg-gradient-to-r from-brand-500 to-emerald-400 bg-clip-text text-transparent" data-i18n="hero_title_2">i vetmuar!</span>
                    </h1>
                    
                    <p class="text-xs text-slate-400 leading-relaxed max-w-xs mx-auto" data-i18n="hero_desc">
                        Gjej shoqëri për çiklizëm, eksploro rrugë të reja dhe fto të tjerët të të bashkohen bazuar në nivelin tënd.
                    </p>
                </div>

                <!-- Live stats cards -->
                <div class="grid grid-cols-3 gap-2">
                    <div class="bg-slate-900/50 border border-white/5 p-3 rounded-2xl text-center shadow-lg">
                        <span id="stat-riders" class="text-lg font-black text-brand-500 block">142</span>
                        <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider" data-i18n="stat_riders">ÇIKLISTË</span>
                    </div>
                    <div class="bg-slate-900/50 border border-white/5 p-3 rounded-2xl text-center shadow-lg">
                        <span id="stat-km" class="text-lg font-black text-emerald-400 block">1,438</span>
                        <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider" data-i18n="stat_km">KM SOT</span>
                    </div>
                    <div class="bg-slate-900/50 border border-white/5 p-3 rounded-2xl text-center shadow-lg">
                        <span id="stat-live" class="text-lg font-black text-teal-400 block">4</span>
                        <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider" data-i18n="stat_active">GRUPE</span>
                    </div>
                </div>

                <!-- Beautiful Smartphone Feature mockup cards -->
                <div class="space-y-3 mt-2">
                    <div class="bg-slate-900/60 p-4 rounded-2xl border border-white/5 flex gap-3.5 items-center">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center text-lg shadow">
                            <i class="fa-solid fa-route"></i>
                        </div>
                        <div class="text-left">
                            <h4 class="text-xs font-bold text-slate-200" data-i18n="feat_1_title">Filtro sipas Nivelit</h4>
                            <p class="text-[10px] text-slate-400 mt-0.5" data-i18n="feat_1_desc">Fillestar, Mesatar apo Profesionist pa u lodhur.</p>
                        </div>
                    </div>

                    <div class="bg-slate-900/60 p-4 rounded-2xl border border-white/5 flex gap-3.5 items-center">
                        <div class="w-10 h-10 rounded-xl bg-red-500/10 text-red-500 flex items-center justify-center text-lg shadow">
                            <i class="fa-solid fa-triangle-exclamation animate-pulse"></i>
                        </div>
                        <div class="text-left">
                            <h4 class="text-xs font-bold text-slate-200" data-i18n="feat_2_title">Butoni SOS Emergjent</h4>
                            <p class="text-[10px] text-slate-400 mt-0.5" data-i18n="feat_2_desc">Gomë e shpuar? Ndihmë mekanike live rreth teje.</p>
                        </div>
                    </div>
                </div>

                <!-- Call to Actions -->
                <div class="space-y-2 mt-4">
                    <button onclick="navigateTo('auth', 'register')" class="w-full py-3.5 bg-gradient-to-r from-brand-500 to-emerald-400 hover:from-brand-600 hover:to-emerald-500 text-slate-950 font-extrabold rounded-2xl transition shadow-lg shadow-brand-500/20 text-xs" data-i18n="btn_register">
                        Krijo Llogarinë Tani
                    </button>
                    <button onclick="handleQuickDemo()" class="w-full py-3.5 bg-slate-900 hover:bg-slate-850 text-white font-bold rounded-2xl transition border border-white/10 text-xs flex items-center justify-center gap-2">
                        <i class="fa-solid fa-key text-brand-500"></i> <span data-i18n="btn_demo">Testo si Juria (Demo)</span>
                    </button>
                </div>
            </div>

            <!-- PAGE 2: AUTHENTICATION (LOGIN & REGISTRATION) -->
            <div id="view-auth" class="view-panel hidden p-5 flex flex-col justify-center min-h-[400px]">
                <div class="bg-[#0d111d]/90 border border-white/5 p-6 rounded-3xl space-y-4">
                    <div class="text-center">
                        <h2 id="auth-title" class="text-xl font-bold text-white">Kyçu në Platformë</h2>
                        <p id="auth-subtitle" class="text-[11px] text-slate-400 mt-1">Lidhu me komunitetin aktiv</p>
                    </div>

                    <form onsubmit="handleAuthSubmit(event)" class="space-y-3">
                        <div id="auth-group-name" class="hidden">
                            <label class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1" data-i18n="auth_label_name">Emri dhe Mbiemri</label>
                            <input type="text" id="auth-name" class="w-full bg-slate-950 border border-white/10 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-brand-500">
                        </div>
                        <div>
                            <label class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1" data-i18n="auth_label_email">Adresa e Email-it</label>
                            <input type="email" id="auth-email" required class="w-full bg-slate-950 border border-white/10 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-brand-500">
                        </div>
                        <div>
                            <label class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1" data-i18n="auth_label_pass">Fjalëkalimi</label>
                            <input type="password" id="auth-password" required class="w-full bg-slate-950 border border-white/10 rounded-xl px-3.5 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-brand-500">
                        </div>
                        <button type="submit" id="auth-submit-btn" class="w-full py-3 bg-brand-500 text-slate-950 font-extrabold rounded-xl text-xs transition">
                            Kyçu
                        </button>
                    </form>

                    <div class="text-center pt-2">
                        <button onclick="toggleAuthMode()" id="auth-switch-btn" class="text-[10px] text-brand-500 font-bold hover:underline">
                            Nuk keni llogari? Regjistrohu
                        </button>
                    </div>
                </div>
            </div>

            <!-- PAGE 3: CENTRAL MAP INTERFACE & EXPLORE FEED -->
            <div id="view-app" class="view-panel hidden flex flex-col h-full">
                
                <!-- Dynamic Weather Forecast Bar -->
                <div class="bg-slate-900 border-b border-white/5 px-4 py-2 flex items-center justify-between text-[11px] font-semibold text-slate-300">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-yellow-400 animate-pulse"></span>
                        <span>Prishtinë: 24°C</span>
                    </div>
                    <span class="text-[10px] text-brand-500 font-bold bg-brand-500/10 px-2.5 py-0.5 rounded-full" data-i18n="weather_status">Kushtet: Shkëlqyeshëm 🚴</span>
                </div>

                <!-- Leaflet Interactive Map Container (Responsive Fixed Height) -->
                <div class="relative w-full h-[240px] border-b border-white/5 select-none shrink-0 z-10">
                    <div id="map" class="w-full h-full"></div>
                    <!-- Quick Local Calibration Button -->
                    <button onclick="recenterMap()" class="absolute bottom-3 right-3 z-20 w-8 h-8 rounded-full bg-slate-950 border border-white/10 flex items-center justify-center text-brand-500 hover:scale-105 transition shadow-lg">
                        <i class="fa-solid fa-crosshairs"></i>
                    </button>
                </div>

                <!-- Sub-tab Bar Controls (Explore, Create, SOS) -->
                <div class="p-3 shrink-0 bg-brand-dark">
                    <div class="bg-slate-900/60 p-1 rounded-xl border border-white/5 flex gap-1 shadow-inner">
                        <button onclick="switchSubTab('explore')" id="subtab-btn-explore" class="flex-1 py-2 text-center text-xs font-bold rounded-lg transition-all bg-brand-500 text-slate-950">
                            <i class="fa-solid fa-compass mr-1"></i> <span data-i18n="sub_explore">Eksploro</span>
                        </button>
                        <button onclick="switchSubTab('create')" id="subtab-btn-create" class="flex-1 py-2 text-center text-xs font-bold rounded-lg text-slate-400 transition-all">
                            <i class="fa-solid fa-plus-circle mr-1"></i> <span data-i18n="sub_create">Krijo</span>
                        </button>
                        <button onclick="switchSubTab('sos')" id="subtab-btn-sos" class="flex-1 py-2 text-center text-xs font-bold rounded-lg text-slate-400 transition-all relative">
                            <i class="fa-solid fa-triangle-exclamation mr-1 text-red-500"></i> SOS
                        </button>
                    </div>
                </div>

                <!-- SUBTAB VIEW A: EXPLORE LIST -->
                <div id="subtab-pane-explore" class="flex-grow flex flex-col px-3 overflow-y-auto pb-24 gap-3">
                    
                    <!-- Search and filters -->
                    <div class="bg-slate-900/60 border border-white/5 rounded-2xl p-3 space-y-3 shrink-0">
                        <!-- Custom Search Bar -->
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500">
                                <i class="fa-solid fa-magnifying-glass text-xs"></i>
                            </span>
                            <input type="text" id="ride-search" oninput="handleSearch()" placeholder="Kërko rrugëtime..." data-i18n-placeholder="search_placeholder" class="w-full bg-slate-950 border border-white/5 rounded-xl pl-9 pr-3 py-2 text-xs text-slate-300 focus:outline-none focus:border-brand-500 transition">
                        </div>

                        <!-- Active Difficulty Filters -->
                        <div class="flex items-center justify-between">
                            <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest" data-i18n="filter_label">Niveli</span>
                            <div class="flex gap-1">
                                <button onclick="setExploreFilter('all')" class="filter-tag active px-2 py-1 rounded bg-brand-500 text-slate-950 text-[10px] font-bold" data-i18n="filter_all">Gjitha</button>
                                <button onclick="setExploreFilter('Fillestar')" class="filter-tag px-2 py-1 rounded bg-slate-950 text-slate-400 text-[10px] font-bold" data-i18n="level_beg">Fillestar</button>
                                <button onclick="setExploreFilter('Mesatar')" class="filter-tag px-2 py-1 rounded bg-slate-950 text-slate-400 text-[10px] font-bold" data-i18n="level_med">Mesatar</button>
                                <button onclick="setExploreFilter('Pro')" class="filter-tag px-2 py-1 rounded bg-slate-950 text-slate-400 text-[10px] font-bold" data-i18n="level_pro">Pro</button>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Rides List Wrapper -->
                    <div id="rides-list-container" class="space-y-3">
                        <!-- Cards injected by JS -->
                    </div>
                </div>

                <!-- SUBTAB VIEW B: CREATE RIDE FORM -->
                <div id="subtab-pane-create" class="hidden px-3 pb-24 space-y-4">
                    <div class="bg-[#0d111d] border border-white/5 p-4 rounded-2xl space-y-3 shadow-xl">
                        <div class="text-left">
                            <h3 class="text-sm font-bold text-slate-100" data-i18n="create_title">Shto Udhëtim të Ri</h3>
                            <p class="text-[10px] text-slate-400 mt-0.5" data-i18n="create_subtitle">Publiko pikën dhe fto të tjerët në grup.</p>
                        </div>

                        <form id="create-ride-form" onsubmit="handleCreateRide(event)" class="space-y-3 text-left">
                            <div>
                                <label class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1" data-i18n="form_title">Titulli</label>
                                <input type="text" id="ride-title" required placeholder="p.sh. Shëtitje te Gërmia" data-i18n-placeholder="form_title_placeholder" class="w-full bg-slate-950 border border-white/10 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-brand-500 text-slate-200">
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1" data-i18n="form_time">Ora e Nisjes</label>
                                    <input type="time" id="ride-time" required class="w-full bg-slate-950 border border-white/10 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-brand-500 text-slate-200">
                                </div>
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1" data-i18n="form_distance">Distanca (km)</label>
                                    <input type="number" id="ride-distance" required placeholder="10" class="w-full bg-slate-950 border border-white/10 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-brand-500 text-slate-200">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1" data-i18n="form_level">Vështirësia</label>
                                    <select id="ride-level" class="w-full bg-slate-950 border border-white/10 rounded-xl px-2 py-2 text-xs focus:outline-none focus:border-brand-500 text-slate-200">
                                        <option value="Fillestar">🟢 Fillestar</option>
                                        <option value="Mesatar" selected>🔵 Mesatar</option>
                                        <option value="Pro">🔴 Pro</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1" data-i18n="form_meeting">Pika e Takimit</label>
                                    <input type="text" id="ride-location-name" required placeholder="Pishina" class="w-full bg-slate-950 border border-white/10 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-brand-500 text-slate-200">
                                </div>
                            </div>

                            <div class="p-3 bg-brand-500/5 rounded-xl border border-brand-500/10 text-[9px] text-brand-500 leading-relaxed">
                                <i class="fa-solid fa-circle-info mr-1"></i> <span data-i18n="create_location_hint">Pika do të vendoset automatikisht në Prishtinë.</span>
                            </div>

                            <button type="submit" class="w-full py-3 bg-brand-500 text-slate-950 font-extrabold rounded-xl text-xs flex items-center justify-center gap-1.5 shadow-lg shadow-brand-500/20">
                                <i class="fa-solid fa-circle-plus"></i> <span data-i18n="btn_publish">Publiko Rrugën</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- SUBTAB VIEW C: SOS EMERGENCY SYSTEM -->
                <div id="subtab-pane-sos" class="hidden px-3 pb-24 space-y-4">
                    <div class="bg-red-500/5 border border-red-500/20 p-4 rounded-2xl space-y-3 text-left">
                        <div class="flex items-center gap-2 text-red-500">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></span>
                            <h3 class="text-sm font-black" data-i18n="sos_system_title">Kërko Ndihmë (SOS)</h3>
                        </div>
                        <p class="text-[10px] text-slate-400 leading-relaxed" data-i18n="sos_system_desc">Dërgoni sinjal të shpejtë për ndonjë defekt në mënyrë që të tjerët t'ju ndihmojnë me pajisje.</p>

                        <form onsubmit="handleTriggerSOS(event)" class="space-y-3">
                            <div>
                                <label class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1" data-i18n="sos_label_type">Lloji i Defektit</label>
                                <select id="sos-type" class="w-full bg-slate-950 border border-white/10 rounded-xl px-2 py-2 text-xs focus:outline-none focus:border-red-500 text-slate-200">
                                    <option value="Gomë e shpuar" data-i18n="sos_opt_puncture">🎈 Gomë e shpuar (Asistencë)</option>
                                    <option value="Zinxhir i këputur" data-i18n="sos_opt_chain">⚙️ Defekt në Zinxhir / Vegla</option>
                                    <option value="Ndihmë Mjekësore" data-i18n="sos_opt_medical">🩹 Ndihmë Mjekësore</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1" data-i18n="sos_label_location">Vendndodhja Saktë</label>
                                <input type="text" id="sos-loc-desc" required placeholder="p.sh. Gërmia, afër fushave" data-i18n-placeholder="sos_location_placeholder" class="w-full bg-slate-950 border border-white/10 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-red-500 text-slate-200">
                            </div>
                            <button type="submit" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white font-extrabold rounded-xl text-xs flex items-center justify-center gap-1.5 shadow-lg shadow-red-500/20">
                                <i class="fa-solid fa-bullhorn"></i> <span data-i18n="btn_sos_send">Shpërndaj Alarm</span>
                            </button>
                        </form>
                    </div>

                    <!-- Active SOS Notifications List -->
                    <div class="space-y-2 text-left">
                        <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-wider" data-i18n="sos_active_list">Alarme Aktive SOS</h4>
                        <div id="sos-alerts-list" class="space-y-2">
                            <!-- Populated Dynamically -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- PAGE 4: LEADERBOARD & WEEKLY COMMUNITARY CHALLENGES -->
            <div id="view-leaderboard" class="view-panel hidden p-4 pb-24 space-y-4 text-left">
                <!-- Weekly Challenge Status Card -->
                <div class="bg-gradient-to-br from-slate-900 to-[#0e172a] p-4 rounded-2xl border border-white/5 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] font-bold text-brand-500 uppercase tracking-wider" data-i18n="challenge_badge">Sfida e Javës</span>
                        <span class="text-[9px] text-slate-400 font-bold bg-white/5 px-2 py-0.5 rounded" data-i18n="challenge_time">3 ditë mbetur</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-100" data-i18n="challenge_title">Pedalimi i Gjelbër Prishtinë</h3>
                    <p class="text-[10px] text-slate-400 leading-relaxed" data-i18n="challenge_desc">Së bashku si komunitet duhet të arrijmë 2,000 KM këtë javë për të mbjellur 10 pemë në qytet.</p>
                    
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="text-slate-200"><span id="challenge-current-km">1,438</span> / 2,000 KM</span>
                            <span class="text-brand-500" id="challenge-percentage">71%</span>
                        </div>
                        <div class="w-full bg-slate-950 h-2 rounded-full overflow-hidden border border-white/5">
                            <div id="challenge-bar" class="bg-gradient-to-r from-brand-500 to-emerald-400 h-full rounded-full transition-all duration-500" style="width: 71%"></div>
                        </div>
                    </div>
                </div>

                <!-- Leaderboard Table -->
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-wider" data-i18n="leaderboard_title">Renditja Javore (KM)</h4>
                        <span class="text-[10px] text-brand-500 font-bold bg-brand-500/10 px-2 py-0.5 rounded-full"><i class="fa-solid fa-trophy mr-1"></i> Top Riders</span>
                    </div>

                    <div id="leaderboard-items-container" class="space-y-2">
                        <!-- Populated by JS -->
                    </div>
                </div>
            </div>

            <!-- PAGE 5: USER PROFILE & VIRTUAL BICYCLE GARAGE -->
            <div id="view-profile" class="view-panel hidden p-4 pb-24 space-y-4 text-left">
                
                <!-- Main Profile User Info Card -->
                <div class="bg-slate-900 border border-white/5 p-4 rounded-2xl flex items-center gap-4 relative">
                    <img id="profile-card-avatar" class="w-16 h-16 rounded-2xl object-cover border-2 border-brand-500 shadow-lg">
                    <div class="flex-grow">
                        <h3 id="profile-card-name" class="text-base font-extrabold text-slate-100">User Profile</h3>
                        <span class="text-[10px] bg-brand-500/10 border border-brand-500/20 text-brand-500 font-bold px-2 py-0.5 rounded mt-1 inline-block" data-i18n="profile_level">Çiklist Aktiv</span>
                        
                        <div class="flex gap-4 mt-2.5 text-slate-400 text-[10px] font-bold">
                            <span><i class="fa-solid fa-road text-brand-500 mr-0.5"></i> <span id="profile-stat-km">68</span> KM</span>
                            <span><i class="fa-solid fa-route text-brand-500 mr-0.5"></i> <span id="profile-stat-joined">4</span> <span data-i18n="profile_rides">Rides</span></span>
                        </div>
                    </div>
                    <!-- Quick Profile Share Button -->
                    <button onclick="shareProfileQR()" class="absolute top-4 right-4 w-8 h-8 rounded-xl bg-slate-950 border border-white/5 hover:border-brand-500/30 text-slate-400 hover:text-brand-500 flex items-center justify-center transition">
                        <i class="fa-solid fa-share-nodes"></i>
                    </button>
                </div>

                <!-- Earned Badges Showcase Container -->
                <div class="bg-slate-900/60 border border-white/5 p-4 rounded-2xl space-y-2">
                    <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider" data-i18n="profile_ach_title">Distinktivët e Fituar</h4>
                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-slate-950 p-2.5 rounded-xl border border-white/5 flex items-center gap-2">
                            <span class="text-xl">🔰</span>
                            <span class="text-[9px] font-bold text-slate-200" data-i18n="badge_1">Pionier i Parë</span>
                        </div>
                        <div class="bg-slate-950 p-2.5 rounded-xl border border-white/5 flex items-center gap-2">
                            <span class="text-xl">🚴</span>
                            <span class="text-[9px] font-bold text-slate-200" data-i18n="badge_2">Pedalues Aktiv</span>
                        </div>
                    </div>
                </div>

                <!-- Virtual Bicycle Garage Panel -->
                <div class="bg-slate-900/60 border border-white/5 p-4 rounded-2xl space-y-3">
                    <div>
                        <h4 class="text-xs font-black text-slate-100" data-i18n="garage_title">Garazhi Im Virtual</h4>
                        <p class="text-[9px] text-slate-400" data-i18n="garage_desc">Regjistroni biçikletat tuaja për rrugëtimet e ardhshme.</p>
                    </div>

                    <!-- Dynamic Bikes Garage list injected by JS -->
                    <div id="garage-bikes-container" class="space-y-2"></div>

                    <!-- Add new bike registration form -->
                    <form id="add-bike-form" onsubmit="handleAddBike(event)" class="pt-2 border-t border-white/5 space-y-2">
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" id="bike-model" required placeholder="p.sh. Canyon Grizl" data-i18n-placeholder="bike_placeholder" class="bg-slate-950 border border-white/10 rounded-xl px-2.5 py-2 text-[10px] text-slate-200 focus:outline-none focus:border-brand-500">
                            <select id="bike-type" class="bg-slate-950 border border-white/10 rounded-xl px-1.5 py-2 text-[10px] text-slate-400 focus:outline-none focus:border-brand-500">
                                <option value="Gravel Bike">🚴 Gravel</option>
                                <option value="Mountain Bike (MTB)">🏔️ MTB</option>
                                <option value="Road Bike">🛣️ Road</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full py-2 bg-slate-950 hover:bg-slate-850 border border-brand-500/20 hover:border-brand-500 text-brand-500 font-extrabold text-[10px] rounded-xl transition flex items-center justify-center gap-1">
                            <i class="fa-solid fa-plus-circle"></i> <span data-i18n="btn_add_bike">Shto Biçikletë</span>
                        </button>
                    </form>
                </div>

                <!-- Logout Button -->
                <button onclick="handleLogout()" class="w-full py-3 bg-red-600/10 border border-red-500/20 hover:bg-red-600 text-red-500 hover:text-white font-bold rounded-xl text-xs transition flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-power-off"></i> <span data-i18n="btn_logout">Dil nga Llogaria</span>
                </button>
            </div>

        </main>

        <!-- PERSISTENT BOTTOM NAVIGATION TAB BAR (Mobile App Native Feel) -->
        <footer class="bg-[#05070f] border-t border-white/5 px-2 py-2 shrink-0 z-40">
            <div class="flex items-center justify-around">
                
                <button onclick="navigateTo('landing')" id="nav-btn-landing" class="nav-tab-item flex flex-col items-center gap-1 py-1 px-3 text-brand-500 transition-all duration-200">
                    <i class="fa-solid fa-house text-lg"></i>
                    <span class="text-[9px] font-bold" data-i18n="tab_home">Kryesore</span>
                </button>

                <button onclick="navigateTo('app')" id="nav-btn-app" class="nav-tab-item flex flex-col items-center gap-1 py-1 px-3 text-slate-500 hover:text-slate-300 transition-all duration-200">
                    <i class="fa-solid fa-map-location-dot text-lg"></i>
                    <span class="text-[9px] font-bold" data-i18n="tab_map">Harta</span>
                </button>

                <button onclick="navigateTo('leaderboard')" id="nav-btn-leaderboard" class="nav-tab-item flex flex-col items-center gap-1 py-1 px-3 text-slate-500 hover:text-slate-300 transition-all duration-200">
                    <i class="fa-solid fa-trophy text-lg"></i>
                    <span class="text-[9px] font-bold" data-i18n="tab_leaders">Renditja</span>
                </button>

                <button onclick="navigateTo('profile')" id="nav-btn-profile" class="nav-tab-item flex flex-col items-center gap-1 py-1 px-3 text-slate-500 hover:text-slate-300 transition-all duration-200">
                    <i class="fa-solid fa-user-gear text-lg"></i>
                    <span class="text-[9px] font-bold" data-i18n="tab_profile">Profili</span>
                </button>

            </div>
        </footer>

    </div>

    <script>
        // =========================================================================
        // === RUAJE KËTË PJESË SI: app.js =========================================
        // =========================================================================

        const TRANSLATIONS = {
            sq: {
                sub_brand: "BASHKËSIA E RRUGËVE",
                hack_badge: "APLIKACIONI ZYRTAR",
                hero_title_1: "Mos pedalo",
                hero_title_2: "i vetmuar!",
                hero_desc: "Gjej shoqëri për çiklizëm, eksploro rrugë të reja dhe fto të tjerët të të bashkohen bazuar në nivelin tënd.",
                stat_riders: "ÇIKLISTË",
                stat_km: "KM SOT",
                stat_active: "GRUPE LIVE",
                feat_1_title: "Filtro sipas Nivelit",
                feat_1_desc: "Fillestar, Mesatar apo Profesionist pa u lodhur.",
                feat_2_title: "Butoni SOS Emergjent",
                feat_2_desc: "Gomë e shpuar? Ndihmë mekanike live rreth teje.",
                btn_register: "Krijo Llogarinë Falas",
                btn_demo: "Kyçje e Shpejtë (Mysafir)",
                auth_label_name: "Emri dhe Mbiemri",
                auth_label_email: "Adresa e Email-it",
                auth_label_pass: "Fjalëkalimi",
                weather_status: "Kushtet: Shkëlqyeshëm 🚴",
                sub_explore: "Eksploro",
                sub_create: "Krijo",
                filter_label: "Filtro",
                filter_all: "Të Gjitha",
                level_beg: "Fillestar",
                level_med: "Mesatar",
                level_pro: "Pro",
                create_title: "Shto Udhëtim të Ri",
                create_subtitle: "Publiko pikën e takimit dhe fto të tjerët.",
                form_title: "Activity Title",
                form_time: "Ora e Nisjes",
                form_distance: "Distanca (KM)",
                form_level: "Niveli i Vështirësisë",
                form_meeting: "Pika e Takimit",
                create_location_hint: "Pika juaj do të vendoset automatikisht te rajoni i Prishtinës në hartë.",
                btn_publish: "Publiko Rrugëtimin",
                sos_system_title: "Kërko Ndihmë (SOS)",
                sos_system_desc: "Njofto çiklistët e tjerë nëse ke ndonjë defekt mekanik ose ke nevojë për vegla.",
                sos_label_type: "Lloji i Problemit",
                sos_label_location: "Ku ndodheni saktësisht?",
                sos_opt_puncture: "🎈 Gomë e shpuar (Pompë/Vegla)",
                sos_opt_chain: "⚙️ Defekt në Zinxhir ose Transmision",
                sos_opt_medical: "🩹 Ndihmë Mjekësore / Lëndim",
                btn_sos_send: "Shpërndaj Alarm SOS",
                sos_active_list: "Alarme Aktive SOS pranë",
                challenge_badge: "Sfida e Javës",
                challenge_time: "3 ditë mbetur",
                challenge_title: "Pedalimi i Gjelbër Prishtinë",
                challenge_desc: "Së bashku si komunitet duhet të arrijmë 2,000 KM këtë javë për të mbjellur 10 pemë në qytet.",
                leaderboard_title: "Klasifikimi Javor (KM)",
                profile_level: "Çiklist Aktiv",
                profile_rides: "Rrugëtime",
                profile_ach_title: "Distinktivët e Fituar",
                badge_1: "Pionier i Parë",
                badge_2: "Pedalues Aktiv",
                garage_title: "Garazhi Im Virtual",
                garage_desc: "Regjistroni biçikletat tuaja për rrugëtimet e ardhshme.",
                btn_add_bike: "Shto Biçikletë",
                btn_logout: "Dil nga Llogaria",
                tab_home: "Kryesore",
                tab_map: "Harta",
                tab_leaders: "Renditja",
                tab_profile: "Profili",
                form_title_placeholder: "p.sh. Shëtitje nga Germia",
                bike_placeholder: "p.sh. Specialized Rockhopper",
                local_file_err: "Vërejtje: Aplikacioni po funksionon si skedar lokal (file://). Për ta hapur në telefon me këtë QR Code, ju lutemi ngarkojeni atë në Netlify/Vercel ose përdorni një server lokal publik!",
                phone_qr_desc: "Skano këtë kod me kamerën e telefonit tënd për ta hapur aplikacionin direkt në pajisjen tënde mobile!",
                sos_location_placeholder: "p.sh. Te hyrja kryesore te Parku",
                search_placeholder: "Kërko rrugëtime...",
                qr_share_title: "Fto një Shok",
                copy_link: "Kopjo Linkun",
                unauthorized_err: "Duhet të regjistroheni ose të kyçeni me llogari demo paraprakisht!",
                toast_welcome: "Mirësevini përsëri në CikliSot!",
                toast_join: "U bashkuat me sukses në këtë rrugëtim!",
                toast_leave: "U larguat nga rrugëtimi.",
                toast_sos_resolve: "Faleminderit që ndihmoni çiklistët e tjerë!",
                toast_sos_created: "Alarmi SOS u shpërnda tek çiklistët e afërt!",
                toast_ride_created: "Rrugëtimi u krijua dhe u publikua me sukses!"
            },
            en: {
                sub_brand: "COMMUNITY STREETS",
                hack_badge: "OFFICIAL APP",
                hero_title_1: "Don't cycle",
                hero_title_2: "alone!",
                hero_desc: "Find cycling companions, explore new routes and invite others to join based on your experience level.",
                stat_riders: "RIDERS",
                stat_km: "KM TODAY",
                stat_active: "LIVE GROUPS",
                feat_1_title: "Filter by Level",
                feat_1_desc: "Beginner, Intermediate or Pro difficulty filters tailored for you.",
                feat_2_title: "Emergency SOS Button",
                feat_2_desc: "Puncture? Flat tire? Get real-time mechanical help nearby.",
                btn_register: "Register Free Account",
                btn_demo: "Quick Guest Login",
                auth_label_name: "Full Name",
                auth_label_email: "Email Address",
                auth_label_pass: "Password",
                weather_status: "Biking: Excellent 🚴",
                sub_explore: "Explore",
                sub_create: "Create",
                filter_label: "Filter",
                filter_all: "All",
                level_beg: "Beginner",
                level_med: "Intermediate",
                level_pro: "Pro",
                create_title: "Add New Ride",
                create_subtitle: "Publish meeting spot and invite others.",
                form_title: "Activity Title",
                form_time: "Departure Time",
                form_distance: "Distance (KM)",
                form_level: "Difficulty Level",
                form_meeting: "Meeting Point",
                create_location_hint: "Your location point will be marked automatically near Pristina.",
                btn_publish: "Publish Route",
                sos_system_title: "Request Help (SOS)",
                sos_system_desc: "Notify other nearby cyclists if you have a mechanical failure or need tools.",
                sos_label_type: "Issue Type",
                sos_label_location: "Where are you exactly?",
                sos_opt_puncture: "🎈 Flat tire / Puncture (Help needed)",
                sos_opt_chain: "⚙️ Broken Chain or Gears / Tools needed",
                sos_opt_medical: "🩹 First Aid / Minor Injury",
                btn_sos_send: "Broadcast SOS Signal",
                sos_active_list: "Active SOS signals nearby",
                challenge_badge: "Weekly Challenge",
                challenge_time: "3 days left",
                challenge_title: "Prishtina Green Cycling",
                challenge_desc: "Together as a community let's reach 2,000 KM to plant 10 trees in the city.",
                leaderboard_title: "Weekly Rankings (KM)",
                profile_level: "Active Rider",
                profile_rides: "Rides",
                profile_ach_title: "Badges Earned",
                badge_1: "First Pioneer",
                badge_2: "Active Pedaler",
                garage_title: "My Virtual Garage",
                garage_desc: "Register your bikes for upcoming rides.",
                btn_add_bike: "Add Bike Model",
                btn_logout: "Log Out",
                tab_home: "Home",
                tab_map: "Map",
                tab_leaders: "Leaders",
                tab_profile: "Profile",
                form_title_placeholder: "e.g. Germia evening spin",
                bike_placeholder: "e.g. Canyon Grizl",
                local_file_err: "Warning: App is running as a local file (file://). To open on mobile via this QR Code, please deploy it to Netlify/Vercel or host it on a local network server!",
                phone_qr_desc: "Scan this code with your phone camera to open the application directly on your mobile device!",
                sos_location_placeholder: "e.g. Near main pool gates",
                search_placeholder: "Search rides...",
                qr_share_title: "Invite a Friend",
                copy_link: "Copy Link",
                unauthorized_err: "Please register or log in with the demo credentials first!",
                toast_welcome: "Welcome back to CikliSot!",
                toast_join: "Successfully joined this ride event!",
                toast_leave: "You have left the ride.",
                toast_sos_resolve: "Thank you for assisting your fellow cyclist!",
                toast_sos_created: "SOS alert has been shared with nearby cyclists!",
                toast_ride_created: "Ride event created and published successfully!"
            }
        };

        let map;
        let markersGroup;
        const DEFAULT_CENTER = [42.6629, 21.1655];

        const STATE = {
            lang: 'sq',
            currentUser: null, 
            activeView: 'landing',
            activeAppSubTab: 'explore',
            activeRideFilter: 'all',
            searchQuery: '',

            registeredUsers: [
                {
                    email: "era@ciklisot.com",
                    password: "pas123",
                    name: "Era Krasniqi",
                    avatar: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80",
                    kmPersonal: 68,
                    joinedRidesCount: 4,
                    bikes: [
                        { id: 1, model: "Canyon Grizl CF SL", type: "Gravel Bike" },
                        { id: 2, model: "Specialized Rockhopper", type: "Mountain Bike (MTB)" }
                    ]
                }
            ],

            rides: [
                {
                    id: 1,
                    title: "Xhiro e Liqenit të Badovcit",
                    time: "18:00",
                    distance: 18,
                    level: "Mesatar",
                    locationName: "Nisja te Qendra e Studentëve",
                    hostName: "Kastriot Kastrati",
                    hostAvatar: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=100&q=80",
                    membersJoined: 5,
                    hasJoined: false,
                    coordinates: [42.6582, 21.1691]
                },
                {
                    id: 2,
                    title: "Klinikë Çiklizmi për Fillestarët",
                    time: "16:30",
                    distance: 8,
                    level: "Fillestar",
                    locationName: "Parku i Gërmisë",
                    hostName: "Lina Berisha",
                    hostAvatar: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80",
                    membersJoined: 12,
                    hasJoined: false,
                    coordinates: [42.6710, 21.1980]
                },
                {
                    id: 3,
                    title: "Sfidë kodrinore drejt Butovcit",
                    time: "07:00",
                    distance: 35,
                    level: "Pro",
                    locationName: "Te Katedralja",
                    hostName: "Arbër Gashi",
                    hostAvatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80",
                    membersJoined: 3,
                    hasJoined: false,
                    coordinates: [42.6575, 21.1550]
                }
            ],

            sosAlerts: [
                {
                    id: 101,
                    type: "Gomë e shpuar",
                    description: "Nuk kam pompë me vete ose gomë rezervë. Ndihmë nëse keni afër!",
                    locationDesc: "Te hyrja e dytë e Gërmisë afër pishinës",
                    sender: "Valon S.",
                    senderAvatar: "https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=100&q=80",
                    time: "Para 5 minutave",
                    coordinates: [42.6740, 21.1850]
                }
            ],

            communityKmTotal: 1438
        };

        function t(key) {
            return TRANSLATIONS[STATE.lang][key] || key;
        }

        // Toggle Language State (SQ / EN)
        function toggleLanguage() {
            STATE.lang = STATE.lang === 'sq' ? 'en' : 'sq';
            document.getElementById('lang-flag').innerText = STATE.lang === 'sq' ? '🇽🇰' : '🇬🇧';
            document.getElementById('lang-code').innerText = STATE.lang.toUpperCase();

            updateDOMTranslations();
            renderRidesList();
            renderSOSList();
            renderLeaderboard();
            renderProfileView();
        }

        // Map translations to HTML elements
        function updateDOMTranslations() {
            document.querySelectorAll('[data-i18n]').forEach(element => {
                const key = element.getAttribute('data-i18n');
                element.innerText = t(key);
            });

            document.querySelectorAll('[data-i18n-placeholder]').forEach(element => {
                const key = element.getAttribute('data-i18n-placeholder');
                element.placeholder = t(key);
            });
        }

        function showNotification(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `p-3 rounded-xl shadow-2xl flex items-center gap-2 border text-[11px] font-bold transition-all duration-300 transform translate-y-[-10px] opacity-0 `;
            
            if (type === 'success') {
                toast.className += 'bg-[#0d111d] border-brand-500/20 text-slate-100';
                toast.innerHTML = `<i class="fa-solid fa-circle-check text-brand-500 text-sm"></i> <span>${message}</span>`;
            } else if (type === 'error') {
                toast.className += 'bg-[#0d111d] border-red-500/20 text-slate-100';
                toast.innerHTML = `<i class="fa-solid fa-circle-exclamation text-red-500 text-sm"></i> <span>${message}</span>`;
            } else {
                toast.className += 'bg-[#0d111d] border-brand-accent/20 text-slate-100';
                toast.innerHTML = `<i class="fa-solid fa-triangle-exclamation text-brand-accent text-sm"></i> <span>${message}</span>`;
            }

            container.appendChild(toast);
            setTimeout(() => {
                toast.classList.remove('translate-y-[-10px]', 'opacity-0');
            }, 50);

            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-[-10px]');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        function navigateTo(viewName, mode = 'login') {
            // Secure view transition restriction
            if ((viewName === 'app' || viewName === 'leaderboard' || viewName === 'profile') && !STATE.currentUser) {
                showNotification(t('unauthorized_err'), 'error');
                navigateTo('auth');
                return;
            }

            document.querySelectorAll('.view-panel').forEach(panel => panel.classList.add('hidden'));
            document.querySelectorAll('.nav-tab-item').forEach(el => {
                el.classList.remove('text-brand-500');
                el.classList.add('text-slate-500');
            });

            const activePanel = document.getElementById(`view-${viewName}`);
            if (activePanel) activePanel.classList.remove('hidden');

            const activeBtn = document.getElementById(`nav-btn-${viewName}`);
            if (activeBtn) {
                activeBtn.classList.add('text-brand-500');
                activeBtn.classList.remove('text-slate-500');
            }

            STATE.activeView = viewName;

            if (viewName === 'auth') {
                setupAuthForm(mode);
            } else if (viewName === 'app') {
                setTimeout(() => {
                    initMap();
                }, 100);
            } else if (viewName === 'leaderboard') {
                renderLeaderboard();
            } else if (viewName === 'profile') {
                renderProfileView();
            }
        }

        function setupAuthForm(mode) {
            const title = document.getElementById('auth-title');
            const submitBtn = document.getElementById('auth-submit-btn');
            const switchBtn = document.getElementById('auth-switch-btn');
            const nameGroup = document.getElementById('auth-group-name');

            document.getElementById('auth-name').required = false;

            if (mode === 'register') {
                title.innerText = STATE.lang === 'sq' ? 'Regjistrohu' : 'Register';
                submitBtn.innerText = STATE.lang === 'sq' ? 'Krijo Llogarinë' : 'Register Account';
                switchBtn.innerText = STATE.lang === 'sq' ? 'Keni llogari? Kyçu' : 'Have an account? Log in';
                switchBtn.setAttribute('onclick', "setupAuthForm('login')");
                nameGroup.classList.remove('hidden');
                document.getElementById('auth-name').required = true;
            } else {
                title.innerText = STATE.lang === 'sq' ? 'Kyçu në Platformë' : 'Log In';
                submitBtn.innerText = STATE.lang === 'sq' ? 'Kyçu' : 'Log In';
                switchBtn.innerText = STATE.lang === 'sq' ? 'Nuk keni llogari? Regjistrohu' : "Don't have an account? Sign up";
                switchBtn.setAttribute('onclick', "setupAuthForm('register')");
                nameGroup.classList.add('hidden');
            }
        }

        function toggleAuthMode() {
            const isLogin = document.getElementById('auth-group-name').classList.contains('hidden');
            setupAuthForm(isLogin ? 'register' : 'login');
        }

        function handleQuickDemo() {
            const user = STATE.registeredUsers[0];
            STATE.currentUser = user;
            updateSessionUI();
            navigateTo('app');
            showNotification(t('toast_welcome'));
        }

        function handleAuthSubmit(event) {
            event.preventDefault();
            const isRegister = !document.getElementById('auth-group-name').classList.contains('hidden');
            const email = document.getElementById('auth-email').value.trim();
            const password = document.getElementById('auth-password').value;

            if (isRegister) {
                const name = document.getElementById('auth-name').value;
                const user = {
                    email,
                    password,
                    name,
                    avatar: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80",
                    kmPersonal: 0,
                    joinedRidesCount: 0,
                    bikes: [{ id: Date.now(), model: "Specialized Rockhopper", type: "Mountain Bike (MTB)" }]
                };
                STATE.registeredUsers.push(user);
                STATE.currentUser = user;
                showNotification(STATE.lang === 'sq' ? `Mirësevjen ${name}!` : `Welcome ${name}!`);
            } else {
                const verified = STATE.registeredUsers.find(u => u.email === email && u.password === password);
                if (!verified) {
                    showNotification(STATE.lang === 'sq' ? "Kredencialet janë të gabuara!" : "Invalid credentials!", "error");
                    return;
                }
                STATE.currentUser = verified;
                showNotification(t('toast_welcome'));
            }

            updateSessionUI();
            navigateTo('app');
        }

        function handleLogout() {
            STATE.currentUser = null;
            updateSessionUI();
            navigateTo('landing');
        }

        function updateSessionUI() {
            const avatarBox = document.getElementById('top-avatar-box');
            if (STATE.currentUser) {
                avatarBox.classList.remove('hidden');
                document.getElementById('top-avatar').src = STATE.currentUser.avatar;
            } else {
                avatarBox.classList.add('hidden');
            }
        }

        function initMap() {
            if (map) {
                map.invalidateSize();
                return;
            }

            map = L.map('map', {
                center: DEFAULT_CENTER,
                zoom: 13,
                zoomControl: false,
                attributionControl: false
            });

            L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png').addTo(map);
            markersGroup = L.layerGroup().addTo(map);
            renderMapMarkers();
        }

        function recenterMap() {
            if (map) map.setView(DEFAULT_CENTER, 13, { animate: true, duration: 1.2 });
        }

        function renderMapMarkers() {
            if (!markersGroup) return;
            markersGroup.clearLayers();

            STATE.rides.forEach(ride => {
                if (STATE.activeRideFilter === 'all' || ride.level === STATE.activeRideFilter) {
                    let markerColor = '#10b981'; 
                    if (ride.level === 'Mesatar') markerColor = '#3b82f6'; 
                    if (ride.level === 'Pro') markerColor = '#8b5cf6'; 

                    const icon = L.divIcon({
                        html: `<div class="w-8 h-8 rounded-full border-2 border-[#05070f] flex items-center justify-center text-white text-xs font-bold shadow-lg" style="background-color: ${markerColor}">
                                 <i class="fa-solid fa-bicycle"></i>
                               </div>`,
                        className: 'custom-div-icon',
                        iconSize: [32, 32],
                        iconAnchor: [16, 16]
                    });

                    const popup = `
                        <div class="p-1">
                            <span class="text-[8px] font-extrabold px-1.5 py-0.5 rounded text-slate-950 uppercase" style="background-color: ${markerColor}">
                                ${ride.level}
                            </span>
                            <h4 class="font-bold text-xs text-slate-100 mt-2">${ride.title}</h4>
                            <p class="text-[10px] text-slate-400 mt-1"><i class="fa-solid fa-location-dot"></i> ${ride.locationName}</p>
                        </div>
                    `;

                    L.marker(ride.coordinates, { icon }).bindPopup(popup).addTo(markersGroup);
                }
            });

            STATE.sosAlerts.forEach(sos => {
                const icon = L.divIcon({
                    html: `<div class="w-9 h-9 bg-red-500/20 rounded-full flex items-center justify-center border border-red-500 sos-pulse shadow-lg">
                             <div class="w-4.5 h-4.5 bg-red-500 rounded-full flex items-center justify-center text-[9px] text-white">
                                <i class="fa-solid fa-exclamation"></i>
                             </div>
                           </div>`,
                    className: 'sos-div-icon',
                    iconSize: [36, 36],
                    iconAnchor: [18, 18]
                });

                const popup = `
                    <div class="p-1 text-slate-100">
                        <span class="text-[8px] font-black px-1.5 py-0.5 rounded bg-red-500/25 text-red-400">SOS</span>
                        <h4 class="font-bold text-xs text-red-500 mt-2">${sos.type}</h4>
                        <p class="text-[10px] text-slate-300 mt-1">${sos.locationDesc}</p>
                    </div>
                `;

                L.marker(sos.coordinates, { icon }).bindPopup(popup).addTo(markersGroup);
            });
        }

        function switchSubTab(tabId) {
            document.getElementById('subtab-pane-explore').classList.add('hidden');
            document.getElementById('subtab-pane-create').classList.add('hidden');
            document.getElementById('subtab-pane-sos').classList.add('hidden');

            document.getElementById('subtab-btn-explore').className = "flex-1 py-2 text-center text-xs font-bold rounded-lg text-slate-400 transition-all";
            document.getElementById('subtab-btn-create').className = "flex-1 py-2 text-center text-xs font-bold rounded-lg text-slate-400 transition-all";
            document.getElementById('subtab-btn-sos').className = "flex-1 py-2 text-center text-xs font-bold rounded-lg text-slate-400 transition-all";

            document.getElementById(`subtab-pane-${tabId}`).classList.remove('hidden');
            
            const btn = document.getElementById(`subtab-btn-${tabId}`);
            if (tabId === 'sos') {
                btn.className = "flex-1 py-2 text-center text-xs font-bold rounded-lg bg-red-600 text-white shadow-lg shadow-red-500/20 transition-all";
            } else {
                btn.className = "flex-1 py-2 text-center text-xs font-bold rounded-lg bg-brand-500 text-slate-950 shadow-md transition-all";
            }

            STATE.activeAppSubTab = tabId;
            if (map) map.invalidateSize();
        }

        function setExploreFilter(level) {
            STATE.activeRideFilter = level;
            document.querySelectorAll('.filter-tag').forEach(tag => {
                tag.className = "filter-tag px-2 py-1 rounded bg-slate-950 text-slate-400 text-[10px] font-bold";
            });
            event.currentTarget.className = "filter-tag active px-2 py-1 rounded bg-brand-500 text-slate-950 text-[10px] font-bold";

            renderRidesList();
            renderMapMarkers();
        }

        function handleSearch() {
            STATE.searchQuery = document.getElementById('ride-search').value.toLowerCase().trim();
            renderRidesList();
        }

        function openQRModal(dataText, descText) {
            document.getElementById('qr-modal').classList.remove('hidden');
            document.getElementById('qr-desc').innerText = descText;

            new QRious({
                element: document.getElementById('qr-canvas'),
                value: dataText,
                size: 160,
                background: '#ffffff',
                foreground: '#090d16',
                level: 'H'
            });
        }

        function closeQRModal() {
            document.getElementById('qr-modal').classList.add('hidden');
        }

        function copyQRLink() {
            const dummy = document.createElement("input");
            document.body.appendChild(dummy);
            dummy.value = window.location.href;
            dummy.select();
            document.execCommand("copy");
            document.body.removeChild(dummy);
            showNotification(STATE.lang === 'sq' ? "Linku u kopjua!" : "Link copied!");
        }

        function shareRideQR(rideId) {
            const ride = STATE.rides.find(r => r.id === rideId);
            if (!ride) return;
            const link = `https://ciklisot.com/join/ride-${ride.id}`;
            const desc = STATE.lang === 'sq' 
                ? `Skano për t'u bashkuar me ${ride.hostName} në udhëtimin "${ride.title}"!` 
                : `Scan to join ${ride.hostName} on "${ride.title}" ride event!`;
            openQRModal(link, desc);
        }

        function shareProfileQR() {
            if (!STATE.currentUser) return;
            const link = `https://ciklisot.com/user/${STATE.currentUser.name.replace(/\s+/g, '').toLowerCase()}`;
            const desc = STATE.lang === 'sq'
                ? `Skano për të vizituar profilin tim çiklist në CikliSot!`
                : `Scan to explore my cyclist profile on CikliSot!`;
            openQRModal(link, desc);
        }

        // Dynamic QR code of current browser URL to open directly on a real phone
        function openAppQR() {
            let currentUrl = window.location.href;
            let isLocalFile = currentUrl.startsWith('file://');
            
            let desc = t('phone_qr_desc');
            if (isLocalFile) {
                desc = t('local_file_err');
            }
            
            openQRModal(currentUrl, desc);
        }

        function renderRidesList() {
            const container = document.getElementById('rides-list-container');
            container.innerHTML = '';

            const filtered = STATE.rides.filter(ride => {
                const levelMatch = STATE.activeRideFilter === 'all' || ride.level === STATE.activeRideFilter;
                const searchMatch = ride.title.toLowerCase().includes(STATE.searchQuery) || 
                                    ride.locationName.toLowerCase().includes(STATE.searchQuery) ||
                                    ride.hostName.toLowerCase().includes(STATE.searchQuery);
                return levelMatch && searchMatch;
            });

            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-8 bg-slate-900/30 rounded-2xl border border-dashed border-white/5">
                        <i class="fa-solid fa-bicycle text-slate-600 text-2xl mb-1.5 block"></i>
                        <span class="text-[10px] text-slate-400 font-bold">Nuk u gjet asnjë rrugëtim.</span>
                    </div>
                `;
                return;
            }

            filtered.forEach(ride => {
                let diffBadge = "bg-emerald-500/15 text-emerald-400 border border-emerald-500/25";
                if (ride.level === "Mesatar") diffBadge = "bg-blue-500/15 text-blue-400 border border-blue-500/25";
                if (ride.level === "Pro") diffBadge = "bg-purple-500/15 text-purple-400 border border-purple-500/25";

                const card = document.createElement('div');
                card.className = `bg-slate-900 border ${ride.hasJoined ? 'border-brand-500/30' : 'border-white/5'} p-4 rounded-2xl flex flex-col gap-3.5 shadow-lg relative`;
                
                card.innerHTML = `
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-2.5">
                            <img src="${ride.hostAvatar}" class="w-8 h-8 rounded-xl object-cover">
                            <div>
                                <h4 class="font-extrabold text-xs text-slate-200">${ride.title}</h4>
                                <span class="text-[9px] text-slate-500">Nga <span class="font-semibold text-slate-400">${ride.hostName}</span></span>
                            </div>
                        </div>
                        <span class="text-[8px] font-extrabold px-2 py-0.5 rounded-full uppercase ${diffBadge}">
                            ${t('level_' + (ride.level === 'Mesatar' ? 'med' : ride.level === 'Pro' ? 'pro' : 'beg'))}
                        </span>
                    </div>

                    <div class="grid grid-cols-3 gap-1 bg-slate-950 p-2 rounded-xl text-center border border-white/5">
                        <div>
                            <span class="text-[8px] text-slate-500 block font-bold uppercase">${STATE.lang === 'sq' ? 'Ora' : 'Time'}</span>
                            <span class="text-[10px] font-black text-slate-300">${ride.time}</span>
                        </div>
                        <div>
                            <span class="text-[8px] text-slate-500 block font-bold uppercase">${STATE.lang === 'sq' ? 'KM' : 'Distance'}</span>
                            <span class="text-[10px] font-black text-slate-300">${ride.distance} KM</span>
                        </div>
                        <div>
                            <span class="text-[8px] text-slate-500 block font-bold uppercase">${STATE.lang === 'sq' ? 'Pjesë' : 'Joined'}</span>
                            <span class="text-[10px] font-black text-brand-500">${ride.membersJoined}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-white/5 pt-3">
                        <div class="flex gap-3">
                            <button onclick="panToRide([${ride.coordinates.join(',')}])" class="text-[10px] font-bold text-slate-400 hover:text-brand-500 flex items-center gap-1">
                                <i class="fa-solid fa-location-crosshairs"></i> Harta
                            </button>
                            <button onclick="shareRideQR(${ride.id})" class="text-[10px] font-bold text-slate-400 hover:text-brand-500 flex items-center gap-1">
                                <i class="fa-solid fa-qrcode"></i> Share
                            </button>
                        </div>
                        
                        <button onclick="toggleJoinRide(${ride.id})" class="px-3 py-1.5 rounded-lg text-[9px] font-black transition-all ${
                            ride.hasJoined 
                            ? 'bg-brand-500/10 text-brand-500 border border-brand-500/20' 
                            : 'bg-brand-500 text-slate-950 font-black'
                        }">
                            ${ride.hasJoined ? '✓ Jam Pjesë' : '+ Bashkohu'}
                        </button>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        function panToRide(coords) {
            if (map) {
                map.setView(coords, 15, { animate: true, duration: 1 });
                document.querySelector('main').scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function toggleJoinRide(id) {
            const ride = STATE.rides.find(r => r.id === id);
            if (!ride) return;

            if (ride.hasJoined) {
                ride.membersJoined--;
                ride.hasJoined = false;
                if (STATE.currentUser) {
                    STATE.currentUser.kmPersonal = Math.max(0, STATE.currentUser.kmPersonal - ride.distance);
                    STATE.currentUser.joinedRidesCount = Math.max(0, STATE.currentUser.joinedRidesCount - 1);
                }
                STATE.communityKmTotal = Math.max(0, STATE.communityKmTotal - ride.distance);
                showNotification(t('toast_leave'), 'info');
            } else {
                ride.membersJoined++;
                ride.hasJoined = true;
                if (STATE.currentUser) {
                    STATE.currentUser.kmPersonal += ride.distance;
                    STATE.currentUser.joinedRidesCount += 1;
                }
                STATE.communityKmTotal += ride.distance;
                showNotification(t('toast_join'));
            }

            updateChallenge();
            renderRidesList();
            renderMapMarkers();
        }

        function updateChallenge() {
            document.getElementById('challenge-current-km').innerText = STATE.communityKmTotal.toLocaleString();
            
            const pct = Math.min(100, Math.round((STATE.communityKmTotal / 2000) * 100));
            document.getElementById('challenge-percentage').innerText = `${pct}%`;
            document.getElementById('challenge-bar').style.width = `${pct}%`;

            document.getElementById('stat-km').innerText = STATE.communityKmTotal.toLocaleString();
            document.getElementById('stat-live').innerText = STATE.rides.length;
        }

        function handleCreateRide(event) {
            event.preventDefault();

            const title = document.getElementById('ride-title').value;
            const time = document.getElementById('ride-time').value;
            const distance = parseInt(document.getElementById('ride-distance').value);
            const level = document.getElementById('ride-level').value;
            const locationName = document.getElementById('ride-location-name').value;

            const latShift = (Math.random() - 0.5) * 0.035;
            const lngShift = (Math.random() - 0.5) * 0.035;
            const coordinates = [DEFAULT_CENTER[0] + latShift, DEFAULT_CENTER[1] + lngShift];

            const newRide = {
                id: Date.now(),
                title,
                time,
                distance,
                level,
                locationName,
                hostName: STATE.currentUser ? STATE.currentUser.name : "Guest",
                hostAvatar: STATE.currentUser ? STATE.currentUser.avatar : "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80",
                membersJoined: 1,
                hasJoined: true,
                coordinates
            };

            STATE.rides.unshift(newRide);

            if (STATE.currentUser) {
                STATE.currentUser.kmPersonal += distance;
                STATE.currentUser.joinedRidesCount += 1;
            }
            STATE.communityKmTotal += distance;

            document.getElementById('create-ride-form').reset();
            switchSubTab('explore');
            updateChallenge();
            renderRidesList();
            renderMapMarkers();

            panToRide(coordinates);
            showNotification(t('toast_ride_created'));
        }

        function handleTriggerSOS(event) {
            event.preventDefault();

            const type = document.getElementById('sos-type').value;
            const locDesc = document.getElementById('sos-loc-desc').value;

            const latShift = (Math.random() - 0.5) * 0.025;
            const lngShift = (Math.random() - 0.5) * 0.025;
            const coordinates = [DEFAULT_CENTER[0] + latShift, DEFAULT_CENTER[1] + lngShift];

            const newSos = {
                id: Date.now(),
                type,
                description: STATE.lang === 'sq' ? "Nevojiten vegla rrugore urgjente për ndihmë." : "Emergency roadside tools needed for mechanical support.",
                locationDesc: locDesc,
                sender: STATE.currentUser ? `${STATE.currentUser.name} (Ti)` : "Guest",
                senderAvatar: STATE.currentUser ? STATE.currentUser.avatar : "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80",
                time: STATE.lang === 'sq' ? "Sapo tani" : "Just now",
                coordinates
            };

            STATE.sosAlerts.unshift(newSos);
            document.getElementById('sos-loc-desc').value = '';

            renderSOSList();
            renderMapMarkers();

            panToRide(coordinates);
            showNotification(t('toast_sos_created'), 'warning');
        }

        function resolveSOS(id) {
            STATE.sosAlerts = STATE.sosAlerts.filter(s => s.id !== id);
            renderSOSList();
            renderMapMarkers();
            showNotification(t('toast_sos_resolve'));
        }

        function renderSOSList() {
            const container = document.getElementById('sos-alerts-list');
            container.innerHTML = '';

            if (STATE.sosAlerts.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-4 bg-slate-900/30 rounded-xl border border-white/5">
                        <span class="text-[9px] text-slate-500 font-bold">${STATE.lang === 'sq' ? 'Ska alarme aktive.' : 'No active alerts.'}</span>
                    </div>
                `;
                return;
            }

            STATE.sosAlerts.forEach(sos => {
                const item = document.createElement('div');
                item.className = "bg-red-500/5 p-3 rounded-xl border border-red-500/20 flex flex-col gap-2";
                item.innerHTML = `
                    <div class="flex justify-between items-center">
                        <div class="flex items-center gap-2">
                            <img src="${sos.senderAvatar}" class="w-6 h-6 rounded-lg object-cover">
                            <span class="text-[10px] font-bold text-slate-200">${sos.sender}</span>
                        </div>
                        <span class="text-[8px] font-black bg-red-600/20 text-red-500 px-2 py-0.5 rounded uppercase">${sos.type}</span>
                    </div>
                    <p class="text-[9px] text-slate-400 font-semibold leading-relaxed">${sos.description}</p>
                    <p class="text-[9px] text-slate-300 font-bold"><i class="fa-solid fa-location-dot text-red-500"></i> ${sos.locationDesc}</p>
                    
                    <div class="flex justify-between items-center pt-2 border-t border-white/5 mt-1">
                        <button onclick="panToRide([${sos.coordinates.join(',')}])" class="text-[8px] font-black text-slate-400 hover:text-red-500 flex items-center gap-1">
                            <i class="fa-solid fa-map-pin"></i> Vendi
                        </button>
                        <button onclick="resolveSOS(${sos.id})" class="text-[8px] font-black bg-brand-500 text-slate-950 px-2.5 py-1 rounded">
                            ${STATE.lang === 'sq' ? 'Ndihmoj Unë' : 'I will assist'}
                        </button>
                    </div>
                `;
                container.appendChild(item);
            });
        }

        function renderLeaderboard() {
            const container = document.getElementById('leaderboard-items-container');
            container.innerHTML = '';

            let data = [
                { name: "Lina Berisha", avatar: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80", km: 175, type: "Pro" },
                { name: "Arbër Gashi", avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80", km: 128, type: "Mesatar" },
                { name: "Valon S.", avatar: "https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=100&q=80", km: 92, type: "Fillestar" }
            ];

            if (STATE.currentUser) {
                const match = data.find(u => u.name === STATE.currentUser.name);
                if (match) {
                    match.km = STATE.currentUser.kmPersonal;
                } else {
                    data.push({
                        name: STATE.currentUser.name,
                        avatar: STATE.currentUser.avatar,
                        km: STATE.currentUser.kmPersonal,
                        type: "Çiklist"
                    });
                }
            }

            data.sort((a, b) => b.km - a.km);

            data.forEach((user, index) => {
                const isMe = STATE.currentUser && user.name === STATE.currentUser.name;
                const row = document.createElement('div');
                row.className = `p-3 rounded-xl border ${isMe ? 'bg-brand-500/10 border-brand-500/20' : 'bg-slate-950 border-white/5'} flex items-center justify-between shadow-sm`;
                row.innerHTML = `
                    <div class="flex items-center gap-3">
                        <span class="text-[10px] font-black text-slate-500 w-4 text-center">${index + 1}</span>
                        <img src="${user.avatar}" class="w-8 h-8 rounded-xl object-cover">
                        <div>
                            <h4 class="font-bold text-xs text-slate-200">${user.name} ${isMe ? '(Ti)' : ''}</h4>
                            <span class="text-[8px] text-slate-500 font-bold uppercase tracking-wider">${user.type}</span>
                        </div>
                    </div>
                    <span class="text-xs font-black text-brand-500">${user.km} KM</span>
                `;
                container.appendChild(row);
            });
        }

        function renderProfileView() {
            if (!STATE.currentUser) return;

            document.getElementById('profile-card-name').innerText = STATE.currentUser.name;
            document.getElementById('profile-card-avatar').src = STATE.currentUser.avatar;
            document.getElementById('profile-stat-km').innerText = STATE.currentUser.kmPersonal;
            document.getElementById('profile-stat-joined').innerText = STATE.currentUser.joinedRidesCount;

            renderBikesList();
        }

        function renderBikesList() {
            const container = document.getElementById('garage-bikes-container');
            container.innerHTML = '';

            if (!STATE.currentUser.bikes || STATE.currentUser.bikes.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-4 bg-slate-950 rounded-xl border border-white/5 text-[9px] text-slate-500 font-bold">
                        Ska biçikleta në garazh.
                    </div>
                `;
                return;
            }

            STATE.currentUser.bikes.forEach(bike => {
                const item = document.createElement('div');
                item.className = "bg-slate-950 p-3 rounded-xl border border-white/5 flex items-center justify-between";
                item.innerHTML = `
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-brand-500/10 flex items-center justify-center text-brand-500 text-sm">
                            <i class="fa-solid fa-bicycle"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs text-slate-200">${bike.model}</h4>
                            <span class="text-[9px] text-slate-500">${bike.type}</span>
                        </div>
                    </div>
                    <button onclick="removeBike(${bike.id})" class="text-red-500/70 hover:text-red-500 transition text-xs p-1">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                `;
                container.appendChild(item);
            });
        }

        function handleAddBike(event) {
            event.preventDefault();
            const model = document.getElementById('bike-model').value;
            const type = document.getElementById('bike-type').value;

            STATE.currentUser.bikes.push({
                id: Date.now(),
                model,
                type
            });

            document.getElementById('bike-model').value = '';
            renderBikesList();
            showNotification(STATE.lang === 'sq' ? "Biçikleta u shtua!" : "Bike registered successfully!");
        }

        function removeBike(id) {
            STATE.currentUser.bikes = STATE.currentUser.bikes.filter(b => b.id !== id);
            renderBikesList();
            showNotification(STATE.lang === 'sq' ? "Biçikleta u largua!" : "Bike removed!");
        }

        window.addEventListener('DOMContentLoaded', () => {
            updateSessionUI();
            updateChallenge();
            renderRidesList();
            renderSOSList();
            updateDOMTranslations();

            navigateTo('landing');
        });

        // =========================================================================
        // === FUNDI I app.js ======================================================
        // =========================================================================
    </script>
</body>
</html>