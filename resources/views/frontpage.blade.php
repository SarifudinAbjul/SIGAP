<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIGAP-TB | Skrining & Informasi TBC Mandiri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Space Grotesk', 'sans-serif'],
                        body: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --primary: #0F766E;
            --primary-light: #14B8A6;
            --primary-lighter: #99F6E4;
            --primary-dark: #115E59;
            --accent: #D97706;
            --accent-light: #FBBF24;
            --bg: #F0FDFA;
            --card: #FFFFFF;
            --text: #1E293B;
            --muted: #64748B;
            --border: #D1E7E4;
            --risk-low: #059669;
            --risk-medium: #D97706;
            --risk-high: #DC2626;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            background: var(--bg);
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Space Grotesk', sans-serif;
        }

        .view {
            display: none;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .view.active {
            display: block;
            opacity: 1;
        }

        /* Modern Glassmorphism Utility */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        /* Modern Background Blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            pointer-events: none;
            animation: blobMove 20s infinite alternate ease-in-out;
        }

        .blob-1 {
            width: 600px;
            height: 600px;
            background: var(--primary-lighter);
            top: -150px;
            left: -150px;
        }

        .blob-2 {
            width: 500px;
            height: 500px;
            background: rgba(251, 191, 36, 0.3);
            bottom: -100px;
            right: -100px;
            animation-delay: -5s;
        }

        .blob-3 {
            width: 400px;
            height: 400px;
            background: rgba(20, 184, 166, 0.2);
            top: 40%;
            left: 40%;
            animation-delay: -10s;
        }

        @keyframes blobMove {
            0% {
                transform: translate(0, 0) scale(1) rotate(0deg);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1) rotate(10deg);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9) rotate(-5deg);
            }

            100% {
                transform: translate(10px, -20px) scale(1.05) rotate(5deg);
            }
        }

        /* Floating Animation for Jumbotron */
        @keyframes float {
            0% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(5deg);
            }

            100% {
                transform: translateY(0px) rotate(0deg);
            }
        }

        .float-anim {
            animation: float 6s ease-in-out infinite;
        }

        .float-anim-delay-1 {
            animation: float 8s ease-in-out infinite reverse;
        }

        .float-anim-delay-2 {
            animation: float 7s ease-in-out 2s infinite;
        }

        /* Buttons Modern */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: #fff;
            border: none;
            padding: 14px 28px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Space Grotesk', sans-serif;
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(15, 118, 110, 0.35);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid rgba(15, 118, 110, 0.3);
            padding: 12px 26px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Space Grotesk', sans-serif;
        }

        .btn-outline:hover {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.2);
        }

        .btn-ya {
            background: #FEF2F2;
            color: var(--risk-high);
            border: 2px solid #FECACA;
            padding: 16px 32px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Space Grotesk', sans-serif;
            min-width: 140px;
        }

        .btn-ya:hover,
        .btn-ya.selected {
            background: var(--risk-high);
            color: #fff;
            border-color: var(--risk-high);
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.2);
        }

        .btn-tidak {
            background: #F0FDF4;
            color: var(--risk-low);
            border: 2px solid #BBF7D0;
            padding: 16px 32px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Space Grotesk', sans-serif;
            min-width: 140px;
        }

        .btn-tidak:hover,
        .btn-tidak.selected {
            background: var(--risk-low);
            color: #fff;
            border-color: var(--risk-low);
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.2);
        }

        /* Cards & Inputs */
        .card {
            background: var(--card);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 30px rgba(15, 118, 110, 0.05);
        }

        .input-field {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #fff;
            color: var(--text);
        }

        .input-field:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.1);
        }

        .input-field::placeholder {
            color: #94A3B8;
        }

        .field-label {
            display: block;
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text);
            margin-bottom: 8px;
        }

        /* Progress & Steps */
        .progress-track {
            width: 100%;
            height: 10px;
            background: #E2E8F0;
            border-radius: 5px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-light), var(--primary-dark));
            border-radius: 5px;
            transition: width 0.5s ease;
        }

        .step-dot {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            font-family: 'Space Grotesk';
        }

        .step-dot.active {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 0 0 6px rgba(20, 184, 166, 0.2);
        }

        .step-dot.done {
            background: var(--risk-low);
            color: #fff;
        }

        .step-dot.pending {
            background: #E2E8F0;
            color: var(--muted);
        }

        .step-line {
            height: 4px;
            flex: 1;
            background: #E2E8F0;
            border-radius: 2px;
            transition: background 0.3s;
        }

        .step-line.done {
            background: var(--risk-low);
        }

        /* Result Styles */
        .gauge-circle {
            transition: stroke-dashoffset 1.5s ease;
        }

        @keyframes pulseRisk {

            0%,
            100% {
                transform: scale(1)
            }

            50% {
                transform: scale(1.02)
            }
        }

        .pulse-risk {
            animation: pulseRisk 1.8s ease-in-out infinite;
        }

        .risk-banner {
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .risk-banner.low {
            background: linear-gradient(135deg, #ECFDF5, #D1FAE5);
            border: 2px solid #A7F3D0;
        }

        .risk-banner.medium {
            background: linear-gradient(135deg, #FFFBEB, #FEF3C7);
            border: 2px solid #FDE68A;
        }

        .risk-banner.high {
            background: linear-gradient(135deg, #FEF2F2, #FEE2E2);
            border: 2px solid #FECACA;
        }

        .result-section {
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.25rem;
        }

        .result-section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 6px 16px;
            font-size: 0.88rem;
        }

        .info-grid .label {
            color: var(--muted);
            font-weight: 500;
            white-space: nowrap;
        }

        .info-grid .value {
            font-weight: 700;
            color: var(--text);
        }

        .finding-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 6px 0;
            font-size: 0.88rem;
        }

        .finding-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-top: 6px;
            flex-shrink: 0;
        }

        .rec-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 8px 0;
            font-size: 0.88rem;
        }

        .rec-num {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.7rem;
            flex-shrink: 0;
        }

        .disclaimer-box {
            background: #FEF3C7;
            border: 1px solid #FDE68A;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            font-size: 0.78rem;
            color: #92400E;
            margin-bottom: 1.5rem;
        }

        /* Cards & Location */
        .edu-card {
            background: #fff;
            border-radius: 20px;
            border: 1px solid var(--border);
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .edu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(15, 118, 110, 0.1);
        }

        .location-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.25rem;
            transition: all 0.3s ease;
        }

        .location-card:hover {
            border-color: var(--primary-light);
            background: #F0FDFA;
            transform: translateY(-4px);
        }

        .filter-btn {
            padding: 8px 20px;
            border-radius: 50px;
            border: 1px solid var(--border);
            background: #fff;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Space Grotesk';
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.2);
        }

        /* Animations */
        .toast {
            padding: 16px 22px;
            border-radius: 14px;
            color: #fff;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            animation: toastIn 0.4s ease, toastOut 0.4s ease 3s forwards;
            max-width: 380px;
        }

        @keyframes toastIn {
            from {
                transform: translateX(100%);
                opacity: 0
            }

            to {
                transform: translateX(0);
                opacity: 1
            }
        }

        @keyframes toastOut {
            from {
                opacity: 1
            }

            to {
                opacity: 0;
                transform: translateX(40px)
            }
        }

        .toast-success {
            background: var(--risk-low);
        }

        .toast-error {
            background: var(--risk-high);
        }

        .toast-warning {
            background: var(--risk-medium);
        }

        .toast-info {
            background: var(--primary);
        }

        @keyframes slideInRight {
            from {
                transform: translateX(60px);
                opacity: 0
            }

            to {
                transform: translateX(0);
                opacity: 1
            }
        }

        @keyframes slideInLeft {
            from {
                transform: translateX(-60px);
                opacity: 0
            }

            to {
                transform: translateX(0);
                opacity: 1
            }
        }

        .slide-in-right {
            animation: slideInRight 0.4s ease;
        }

        .slide-in-left {
            animation: slideInLeft 0.4s ease;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .blob {
                display: none !important;
            }

            body {
                background: #fff;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }

        @media (max-width: 640px) {

            .btn-ya,
            .btn-tidak {
                min-width: 110px;
                padding: 12px 20px;
                font-size: 1rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 2px 0;
            }
        }
    </style>
</head>

<body>
    <!-- TOAST -->
    <div id="toast-container" class="fixed top-4 right-4 z-[60] flex flex-col gap-3" aria-live="polite"></div>

    <!-- NAVBAR -->
    <nav id="navbar" class="glass sticky top-0 z-40 no-print shadow-sm" style="display:none;">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <button onclick="backToHome()" class="flex items-center gap-2 hover:opacity-80 transition">
                <i class="fa-solid fa-shield-virus text-2xl" style="color:var(--primary)"></i>
                <span class="font-display font-bold text-xl" style="color:var(--primary)">SIGAP-TB</span>
            </button>
            <div class="flex items-center gap-3 sm:gap-5">
                <div id="nav-guest" style="display:none;">
                    <a href="{{ route('login') }}"
                        class="text-sm font-semibold text-gray-500 hover:text-teal-700 transition hidden sm:block">Masuk</a>
                </div>
                <div id="nav-user" style="display:none;" class="flex items-center gap-3">
                    <span class="text-sm font-semibold text-gray-600 hidden sm:block">Halo, <span id="nav-username"
                            class="text-teal-700"></span></span>
                    <a href="/admin/dashboard"
                        class="text-sm font-semibold text-teal-600 hover:text-teal-800 transition hidden sm:block"><i
                            class="fa-solid fa-gauge mr-1"></i>Dashboard</a>
                    <button onclick="logout()"
                        class="text-sm font-semibold text-red-500 hover:text-red-700 transition"><i
                            class="fa-solid fa-right-from-bracket mr-1"></i><span
                            class="hidden sm:inline">Keluar</span></button>
                </div>
                <button onclick="startScreening()" class="btn-primary text-sm !py-2 !px-5 !text-xs !rounded-full"><i
                        class="fa-solid fa-plus mr-1"></i>Skrining Baru</button>
            </div>
        </div>
    </nav>

    <!-- ===== LANDING ===== -->
    <div id="view-landing" class="view active">
        <div class="relative min-h-screen overflow-hidden">
            <div class="blob blob-1"></div>
            <div class="blob blob-2"></div>
            <div class="blob blob-3"></div>

            <!-- Header -->
            <header class="relative z-10 flex items-center justify-between px-6 sm:px-10 py-6 max-w-7xl mx-auto">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-shield-virus text-3xl" style="color:var(--primary)"></i>
                    <span class="font-display font-bold text-2xl" style="color:var(--primary)">SIGAP-TB</span>
                </div>
                <div id="landing-auth-guest" class="flex gap-3">
                    <a href="{{ route('login') }}"
                        class="btn-outline text-sm !py-2 !px-5 !rounded-full !border-gray-300">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="btn-primary text-sm !py-2 !px-5 !rounded-full">Daftar</a>
                </div>
                <div id="landing-auth-user" style="display:none;" class="flex items-center gap-4">
                    <span class="text-sm font-semibold text-gray-600">Halo, <span id="landing-username"
                            class="font-bold" style="color:var(--primary)"></span></span>
                    <a href="/admin/dashboard"
                        class="btn-primary text-sm !py-2 !px-5 !rounded-full">Dashboard</a>
                    <button onclick="logout()"
                        class="btn-outline text-sm !py-2 !px-5 !rounded-full !border-red-300 !text-red-500 hover:!bg-red-500 hover:!text-white">Keluar</button>
                </div>
            </header>

            <!-- Hero / Jumbotron Modernized -->
            <main class="relative z-10 max-w-7xl mx-auto px-6 sm:px-10 pt-8 sm:pt-16 pb-20">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <div class="inline-flex items-center gap-2 glass rounded-full px-5 py-2 mb-8 shadow-sm">
                            <span class="w-2.5 h-2.5 bg-teal-500 rounded-full animate-pulse"></span>
                            <span class="text-sm font-semibold text-teal-800">Layanan Skrining Mandiri</span>
                        </div>
                        <h1 class="font-display text-5xl sm:text-6xl lg:text-7xl font-bold leading-tight mb-6 tracking-tight"
                            style="color:var(--primary-dark)">
                            Cek Risiko TBC<br><span style="color:var(--accent)">Secara Mandiri</span>
                        </h1>
                        <p class="text-lg text-gray-600 mb-10 max-w-lg leading-relaxed">Deteksi dini Tuberkulosis dengan
                            kuesioner singkat. Cek risiko Anda dalam 5 menit dan dapatkan rekomendasi lokasi fasyankes
                            terdekat.</p>
                        <div class="flex flex-wrap gap-4 mb-12">
                            <button onclick="startScreening()" class="btn-primary text-lg !px-10 !py-5 !rounded-2xl">
                                <i class="fa-solid fa-heart-pulse mr-2"></i>Mulai Skrining
                            </button>
                            <a href="#section-fasyankes"
                                class="btn-outline text-lg !px-10 !py-5 !rounded-2xl inline-flex items-center gap-2">
                                <i class="fa-solid fa-location-dot"></i> Cari Fasyankes
                            </a>
                        </div>
                        <div class="flex gap-10 max-w-md">
                            <div>
                                <div class="font-display font-bold text-4xl" style="color:var(--primary)">16</div>
                                <div class="text-sm text-gray-500 font-medium mt-1">Pertanyaan</div>
                            </div>
                            <div>
                                <div class="font-display font-bold text-4xl" style="color:var(--primary)">5</div>
                                <div class="text-sm text-gray-500 font-medium mt-1">Menit</div>
                            </div>
                            <div>
                                <div class="font-display font-bold text-4xl" style="color:var(--primary)">PDF</div>
                                <div class="text-sm text-gray-500 font-medium mt-1">Download</div>
                            </div>
                        </div>
                    </div>

                    <!-- Jumbotron Visual - Modern Glass UI -->
                    <div class="hidden lg:flex items-center justify-center relative h-[500px]">
                        <!-- Floating Elements -->
                        <div class="absolute top-0 right-0 float-anim z-20">
                            <div class="glass p-4 rounded-2xl shadow-lg rotate-6">
                                <i class="fa-solid fa-lungs text-4xl text-teal-600"></i>
                            </div>
                        </div>
                        <div class="absolute bottom-20 left-0 float-anim-delay-1 z-20">
                            <div class="glass p-4 rounded-2xl shadow-lg -rotate-6">
                                <i class="fa-solid fa-shield-virus text-4xl text-amber-500"></i>
                            </div>
                        </div>
                        <div class="absolute top-1/2 right-10 float-anim-delay-2 z-20">
                            <div class="glass p-3 rounded-xl shadow-lg -rotate-3">
                                <i class="fa-solid fa-syringe text-2xl text-green-600"></i>
                            </div>
                        </div>

                        <!-- Center Glass Card -->
                        <div
                            class="glass rounded-3xl p-8 shadow-2xl border border-white/40 relative z-10 w-80 transform hover:scale-105 transition-all duration-500">
                            <div class="flex items-center gap-4 mb-6">
                                <div
                                    class="w-14 h-14 bg-teal-100 rounded-2xl flex items-center justify-center shadow-inner">
                                    <i class="fa-solid fa-user-doctor text-2xl text-teal-700"></i>
                                </div>
                                <div>
                                    <h3 class="font-display font-bold text-lg text-slate-800">Status Skrining</h3>
                                    <p class="text-sm text-slate-500">Lindungi diri Anda</p>
                                </div>
                            </div>
                            <div class="bg-slate-100/80 rounded-xl p-4 mb-5">
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-slate-600 font-medium">Risiko TBC</span>
                                    <span class="font-bold text-green-600">Rendah</span>
                                </div>
                                <div class="w-full h-3 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full w-1/4 bg-gradient-to-r from-teal-400 to-green-500 rounded-full">
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <div class="flex-1 bg-white/80 rounded-xl p-3 text-center shadow-sm">
                                    <i class="fa-solid fa-clipboard-list text-teal-600 mb-1"></i>
                                    <div class="text-xs text-slate-700 font-bold">16 Poin</div>
                                </div>
                                <div class="flex-1 bg-white/80 rounded-xl p-3 text-center shadow-sm">
                                    <i class="fa-solid fa-clock text-amber-600 mb-1"></i>
                                    <div class="text-xs text-slate-700 font-bold">5 Menit</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <!-- Sisa kode (Edukasi, Fasyankes, Footer, dll) tetap sama, hanya styling tombol/card disesuaikan sedikit -->
        <!-- ===== INFO TBC SECTION ===== -->
        <section class="py-20 sm:py-28 bg-white relative z-10">
            <div class="max-w-7xl mx-auto px-6 sm:px-10">
                <div class="text-center mb-16">
                    <span class="text-sm font-bold uppercase tracking-widest"
                        style="color:var(--accent)">Edukasi</span>
                    <h2 class="font-display text-4xl sm:text-5xl font-bold mt-3 tracking-tight"
                        style="color:var(--primary-dark)">Pahami Tuberkulosis</h2>
                    <p class="text-gray-500 mt-4 max-w-xl mx-auto text-lg">Kenali penyebab, gejala, dan cara pencegahan
                        TBC untuk melindungi diri dan keluarga Anda.</p>
                </div>

                <!-- Apa itu TBC -->
                <div class="grid lg:grid-cols-2 gap-10 mb-16 items-center">
                    <div class="edu-card bg-gradient-to-br from-teal-50 to-white border-none shadow-xl">
                        <div
                            class="w-16 h-16 rounded-2xl bg-teal-100 flex items-center justify-center mb-5 shadow-inner">
                            <i class="fa-solid fa-virus text-3xl" style="color:var(--primary)"></i>
                        </div>
                        <h3 class="font-display text-2xl font-bold mb-4" style="color:var(--primary-dark)">Apa Itu
                            TBC?</h3>
                        <p class="text-gray-600 leading-relaxed mb-4">Tuberkulosis (TBC) adalah penyakit menular yang
                            disebabkan oleh bakteri <em>Mycobacterium tuberculosis</em>. Bakteri ini biasanya menyerang
                            paru-paru, tetapi dapat juga memengaruhi organ tubuh lainnya.</p>
                        <p class="text-gray-600 leading-relaxed">TBC merupakan salah satu penyakit menular yang paling
                            banyak menyebabkan kematian di dunia. Namun, TBC dapat disembuhkan jika terdeteksi dini dan
                            diobati dengan tepat.</p>
                    </div>
                    <div class="grid grid-cols-2 gap-5">
                        <div class="edu-card text-center hover:shadow-lg">
                            <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-lungs text-xl text-red-500"></i>
                            </div>
                            <h4 class="font-bold text-sm mb-1">Menyerang Paru-Paru</h4>
                            <p class="text-xs text-gray-500">Infeksi utama di saluran pernapasan</p>
                        </div>
                        <div class="edu-card text-center hover:shadow-lg">
                            <div
                                class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-wind text-xl text-amber-500"></i>
                            </div>
                            <h4 class="font-bold text-sm mb-1">Udara Droplet</h4>
                            <p class="text-xs text-gray-500">Penularan melalui udara</p>
                        </div>
                        <div class="edu-card text-center hover:shadow-lg">
                            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-shield-virus text-xl text-blue-500"></i>
                            </div>
                            <h4 class="font-bold text-sm mb-1">Bisa Dicegah</h4>
                            <p class="text-xs text-gray-500">Vaksinasi BCG & hidup sehat</p>
                        </div>
                        <div class="edu-card text-center hover:shadow-lg">
                            <div
                                class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-syringe text-xl text-green-600"></i>
                            </div>
                            <h4 class="font-bold text-sm mb-1">Bisa Disembuhkan</h4>
                            <p class="text-xs text-gray-500">Pengobatan OAT rutin</p>
                        </div>
                    </div>
                </div>

                <!-- Gejala & Penularan -->
                <div class="grid lg:grid-cols-2 gap-10 mb-16">
                    <div class="edu-card border-l-4 border-red-400 shadow-md">
                        <h3 class="font-display text-xl font-bold mb-5 text-red-600 flex items-center gap-2"><i
                                class="fa-solid fa-stethoscope"></i> Gejala TBC</h3>
                        <div class="space-y-4">
                            <div class="flex items-start gap-3"><i
                                    class="fa-solid fa-circle-dot text-red-400 mt-1 text-xs"></i><span
                                    class="text-gray-700 text-sm">Batuk berdahak lebih dari 2 minggu</span></div>
                            <div class="flex items-start gap-3"><i
                                    class="fa-solid fa-circle-dot text-red-400 mt-1 text-xs"></i><span
                                    class="text-gray-700 text-sm">Batuk berdarah atau dahak bercampur darah</span>
                            </div>
                            <div class="flex items-start gap-3"><i
                                    class="fa-solid fa-circle-dot text-red-400 mt-1 text-xs"></i><span
                                    class="text-gray-700 text-sm">Demam berkepanjangan (lebih dari 1 minggu)</span>
                            </div>
                            <div class="flex items-start gap-3"><i
                                    class="fa-solid fa-circle-dot text-red-400 mt-1 text-xs"></i><span
                                    class="text-gray-700 text-sm">Keringat malam tanpa aktivitas fisik</span></div>
                            <div class="flex items-start gap-3"><i
                                    class="fa-solid fa-circle-dot text-red-400 mt-1 text-xs"></i><span
                                    class="text-gray-700 text-sm">Penurunan berat badan tanpa sebab jelas</span></div>
                            <div class="flex items-start gap-3"><i
                                    class="fa-solid fa-circle-dot text-red-400 mt-1 text-xs"></i><span
                                    class="text-gray-700 text-sm">Nafsu makan menurun drastis</span></div>
                            <div class="flex items-start gap-3"><i
                                    class="fa-solid fa-circle-dot text-red-400 mt-1 text-xs"></i><span
                                    class="text-gray-700 text-sm">Sesak napas dan nyeri dada</span></div>
                        </div>
                    </div>
                    <div class="edu-card border-l-4 border-amber-400 shadow-md">
                        <h3 class="font-display text-xl font-bold mb-5 text-amber-600 flex items-center gap-2"><i
                                class="fa-solid fa-person-sneezing"></i> Cara Penularan</h3>
                        <div
                            class="bg-amber-50 rounded-xl p-5 mb-5 text-sm text-amber-800 leading-relaxed shadow-inner">
                            TBC menular melalui <strong>udara (droplet)</strong>. Ketika penderita TBC batuk, bersin,
                            atau berbicara, bakteri dilepaskan ke udara dan dapat terhirup oleh orang lain di
                            sekitarnya.
                        </div>
                        <h4 class="font-bold text-sm text-gray-700 mb-3">Faktor Risiko Tinggi:</h4>
                        <div class="space-y-4">
                            <div class="flex items-start gap-3"><i
                                    class="fa-solid fa-circle-dot text-amber-400 mt-1 text-xs"></i><span
                                    class="text-gray-700 text-sm">Kontak erat dengan penderita TBC aktif</span></div>
                            <div class="flex items-start gap-3"><i
                                    class="fa-solid fa-circle-dot text-amber-400 mt-1 text-xs"></i><span
                                    class="text-gray-700 text-sm">Daya tahan tubuh rendah (HIV, diabetes)</span></div>
                            <div class="flex items-start gap-3"><i
                                    class="fa-solid fa-circle-dot text-amber-400 mt-1 text-xs"></i><span
                                    class="text-gray-700 text-sm">Tinggal di lingkungan padat & ventilasi buruk</span>
                            </div>
                            <div class="flex items-start gap-3"><i
                                    class="fa-solid fa-circle-dot text-amber-400 mt-1 text-xs"></i><span
                                    class="text-gray-700 text-sm">Petugas kesehatan tanpa APD memadai</span></div>
                            <div class="flex items-start gap-3"><i
                                    class="fa-solid fa-circle-dot text-amber-400 mt-1 text-xs"></i><span
                                    class="text-gray-700 text-sm">Perokok aktif</span></div>
                        </div>
                    </div>
                </div>


                <!-- Pencegahan -->
                <div class="edu-card bg-gradient-to-r from-teal-50 to-emerald-50 border-none shadow-lg">
                    <h3 class="font-display text-xl font-bold mb-8 text-center" style="color:var(--primary-dark)"><i
                            class="fa-solid fa-shield-virus mr-2"></i>Pencegahan TBC</h3>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

                        <!-- Vaksinasi BCG -->
                        <div class="bg-white rounded-2xl p-5 text-center shadow-sm hover:shadow-md transition">
                            <div
                                class="w-12 h-12 rounded-full bg-teal-100 flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-baby text-lg" style="color:var(--primary)"></i>
                            </div>
                            <h4 class="font-bold text-sm mb-1">Vaksinasi BCG</h4>
                            <p class="text-xs text-gray-500">Diberikan pada bayi sejak lahir</p>
                        </div>

                        <!-- Ventilasi Rumah -->
                        <div class="bg-white rounded-2xl p-5 text-center shadow-sm hover:shadow-md transition">
                            <div
                                class="w-12 h-12 rounded-full bg-teal-100 flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-home text-lg" style="color:var(--primary)"></i>
                            </div>
                            <h4 class="font-bold text-sm mb-1">Ventilasi Rumah</h4>
                            <p class="text-xs text-gray-500">Sirkulasi udara & sinar matahari</p>
                        </div>

                        <!-- Etika Batuk -->
                        <div class="bg-white rounded-2xl p-5 text-center shadow-sm hover:shadow-md transition">
                            <div
                                class="w-12 h-12 rounded-full bg-teal-100 flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-head-side-cough text-lg" style="color:var(--primary)"></i>
                            </div>
                            <h4 class="font-bold text-sm mb-1">Etika Batuk</h4>
                            <p class="text-xs text-gray-500">Gunakan masker & tutup mulut</p>
                        </div>

                        <!-- Gizi Seimbang -->
                        <div class="bg-white rounded-2xl p-5 text-center shadow-sm hover:shadow-md transition">
                            <div
                                class="w-12 h-12 rounded-full bg-teal-100 flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-apple-alt text-lg" style="color:var(--primary)"></i>
                            </div>
                            <h4 class="font-bold text-sm mb-1">Gizi Seimbang</h4>
                            <p class="text-xs text-gray-500">Meningkatkan daya tahan tubuh</p>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- ===== FASYANKES SECTION ===== -->
        <section id="section-fasyankes" class="py-20 sm:py-28 relative z-10" style="background:var(--bg)">
            <div class="max-w-7xl mx-auto px-6 sm:px-10">
                <div class="text-center mb-16">
                    <span class="text-sm font-bold uppercase tracking-widest"
                        style="color:var(--accent)">Lokasi</span>
                    <h2 class="font-display text-4xl sm:text-5xl font-bold mt-3 tracking-tight"
                        style="color:var(--primary-dark)">Fasyankes Terdekat</h2>
                    <p class="text-gray-500 mt-4 max-w-xl mx-auto text-lg">Temukan fasilitas kesehatan rujukan TBC di
                        sekitar Anda.</p>
                </div>

                <div class="max-w-2xl mx-auto mb-10">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="relative flex-1">
                            <i
                                class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" id="fasyankes-search" class="input-field !pl-12 !rounded-full"
                                placeholder="Cari nama fasyankes atau kecamatan..." oninput="renderFasyankes()">
                        </div>
                        <div class="flex gap-2 flex-wrap justify-center">
                            <button class="filter-btn active" data-filter="semua"
                                onclick="setFilter(this)">Semua</button>
                            <button class="filter-btn" data-filter="Puskesmas"
                                onclick="setFilter(this)">Puskesmas</button>
                            <button class="filter-btn" data-filter="Rumah Sakit" onclick="setFilter(this)">Rumah
                                Sakit</button>
                            <button class="filter-btn" data-filter="Klinik" onclick="setFilter(this)">Klinik</button>
                        </div>
                    </div>
                </div>

                <div id="fasyankes-list" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto"></div>

                <p class="text-center text-xs text-gray-400 mt-10"><i class="fa-solid fa-circle-info mr-1"></i>Data
                    lokasi bersifat ilustrasi. Hubungi fasyankes terdekat untuk konfirmasi layanan TBC.</p>
            </div>
        </section>

        <!-- Footer -->
        <footer class="relative z-10 glass border-t border-teal-100 py-8 px-6">
            <div
                class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-gray-500">
                <div class="flex items-center gap-2"><i class="fa-solid fa-shield-virus"
                        style="color:var(--primary)"></i><span class="font-display font-bold"
                        style="color:var(--primary)">SIGAP-TB</span></div>
                <div>&copy; 2025 SIGAP-TB. Sesuai pedoman Kemenkes RI.</div>
            </div>
        </footer>
    </div>

    <!-- ===== MODE SKRINING ===== -->
    <div id="view-screening-mode" class="view">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">
            <div class="card p-8 sm:p-10 text-center shadow-xl">
                <div class="w-20 h-20 rounded-3xl bg-teal-50 flex items-center justify-center mx-auto mb-6 shadow-inner">
                    <i class="fa-solid fa-user-gear text-4xl" style="color:var(--primary)"></i>
                </div>
                <h2 class="font-display text-3xl font-bold mb-3" style="color:var(--primary-dark)">Pilih Mode Skrining</h2>
                <p class="text-sm text-gray-500 mb-10 max-w-sm mx-auto">Apakah Anda melakukan skrining untuk diri sendiri atau untuk orang lain (pasien)?</p>
                <div class="grid sm:grid-cols-2 gap-6 max-w-lg mx-auto mb-6">
                    <button onclick="chooseMode('mandiri')"
                        class="edu-card hover:shadow-xl hover:-translate-y-2 transition-all p-8 text-center border-2 border-teal-100 hover:border-teal-400 rounded-2xl bg-white">
                        <div class="w-16 h-16 rounded-2xl bg-teal-50 flex items-center justify-center mx-auto mb-4 shadow-inner">
                            <i class="fa-solid fa-user text-3xl" style="color:var(--primary)"></i>
                        </div>
                        <h3 class="font-display font-bold text-lg mb-2" style="color:var(--primary-dark)">Skrining Mandiri</h3>
                        <p class="text-sm text-gray-500">Untuk diri sendiri</p>
                    </button>
                    <button onclick="chooseMode('nakes')"
                        class="edu-card hover:shadow-xl hover:-translate-y-2 transition-all p-8 text-center border-2 border-amber-100 hover:border-amber-400 rounded-2xl bg-white">
                        <div class="w-16 h-16 rounded-2xl bg-amber-50 flex items-center justify-center mx-auto mb-4 shadow-inner">
                            <i class="fa-solid fa-user-doctor text-3xl" style="color:var(--accent)"></i>
                        </div>
                        <h3 class="font-display font-bold text-lg mb-2" style="color:var(--accent)">Skrining Nakes</h3>
                        <p class="text-sm text-gray-500">Untuk orang lain / pasien</p>
                    </button>
                </div>
                <button onclick="backToHome()" class="text-sm text-gray-400 hover:text-red-500 transition font-semibold mt-4">Batal</button>
            </div>
        </div>
    </div>

    <!-- ===== DATA DIRI ===== -->
    <div id="view-screening-profile" class="view">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">
            <div id="step-indicator-1" class="flex items-center justify-center gap-2 mb-8"></div>
            <div class="card p-6 sm:p-8 shadow-xl">
                <div class="flex items-center gap-4 mb-3">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 flex items-center justify-center shadow-inner"><i
                            class="fa-solid fa-user text-xl" style="color:var(--primary)"></i></div>
                    <h2 class="font-display text-2xl font-bold" style="color:var(--primary-dark)">Data Diri</h2>
                </div>
                <p class="text-sm text-gray-500 mb-8 ml-16">Lengkapi identitas Anda untuk skrining.</p>
                <form onsubmit="submitProfile(event)" autocomplete="off">
                    <div class="grid sm:grid-cols-2 gap-5 mb-5">
                        <div><label class="field-label">NIK <span class="text-red-400">*</span></label><input
                                id="sp-nik" type="text" class="input-field" placeholder="16 digit NIK"
                                required maxlength="16" pattern="[0-9]{16}" inputmode="numeric"></div>
                        <div><label class="field-label">Nama Lengkap <span class="text-red-400">*</span></label><input
                                id="sp-nama" type="text" class="input-field" placeholder="Nama sesuai KTP"
                                required></div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-5 mb-5">
                        <div><label class="field-label">Jenis Kelamin <span
                                    class="text-red-400">*</span></label><select id="sp-jk" class="input-field"
                                required>
                                <option value="">Pilih</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select></div>
                        <div><label class="field-label">Tanggal Lahir <span
                                    class="text-red-400">*</span></label><input id="sp-tgl" type="date"
                                class="input-field" required></div>
                    </div>
                    <div class="mb-5"><label class="field-label">Alamat Lengkap <span
                                class="text-red-400">*</span></label>
                        <textarea id="sp-alamat" class="input-field" rows="2" placeholder="Alamat lengkap" required></textarea>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-5 mb-8">
                        <div><label class="field-label">Kabupaten/Kota</label><input id="sp-kab" type="text"
                                class="input-field" placeholder="Kab/Kota"></div>
                        <div><label class="field-label">Kecamatan</label><input id="sp-kec" type="text"
                                class="input-field" placeholder="Kecamatan"></div>
                        <div><label class="field-label">Desa/Kelurahan</label><input id="sp-desa" type="text"
                                class="input-field" placeholder="Desa/Kel"></div>
                    </div>
                    <div class="flex justify-between items-center"><button type="button" onclick="backToHome()"
                            class="btn-outline !py-2.5 !px-6 text-sm !rounded-xl">Batal</button><button type="submit"
                            class="btn-primary !rounded-xl">Lanjutkan <i
                                class="fa-solid fa-arrow-right ml-2"></i></button></div>
                </form>
            </div>
        </div>
    </div>

    <!-- ===== KUESIONER ===== -->
    <div id="view-screening-questions" class="view">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">
            <div id="step-indicator-2" class="flex items-center justify-center gap-2 mb-8"></div>
            <div class="card p-6 sm:p-8 shadow-xl">
                <div class="flex items-center justify-between mb-5">
                    <div id="q-category-badge"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold shadow-sm">
                    </div><span id="q-counter" class="text-sm font-semibold text-gray-400"></span>
                </div>
                <div class="progress-track mb-8">
                    <div id="q-progress-fill" class="progress-fill" style="width:0%"></div>
                </div>
                <div id="q-container">
                    <h3 id="q-text" class="font-display text-xl sm:text-2xl font-bold mb-10 leading-relaxed"
                        style="color:var(--primary-dark)"></h3>
                    <div class="flex justify-center gap-5 sm:gap-8 mb-10"><button id="q-btn-ya" class="btn-ya"
                            onclick="answerQuestion(true)"><i class="fa-solid fa-check mr-2"></i>Ya</button><button
                            id="q-btn-tidak" class="btn-tidak" onclick="answerQuestion(false)"><i
                                class="fa-solid fa-xmark mr-2"></i>Tidak</button></div>
                </div>
                <div class="flex justify-between items-center pt-5 border-t border-gray-100"><button id="q-btn-prev"
                        onclick="prevQuestion()"
                        class="text-sm font-semibold text-gray-400 hover:text-teal-700 transition flex items-center gap-2"
                        disabled><i class="fa-solid fa-chevron-left"></i> Sebelumnya</button><button
                        onclick="backToHome()"
                        class="text-sm text-red-400 hover:text-red-600 transition font-semibold">Batalkan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== BERAT BADAN ===== -->
    <div id="view-screening-weight" class="view">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">
            <div id="step-indicator-3" class="flex items-center justify-center gap-2 mb-8"></div>
            <div class="card p-6 sm:p-8 text-center shadow-xl">
                <div
                    class="w-20 h-20 rounded-3xl bg-teal-50 flex items-center justify-center mx-auto mb-6 shadow-inner">
                    <i class="fa-solid fa-weight-scale text-4xl" style="color:var(--primary)"></i>
                </div>
                <h2 class="font-display text-3xl font-bold mb-3" style="color:var(--primary-dark)">Berat Badan</h2>
                <p class="text-sm text-gray-500 mb-10">Masukkan berat badan Anda saat ini (kg)</p>
                <div class="flex items-center justify-center gap-6 mb-10">
                    <button onclick="adjustWeight(-1)"
                        class="w-14 h-14 rounded-2xl bg-gray-100 hover:bg-gray-200 transition flex items-center justify-center text-2xl font-bold text-gray-600 shadow-sm">-</button>
                    <input id="weight-input" type="number"
                        class="input-field text-center text-4xl font-display font-bold !w-36 !border-2 !border-teal-200 focus:!border-teal-500 !rounded-2xl shadow-inner"
                        value="60" min="20" max="300" step="0.1">
                    <button onclick="adjustWeight(1)"
                        class="w-14 h-14 rounded-2xl bg-gray-100 hover:bg-gray-200 transition flex items-center justify-center text-2xl font-bold text-gray-600 shadow-sm">+</button>
                </div>
                <p class="text-sm text-gray-400 mb-10 font-medium">kg</p>
                <div class="flex justify-between items-center"><button onclick="goBackToQuestions()"
                        class="btn-outline !py-2.5 !px-6 text-sm !rounded-xl"><i
                            class="fa-solid fa-arrow-left mr-2"></i> Kembali</button><button onclick="submitWeight()"
                        class="btn-primary !rounded-xl">Lihat Hasil <i
                            class="fa-solid fa-arrow-right ml-2"></i></button></div>
            </div>
        </div>
    </div>

    <!-- ===== HASIL ===== -->
    <div id="view-screening-result" class="view">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">
            <div class="card overflow-hidden shadow-2xl" id="result-card">
                <div id="result-content" class="p-6 sm:p-8"></div>
                <div class="px-6 sm:px-8 pb-6 sm:pb-8 flex flex-wrap justify-center gap-3 no-print"
                    id="result-actions"></div>
            </div>
        </div>
    </div>

    <!-- ===== REGISTRASI MODAL ===== -->
    <div id="modal-register-overlay" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm" style="display:none;">
        <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-display text-xl font-bold" style="color:var(--primary-dark)">Buat Akun</h3>
                <button onclick="closeRegisterModal()" class="text-gray-400 hover:text-red-500 text-xl">&times;</button>
            </div>
            <p class="text-sm text-gray-500 mb-6">Daftar untuk menyimpan riwayat skrining dan akses dashboard.</p>
            <form id="form-register-result" onsubmit="submitRegisterAfterResult(event)">
                <div class="mb-4">
                    <label class="field-label">Nama Lengkap</label>
                    <input id="reg-name" type="text" class="input-field" required>
                </div>
                <div class="mb-4">
                    <label class="field-label">Email</label>
                    <input id="reg-email" type="email" class="input-field" placeholder="contoh@email.com" required>
                </div>
                <div class="mb-4">
                    <label class="field-label">No. Telepon</label>
                    <input id="reg-phone" type="text" class="input-field" placeholder="08xxxxxxxxxx" required>
                </div>
                <div class="mb-4">
                    <label class="field-label">Kata Sandi</label>
                    <input id="reg-password" type="password" class="input-field" minlength="6" required>
                </div>
                <div class="mb-6">
                    <label class="field-label">Konfirmasi Kata Sandi</label>
                    <input id="reg-password-confirm" type="password" class="input-field" minlength="6" required>
                </div>
                <button type="submit" id="btn-register-submit" class="btn-primary w-full !rounded-xl">
                    <i class="fa-solid fa-user-plus mr-2"></i>Daftar & Simpan Hasil
                </button>
            </form>
        </div>
    </div>

    <script>
        let questions = [];
        const fasyankesData = [{
            id: 1,
            nama: 'Puskesmas Kec. Menteng',
            tipe: 'Puskesmas',
            alamat: 'Jl. Menteng Raya No. 20',
            kecamatan: 'Menteng',
            telepon: '021-34567890',
            jam: 'Sen-Sab 08:00-16:00',
            layanan: 'Pemeriksaan Dahak, Pengobatan OAT'
        }, {
            id: 2,
            nama: 'RSUD Cipto Mangunkusumo',
            tipe: 'Rumah Sakit',
            alamat: 'Jl. Diponegoro No. 71',
            kecamatan: 'Salemba',
            telepon: '021-3150315',
            jam: '24 Jam (IGD)',
            layanan: 'Rontgen Paru, Lab Dahak, Rawat Inap'
        }, {
            id: 3,
            nama: 'Puskesmas Kec. Tanah Abang',
            tipe: 'Puskesmas',
            alamat: 'Jl. Kebon Kelapa No. 12',
            kecamatan: 'Tanah Abang',
            telepon: '021-34512988',
            jam: 'Sen-Jum 08:00-16:00',
            layanan: 'Pemeriksaan Dahak, Pengobatan OAT'
        }, {
            id: 4,
            nama: 'Klinik Pratama Sehati',
            tipe: 'Klinik',
            alamat: 'Jl. KH Mas Mansyur No. 45',
            kecamatan: 'Karet',
            telepon: '021-55667788',
            jam: 'Sen-Sab 09:00-21:00',
            layanan: 'Konsultasi, Rujukan TBC'
        }, {
            id: 5,
            nama: 'Puskesmas Kec. Gambir',
            tipe: 'Puskesmas',
            alamat: 'Jl. Kebon Sirih No. 17',
            kecamatan: 'Gambir',
            telepon: '021-34511234',
            jam: 'Sen-Kam 08:00-16:00',
            layanan: 'Pemeriksaan Dahak'
        }, {
            id: 6,
            nama: 'RS Dharmais',
            tipe: 'Rumah Sakit',
            alamat: 'Jl. Letjen S. Parman No. 1',
            kecamatan: 'Slipi',
            telepon: '021-5660456',
            jam: '24 Jam',
            layanan: 'Rontgen Paru, Poli Paru'
        }, {
            id: 7,
            nama: 'Puskesmas Kec. Senen',
            tipe: 'Puskesmas',
            alamat: 'Jl. Kramat B No. 22',
            kecamatan: 'Senen',
            telepon: '021-39876543',
            jam: 'Sen-Jum 08:00-15:30',
            layanan: 'Pemeriksaan Dahak, Penjaringan Kasus'
        }, {
            id: 8,
            nama: 'Klinik Utama Medika',
            tipe: 'Klinik',
            alamat: 'Jl. Sudirman Kav 52',
            kecamatan: 'Sudirman',
            telepon: '021-55889900',
            jam: 'Sen-Sab 08:00-20:00',
            layanan: 'Konsultasi, Lab Dahak'
        }];
        const state = {
            currentView: 'landing',
            user: null,
            penduduk: null,
            currentQuestionIndex: 0,
            answers: {},
            beratBadan: 60,
            lastRecord: null,
            activeFilter: 'semua',
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || ''
        };

        async function apiFetch(url, options = {}) {
            const defaultHeaders = {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            };
            if (options.body && !(options.body instanceof FormData)) {
                defaultHeaders['Content-Type'] = 'application/json';
            }
            if (state.csrfToken) {
                defaultHeaders['X-CSRF-TOKEN'] = state.csrfToken;
            }
            const res = await fetch(url, {
                ...options,
                headers: { ...defaultHeaders, ...options.headers },
                credentials: 'same-origin',
            });
            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.message || 'Terjadi kesalahan');
            }
            return data;
        }

        function setFilter(btn) {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            state.activeFilter = btn.dataset.filter;
            renderFasyankes();
        }

        function renderFasyankes() {
            const container = document.getElementById('fasyankes-list');
            const search = document.getElementById('fasyankes-search').value.toLowerCase();
            const filter = state.activeFilter;
            let filtered = fasyankesData.filter(f => {
                const matchSearch = f.nama.toLowerCase().includes(search) || f.kecamatan.toLowerCase().includes(
                    search);
                const matchFilter = filter === 'semua' || f.tipe === filter;
                return matchSearch && matchFilter;
            });
            if (filtered.length === 0) {
                container.innerHTML =
                    '<div class="col-span-full text-center py-12 text-gray-400">Tidak ada fasyankes ditemukan</div>';
                return;
            }
            container.innerHTML = filtered.map(f => {
                const tipeColor = f.tipe === 'Rumah Sakit' ? 'text-red-600 bg-red-50 border-red-100' : (f.tipe ===
                    'Puskesmas' ? 'text-teal-600 bg-teal-50 border-teal-100' :
                    'text-amber-600 bg-amber-50 border-amber-100');
                return `<div class="location-card"><div class="flex items-start justify-between mb-2"><h4 class="font-display font-bold text-sm leading-tight">${f.nama}</h4><span class="text-[10px] font-bold px-2 py-1 rounded-full border flex-shrink-0 ml-2 ${tipeColor}">${f.tipe}</span></div><div class="space-y-2 text-xs text-gray-500 mt-4"><div class="flex items-start gap-3"><i class="fa-solid fa-location-dot mt-0.5" style="color:var(--primary)"></i><span>${f.alamat}, Kec. ${f.kecamatan}</span></div><div class="flex items-center gap-3"><i class="fa-solid fa-clock" style="color:var(--accent)"></i><span>${f.jam}</span></div><div class="flex items-center gap-3"><i class="fa-solid fa-phone" style="color:var(--risk-low)"></i><span>${f.telepon}</span></div><div class="flex items-start gap-3 pt-3 border-t border-gray-100 mt-3"><i class="fa-solid fa-stethoscope mt-0.5 text-gray-400"></i><span class="text-gray-600 font-medium">${f.layanan}</span></div></div></div>`;
            }).join('');
        }

        function updateAuthUI() {
            const isLoggedIn = !!state.user;
            document.getElementById('nav-guest').style.display = isLoggedIn ? 'none' : 'block';
            document.getElementById('nav-user').style.display = isLoggedIn ? 'flex' : 'none';
            if (isLoggedIn) document.getElementById('nav-username').textContent = state.user.name;
            document.getElementById('landing-auth-guest').style.display = isLoggedIn ? 'none' : 'flex';
            document.getElementById('landing-auth-user').style.display = isLoggedIn ? 'flex' : 'none';
            if (isLoggedIn) document.getElementById('landing-username').textContent = state.user.name;
        }

        function showView(viewName) {
            document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
            const target = document.getElementById('view-' + viewName);
            if (target) {
                requestAnimationFrame(() => {
                    target.classList.add('active');
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }
            state.currentView = viewName;
            const navbar = document.getElementById('navbar');
            const showNav = viewName !== 'landing';
            navbar.style.display = showNav ? 'block' : 'none';
            if (viewName === 'screening-mode') {
                document.getElementById('navbar').style.display = 'block';
            }
            if (viewName === 'screening-profile') {
                renderStepIndicator(1);
            }
            if (viewName === 'screening-questions') {
                renderStepIndicator(2);
                renderQuestion();
            }
            if (viewName === 'screening-weight') renderStepIndicator(3);
            updateAuthUI();
        }

        function backToHome() {
            showView('landing');
        }

        async function logout() {
            try {
                await apiFetch('/json/logout', { method: 'POST' });
            } catch (e) {}
            state.user = null;
            state.penduduk = null;
            showToast('Anda telah keluar', 'info');
            showView('landing');
        }

        function startScreening() {
            state.penduduk = null;
            state.inputMode = null;
            state.currentQuestionIndex = 0;
            state.answers = {};
            state.beratBadan = 60;
            document.getElementById('weight-input').value = 60;
            document.getElementById('sp-nik').value = '';
            document.getElementById('sp-nama').value = state.user ? state.user.name : '';
            document.getElementById('sp-jk').value = '';
            document.getElementById('sp-tgl').value = '';
            document.getElementById('sp-alamat').value = '';
            document.getElementById('sp-kab').value = '';
            document.getElementById('sp-kec').value = '';
            document.getElementById('sp-desa').value = '';
            showView('screening-mode');
        }

        function chooseMode(mode) {
            state.inputMode = mode;
            showView('screening-profile');
        }

        function renderStepIndicator(activeStep) {
            const container = document.getElementById('step-indicator-' + activeStep);
            if (!container) return;
            const steps = [
                { num: 1, label: 'Data Diri' },
                { num: 2, label: 'Kuesioner' },
                { num: 3, label: 'Berat Badan' }
            ];
            let html = '';
            steps.forEach((s, i) => {
                const cls = s.num < activeStep ? 'done' : (s.num === activeStep ? 'active' : 'pending');
                const icon = s.num < activeStep ? '<i class="fa-solid fa-check text-xs"></i>' : s.num;
                html += '<div class="step-dot ' + cls + '">' + icon + '</div>';
                if (i < steps.length - 1) html += '<div class="step-line ' + (s.num < activeStep ? 'done' : '') +
                    '"></div>';
            });
            container.innerHTML = html;
        }

        function submitProfile(e) {
            e.preventDefault();
            const nik = document.getElementById('sp-nik').value.trim(),
                nama = document.getElementById('sp-nama').value.trim(),
                jk = document.getElementById('sp-jk').value,
                tgl = document.getElementById('sp-tgl').value,
                alamat = document.getElementById('sp-alamat').value.trim(),
                kab = document.getElementById('sp-kab').value.trim(),
                kec = document.getElementById('sp-kec').value.trim(),
                desa = document.getElementById('sp-desa').value.trim();
            if (!nik || nik.length !== 16 || !/^\d{16}$/.test(nik)) {
                showToast('NIK harus 16 digit angka', 'error');
                return;
            }
            if (!nama || !jk || !tgl || !alamat) {
                showToast('Harap lengkapi kolom wajib (*)', 'error');
                return;
            }
            state.penduduk = {
                nik,
                nama,
                jenis_kelamin: jk,
                tanggal_lahir: tgl,
                alamat,
                kabupaten: kab,
                kecamatan: kec,
                desa: desa
            };
            state.currentQuestionIndex = 0;
            showView('screening-questions');
        }

        function renderQuestion() {
            const idx = state.currentQuestionIndex;
            const q = questions[idx];
            if (!q) return;
            const badge = document.getElementById('q-category-badge');
            if (q.kategori === 'keluhan') {
                badge.className =
                    'inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold bg-red-50 text-red-600 shadow-sm';
                badge.innerHTML = '<i class="fa-solid fa-stethoscope"></i> Keluhan';
            } else {
                badge.className =
                    'inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold bg-amber-50 text-amber-600 shadow-sm';
                badge.innerHTML = '<i class="fa-solid fa-circle-info"></i> Informasi';
            }
            document.getElementById('q-counter').textContent = (idx + 1) + ' / ' + questions.length;
            document.getElementById('q-progress-fill').style.width = ((idx + 1) / questions.length * 100) + '%';
            const qContainer = document.getElementById('q-container');
            qContainer.classList.remove('slide-in-right', 'slide-in-left');
            void qContainer.offsetWidth;
            qContainer.classList.add('slide-in-right');
            document.getElementById('q-text').textContent = q.pertanyaan;
            const btnYa = document.getElementById('q-btn-ya');
            const btnTidak = document.getElementById('q-btn-tidak');
            btnYa.classList.remove('selected');
            btnTidak.classList.remove('selected');
            if (state.answers[q.id] === true) btnYa.classList.add('selected');
            else if (state.answers[q.id] === false) btnTidak.classList.add('selected');
            document.getElementById('q-btn-prev').disabled = (idx === 0);
        }

        function answerQuestion(value) {
            const q = questions[state.currentQuestionIndex];
            state.answers[q.id] = value;
            document.getElementById('q-btn-ya').classList.toggle('selected', value === true);
            document.getElementById('q-btn-tidak').classList.toggle('selected', value === false);
            setTimeout(() => {
                if (state.currentQuestionIndex < questions.length - 1) {
                    state.currentQuestionIndex++;
                    renderQuestion();
                } else {
                    const unanswered = questions.filter(q => state.answers[q.id] === undefined);
                    if (unanswered.length > 0) {
                        showToast(unanswered.length + ' pertanyaan belum dijawab', 'warning');
                        state.currentQuestionIndex = questions.indexOf(unanswered[0]);
                        renderQuestion();
                        return;
                    }
                    showView('screening-weight');
                }
            }, 350);
        }

        function prevQuestion() {
            if (state.currentQuestionIndex > 0) {
                state.currentQuestionIndex--;
                const c = document.getElementById('q-container');
                c.classList.remove('slide-in-right', 'slide-in-left');
                void c.offsetWidth;
                c.classList.add('slide-in-left');
                renderQuestion();
            }
        }

        function goBackToQuestions() {
            state.currentQuestionIndex = questions.length - 1;
            showView('screening-questions');
        }

        function adjustWeight(delta) {
            const i = document.getElementById('weight-input');
            let v = parseFloat(i.value) || 60;
            v = Math.max(20, Math.min(300, v + delta));
            i.value = v;
            state.beratBadan = v;
        }

        function submitWeight() {
            const val = parseFloat(document.getElementById('weight-input').value);
            if (isNaN(val) || val < 20 || val > 300) {
                showToast('Masukkan berat badan valid (20-300 kg)', 'error');
                return;
            }
            state.beratBadan = val;
            calculateAndShowResult();
        }

        async function calculateAndShowResult() {
            let score = 0,
                keluhanPositif = [],
                informasiPositif = [];
            questions.forEach(q => {
                if (state.answers[q.id] === true) {
                    score += q.bobot;
                    if (q.kategori === 'keluhan') keluhanPositif.push(q.pertanyaan);
                    else informasiPositif.push(q.pertanyaan);
                }
            });
            let resultStatus = 'low';
            if (score >= 8) resultStatus = 'high';
            else if (score >= 4) resultStatus = 'medium';
            const q1 = questions.find(q => q.no_pertanyaan === 1);
            const q2 = questions.find(q => q.no_pertanyaan === 2);
            if ((q1 && state.answers[q1.id] === true) || (q2 && state.answers[q2.id] === true)) resultStatus = 'high';
            state.lastRecord = {
                id: Date.now(),
                date: new Date().toISOString(),
                penduduk: state.penduduk,
                beratBadan: state.beratBadan,
                resultStatus,
                score,
                keluhanPositif,
                informasiPositif,
                inputMode: state.inputMode
            };
            renderResult(state.lastRecord);
            showView('screening-result');
            try {
                const jawaban = questions.map(q => ({
                    pertanyaan_skrining_id: q.id,
                    jawaban: state.answers[q.id] === true ? 1 : 0,
                }));
                const body = {
                    input_mode: state.inputMode || 'mandiri',
                    berat_badan: state.beratBadan,
                    result_status: resultStatus,
                    jawaban,
                };
                if (state.penduduk) {
                    Object.assign(body, state.penduduk);
                }
                await apiFetch('/json/skrining', {
                    method: 'POST',
                    body: JSON.stringify(body),
                });
            } catch (err) {
                console.error('Gagal menyimpan skrining:', err);
            }
        }

        function renderResult(record) {
            const {
                resultStatus,
                score,
                keluhanPositif,
                informasiPositif,
                penduduk
            } = record;
            const colors = {
                low: 'var(--risk-low)',
                medium: 'var(--risk-medium)',
                high: 'var(--risk-high)'
            };
            const color = colors[resultStatus];
            const labels = {
                low: 'RISIKO RENDAH',
                medium: 'RISIKO SEDANG',
                high: 'RISIKO TINGGI'
            };
            const labelDescs = {
                low: 'Hasil skrining menunjukkan risiko TBC rendah',
                medium: 'Hasil skrining menunjukkan risiko TBC sedang',
                high: 'Hasil skrining menunjukkan risiko TBC tinggi'
            };
            const icons = {
                low: 'fa-circle-check',
                medium: 'fa-triangle-exclamation',
                high: 'fa-circle-exclamation'
            };
            const pulseClass = resultStatus === 'high' ? 'pulse-risk' : '';
            const modeLabel = record.inputMode === 'nakes' ? 'Nakes' : 'Mandiri';
            const age = penduduk ? getAge(penduduk.tanggal_lahir) : '-';
            const d = new Date(record.date);
            const dateStr = d.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            const timeStr = d.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });
            const noSkrining = 'SKR-' + d.getFullYear() + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(record
                .id).slice(-6);
            const maxScore = 25;
            const ratio = Math.min(score / maxScore, 1);
            const arcLen = 283;
            const offset = arcLen - (ratio * arcLen);
            let html =
                '<div class="result-header flex items-center justify-between flex-wrap gap-3 border-b-2 pb-6 mb-8" style="border-color:var(--primary)"><div class="flex items-center gap-3"><i class="fa-solid fa-shield-virus text-3xl" style="color:var(--primary)"></i><div><div class="font-display font-bold text-lg" style="color:var(--primary)">SIGAP-TB</div><div class="text-xs text-gray-400">Skrining TBC ' + modeLabel + '</div></div></div><div class="text-right"><div class="text-xs text-gray-400">No. Skrining</div><div class="font-display font-bold text-sm" style="color:var(--primary)">' +
                noSkrining + '</div></div></div>';
            html += '<div class="risk-banner ' + resultStatus + ' ' + pulseClass +
                '"><div class="flex items-center justify-center gap-3 mb-2"><i class="fa-solid ' + icons[resultStatus] +
                ' text-3xl" style="color:' + color + '"></i><span class="font-display font-bold text-2xl" style="color:' +
                color + '">' + labels[resultStatus] + '</span></div><p class="text-sm" style="color:' + color +
                ';opacity:0.8">' + labelDescs[resultStatus] + '</p>';
            html +=
                '<div class="relative mx-auto mt-6" style="width:200px;height:115px;"><svg viewBox="0 0 220 130" width="200" height="115"><path d="M20,120 A90,90 0 0,1 200,120" fill="none" stroke="#E2E8F0" stroke-width="14" stroke-linecap="round"/><path id="gauge-arc" d="M20,120 A90,90 0 0,1 200,120" fill="none" stroke="' +
                color + '" stroke-width="14" stroke-linecap="round" stroke-dasharray="283" stroke-dashoffset="' + arcLen +
                '" class="gauge-circle"/></svg><div class="absolute bottom-1 left-1/2 -translate-x-1/2"><div class="font-display text-3xl font-bold" style="color:' +
                color + '">' + score + '</div><div class="text-[10px] text-gray-400 -mt-1">dari ' + maxScore +
                '</div></div></div></div>';
            if (penduduk) {
                html +=
                    '<div class="result-section"><div class="result-section-title" style="color:var(--primary)"><i class="fa-solid fa-user"></i> Informasi Pasien</div><div class="info-grid">';
                html += '<span class="label">Nama</span><span class="value">' + penduduk.nama +
                    '</span><span class="label">NIK</span><span class="value">' + penduduk.nik +
                    '</span><span class="label">Jenis Kelamin</span><span class="value">' + penduduk.jenis_kelamin +
                    '</span><span class="label">Tanggal Lahir</span><span class="value">' + formatDate(penduduk
                        .tanggal_lahir) + ' (' + age +
                    ' tahun)</span><span class="label">Alamat</span><span class="value">' + penduduk.alamat + '</span>';
                if (penduduk.kabupaten) html += '<span class="label">Kabupaten/Kota</span><span class="value">' + penduduk
                    .kabupaten + '</span>';
                html += '<span class="label">Berat Badan</span><span class="value">' + record.beratBadan +
                    ' kg</span><span class="label">Tanggal Skrining</span><span class="value">' + dateStr + ', ' + timeStr +
                    ' WIB</span><span class="label">Metode</span><span class="value">' + modeLabel + '</span></div></div>';
            }
            if (keluhanPositif.length > 0) {
                html +=
                    '<div class="result-section" style="border-left:4px solid var(--risk-high)"><div class="result-section-title" style="color:var(--risk-high)"><i class="fa-solid fa-stethoscope"></i> Keluhan Terdeteksi (' +
                    keluhanPositif.length + ')</div>';
                keluhanPositif.forEach(k => {
                    html +=
                        '<div class="finding-item"><div class="finding-dot" style="background:var(--risk-high)"></div><span>' +
                        k + '</span></div>';
                });
                html += '</div>';
            }
            if (informasiPositif.length > 0) {
                html +=
                    '<div class="result-section" style="border-left:4px solid var(--risk-medium)"><div class="result-section-title" style="color:var(--risk-medium)"><i class="fa-solid fa-circle-info"></i> Faktor Risiko Terdeteksi (' +
                    informasiPositif.length + ')</div>';
                informasiPositif.forEach(k => {
                    html +=
                        '<div class="finding-item"><div class="finding-dot" style="background:var(--risk-medium)"></div><span>' +
                        k + '</span></div>';
                });
                html += '</div>';
            }
            if (keluhanPositif.length === 0 && informasiPositif.length === 0) {
                html +=
                    '<div class="result-section"><p class="text-sm text-gray-400 text-center py-2">Tidak ada keluhan atau faktor risiko yang terdeteksi</p></div>';
            }
            html +=
                '<div class="result-section"><div class="result-section-title" style="color:var(--primary)"><i class="fa-solid fa-list-check"></i> Ringkasan Jawaban</div><div class="grid grid-cols-1 sm:grid-cols-2 gap-1">';
            questions.forEach(q => {
                const ans = state.answers[q.id];
                const ansText = ans === true ? 'Ya' : 'Tidak';
                const ansColor = ans === true ? (q.kategori === 'keluhan' ? 'var(--risk-high)' :
                    'var(--risk-medium)') : 'var(--risk-low)';
                const ansBg = ans === true ? (q.kategori === 'keluhan' ? '#FEF2F2' : '#FFFBEB') : '#F0FDF4';
                html +=
                    '<div class="flex items-start gap-2 py-1 text-xs"><span class="text-gray-400 w-5 flex-shrink-0">' +
                    q.no + '.</span><span class="flex-1 text-gray-600">' + q.pertanyaan +
                    '</span><span class="font-bold flex-shrink-0 px-2 py-0.5 rounded-full text-[10px]" style="color:' +
                    ansColor + ';background:' + ansBg + '">' + ansText + '</span></div>';
            });
            html += '</div></div>';
            const recs = {
                low: ['Jaga pola hidup sehat: makan bergizi, olahraga teratur, tidur cukup',
                    'Hindari kontak dengan penderita TBC aktif', 'Lakukan skrining ulang dalam 6 bulan ke depan',
                    'Pastikan ventilasi rumah baik dan mendapat sinar matahari'
                ],
                medium: ['Kunjungi Puskesmas atau fasyankes terdekat untuk konsultasi',
                    'Mintalah pemeriksaan dahak (BTA) atau rontgen paru',
                    'Hindari kontak erat dengan penderita TBC aktif',
                    'Gunakan masker jika batuk dan jaga kebersihan',
                    'Konsumsi makanan bergizi untuk meningkatkan daya tahan tubuh'
                ],
                high: ['SEGERA kunjungi Puskesmas atau Rumah Sakit terdekat',
                    'Mintalah pemeriksaan dahak (BTA) dan rontgen paru segera',
                    'Sampaikan semua keluhan yang Anda rasakan kepada dokter',
                    'Hindari kontak dengan orang lain untuk mencegah penularan', 'Gunakan masker medis setiap saat',
                    'Jangan menunda pemeriksaan — deteksi dini menyelamatkan nyawa'
                ]
            };
            html += '<div class="result-section" style="border-left:4px solid ' + color +
                '"><div class="result-section-title" style="color:' + color +
                '"><i class="fa-solid fa-clipboard-list"></i> Rekomendasi</div>';
            recs[resultStatus].forEach((r, i) => {
                html += '<div class="rec-item"><div class="rec-num" style="background:' + color + '15;color:' +
                    color + '">' + (i + 1) + '</div><span>' + r + '</span></div>';
            });
            html += '</div>';
            html +=
                '<div class="result-section" style="border-left:4px solid var(--primary)"><div class="result-section-title" style="color:var(--primary)"><i class="fa-solid fa-location-dot"></i> Fasyankes Rujukan Terdekat</div>';
            html += '<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">';
            const recommendedFasyankes = fasyankesData.filter(f => resultStatus === 'high' ? f.tipe === 'Rumah Sakit' :
                true).slice(0, 4);
            recommendedFasyankes.forEach(f => {
                html +=
                    '<div class="bg-gray-50 rounded-xl p-4 border border-gray-100 shadow-sm"><div class="font-bold text-xs mb-1">' +
                    f.nama +
                    '</div><div class="text-[11px] text-gray-500"><i class="fa-solid fa-phone mr-1" style="color:var(--primary)"></i>' +
                    f.telepon + '</div></div>';
            });
            html += '</div></div>';
            html +=
                '<div class="disclaimer-box"><i class="fa-solid fa-triangle-exclamation mr-1"></i><strong>Disclaimer:</strong> Hasil skrining ini bersifat skrining awal dan bukan diagnosis medis. Silakan kunjungi fasilitas kesehatan untuk pemeriksaan lebih lanjut.</div>';
            document.getElementById('result-content').innerHTML = html;
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    const ga = document.getElementById('gauge-arc');
                    if (ga) ga.style.strokeDashoffset = offset;
                });
            });
            const isGuest = !state.user;
            const registerBtn = isGuest
                ? '<button onclick="showRegisterAfterResult()" class="btn-primary !py-2.5 !px-5 text-sm !rounded-xl" style="background:linear-gradient(135deg,#D97706,#F59E0B)"><i class="fa-solid fa-user-plus mr-1"></i> Daftar untuk Simpan Akun</button>'
                : '';
            document.getElementById('result-actions').innerHTML =
                registerBtn +
                '<button onclick="downloadPDF()" class="btn-primary !py-2.5 !px-5 text-sm !rounded-xl"><i class="fa-solid fa-file-pdf mr-1"></i> Download PDF</button><button onclick="window.print()" class="btn-outline !py-2.5 !px-5 text-sm !rounded-xl"><i class="fa-solid fa-print mr-1"></i> Cetak</button><button onclick="startScreening()" class="btn-outline !py-2.5 !px-5 text-sm !rounded-xl"><i class="fa-solid fa-rotate mr-1"></i> Skrining Ulang</button><button onclick="backToHome()" class="btn-outline !py-2.5 !px-5 text-sm !rounded-xl"><i class="fa-solid fa-house mr-1"></i> Beranda</button>';
        }

        function downloadPDF() {
            if (!state.lastRecord) {
                showToast('Tidak ada hasil', 'error');
                return;
            }
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF('p', 'mm', 'a4');
            const r = state.lastRecord;
            const p = r.penduduk || {};
            const c = {
                low: [5, 150, 105],
                medium: [217, 119, 6],
                high: [220, 38, 38]
            } [r.resultStatus];
            const labels = {
                low: 'RISIKO RENDAH',
                medium: 'RISIKO SEDANG',
                high: 'RISIKO TINGGI'
            };
            const age = p.tanggal_lahir ? getAge(p.tanggal_lahir) : '-';
            const d = new Date(r.date);
            const dateStr = d.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            const timeStr = d.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });
            const noSkr = 'SKR-' + d.getFullYear() + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(r.id).slice(-
                6);
            const pageW = doc.internal.pageSize.getWidth();
            const mL = 20;
            const cW = pageW - 40;
            let y = 20;
            doc.setFillColor(15, 118, 110);
            doc.rect(0, 0, pageW, 28, 'F');
            doc.setTextColor(255, 255, 255);
            doc.setFontSize(18);
            doc.setFont('helvetica', 'bold');
            doc.text('SIGAP-TB', mL, 16);
            doc.setFontSize(9);
            doc.setFont('helvetica', 'normal');
            doc.text('Skrining TBC Mandiri', mL, 22);
            doc.text('No: ' + noSkr, pageW - mL, 16, {
                align: 'right'
            });
            doc.text(dateStr + ', ' + timeStr, pageW - mL, 22, {
                align: 'right'
            });
            y = 36;
            doc.setFillColor(c[0], c[1], c[2]);
            doc.roundedRect(mL, y, cW, 22, 3, 3, 'F');
            doc.setTextColor(255, 255, 255);
            doc.setFontSize(16);
            doc.setFont('helvetica', 'bold');
            doc.text(labels[r.resultStatus], pageW / 2, y + 10, {
                align: 'center'
            });
            doc.setFontSize(10);
            doc.setFont('helvetica', 'normal');
            doc.text('Skor: ' + r.score + ' dari 25', pageW / 2, y + 17, {
                align: 'center'
            });
            y += 30;
            doc.setTextColor(15, 118, 110);
            doc.setFontSize(11);
            doc.setFont('helvetica', 'bold');
            doc.text('INFORMASI PASIEN', mL, y);
            y += 2;
            doc.setDrawColor(15, 118, 110);
            doc.setLineWidth(0.5);
            doc.line(mL, y, mL + cW, y);
            y += 6;
            doc.setTextColor(30, 41, 59);
            doc.setFontSize(9);
            [
                ['Nama', p.nama || '-'],
                ['NIK', p.nik || '-'],
                ['Jenis Kelamin', p.jenis_kelamin || '-'],
                ['Tanggal Lahir', (p.tanggal_lahir ? formatDate(p.tanggal_lahir) : '-') + ' (' + age + ' th)'],
                ['Alamat', p.alamat || '-'],
                ['Berat Badan', r.beratBadan + ' kg'],
                ['Metode', 'Mandiri']
            ].forEach(row => {
                doc.setFont('helvetica', 'bold');
                doc.text(row[0] + ':', mL + 2, y);
                doc.setFont('helvetica', 'normal');
                doc.text(row[1], mL + 42, y);
                y += 5;
            });
            y += 4;
            if (r.keluhanPositif.length > 0) {
                doc.setTextColor(220, 38, 38);
                doc.setFontSize(11);
                doc.setFont('helvetica', 'bold');
                doc.text('KELUHAN TERDETEKSI (' + r.keluhanPositif.length + ')', mL, y);
                y += 6;
                doc.setTextColor(30, 41, 59);
                doc.setFontSize(9);
                doc.setFont('helvetica', 'normal');
                r.keluhanPositif.forEach(k => {
                    doc.setFillColor(220, 38, 38);
                    doc.circle(mL + 4, y - 1.2, 1.2, 'F');
                    doc.text(k, mL + 10, y);
                    y += 5;
                });
                y += 3;
            }
            if (r.informasiPositif.length > 0) {
                doc.setTextColor(217, 119, 6);
                doc.setFontSize(11);
                doc.setFont('helvetica', 'bold');
                doc.text('FAKTOR RISIKO (' + r.informasiPositif.length + ')', mL, y);
                y += 6;
                doc.setTextColor(30, 41, 59);
                doc.setFontSize(9);
                doc.setFont('helvetica', 'normal');
                r.informasiPositif.forEach(k => {
                    doc.setFillColor(217, 119, 6);
                    doc.circle(mL + 4, y - 1.2, 1.2, 'F');
                    doc.text(k, mL + 10, y);
                    y += 5;
                });
                y += 3;
            }
            const recs = {
                low: ['Jaga pola hidup sehat', 'Hindari kontak penderita TBC', 'Skrining ulang 6 bulan',
                    'Ventilasi rumah baik'
                ],
                medium: ['Kunjungi Puskesmas terdekat', 'Pemeriksaan dahak (BTA)', 'Hindari kontak erat',
                    'Gunakan masker', 'Gizi seimbang'
                ],
                high: ['SEGERA ke Puskesmas/RS', 'Pemeriksaan BTA & Rontgen', 'Sampaikan keluhan ke dokter',
                    'Hindari kontak orang lain', 'Gunakan masker medis', 'Deteksi dini selamatkan nyawa'
                ]
            };
            doc.setTextColor(c[0], c[1], c[2]);
            doc.setFontSize(11);
            doc.setFont('helvetica', 'bold');
            doc.text('REKOMENDASI', mL, y);
            y += 6;
            doc.setTextColor(30, 41, 59);
            doc.setFontSize(9);
            doc.setFont('helvetica', 'normal');
            recs[r.resultStatus].forEach((rec, i) => {
                doc.setFillColor(c[0], c[1], c[2]);
                doc.circle(mL + 4, y - 1.2, 1.5, 'F');
                doc.setTextColor(255, 255, 255);
                doc.setFontSize(7);
                doc.setFont('helvetica', 'bold');
                doc.text(String(i + 1), mL + 4, y - 0.7, {
                    align: 'center'
                });
                doc.setTextColor(30, 41, 59);
                doc.setFontSize(9);
                doc.setFont('helvetica', 'normal');
                doc.text(rec, mL + 10, y);
                y += 5;
            });
            y += 5;
            doc.setFillColor(255, 251, 235);
            doc.roundedRect(mL, y, cW, 14, 2, 2, 'F');
            doc.setTextColor(146, 64, 14);
            doc.setFontSize(7);
            doc.setFont('helvetica', 'bold');
            doc.text('Disclaimer: ', mL + 4, y + 5);
            doc.setFont('helvetica', 'normal');
            doc.text('Hasil skrining ini bukan diagnosis medis.', mL + 4 + doc.getTextWidth('Disclaimer: '), y + 5);
            y += 20;
            doc.setDrawColor(200, 200, 200);
            doc.line(mL, y, mL + cW, y);
            doc.setTextColor(150, 150, 150);
            doc.setFontSize(7);
            doc.text('DICETAK OLEH SISTEM SIGAP-TB | ' + dateStr + ' ' + timeStr, pageW / 2, y + 4, {
                align: 'center'
            });
            doc.save('Hasil_Skrining_TBC_' + (p.nama || 'Pasien').replace(/\s+/g, '_') + '.pdf');
            showToast('PDF berhasil diunduh', 'success');
        }

        function getAge(dateStr) {
            const t = new Date(),
                b = new Date(dateStr);
            let a = t.getFullYear() - b.getFullYear();
            const m = t.getMonth() - b.getMonth();
            if (m < 0 || (m === 0 && t.getDate() < b.getDate())) a--;
            return Math.max(0, a);
        }

        function formatDate(dateStr) {
            if (!dateStr) return '-';
            return new Date(dateStr).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        }

        function showRegisterAfterResult() {
            document.getElementById('modal-register-overlay').style.display = 'flex';
            if (state.penduduk) {
                document.getElementById('reg-name').value = state.penduduk.nama || '';
            }
        }

        function closeRegisterModal() {
            document.getElementById('modal-register-overlay').style.display = 'none';
        }

        async function submitRegisterAfterResult(e) {
            e.preventDefault();
            const name = document.getElementById('reg-name').value.trim();
            const email = document.getElementById('reg-email').value.trim();
            const phone = document.getElementById('reg-phone').value.trim();
            const password = document.getElementById('reg-password').value;
            const passwordConfirm = document.getElementById('reg-password-confirm').value;

            if (!name || !email || !phone || !password) {
                showToast('Harap lengkapi semua kolom', 'error');
                return;
            }
            if (password !== passwordConfirm) {
                showToast('Kata sandi tidak cocok', 'error');
                return;
            }

            const btn = document.getElementById('btn-register-submit');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Mendaftarkan...';

            try {
                const res = await apiFetch('/json/register', {
                    method: 'POST',
                    body: JSON.stringify({ name, email, phone, password }),
                });

                if (res.success) {
                    state.user = res.user;
                    closeRegisterModal();
                    showToast('Akun berhasil dibuat! Riwayat skrining tersimpan.', 'success');
                    updateAuthUI();

                    if (state.penduduk && state.penduduk.nik) {
                        await apiFetch('/json/penduduk', {
                            method: 'POST',
                            body: JSON.stringify(state.penduduk),
                        });
                    }

                    document.getElementById('result-actions').innerHTML =
                        '<button onclick="downloadPDF()" class="btn-primary !py-2.5 !px-5 text-sm !rounded-xl"><i class="fa-solid fa-file-pdf mr-1"></i> Download PDF</button><button onclick="window.print()" class="btn-outline !py-2.5 !px-5 text-sm !rounded-xl"><i class="fa-solid fa-print mr-1"></i> Cetak</button><button onclick="startScreening()" class="btn-outline !py-2.5 !px-5 text-sm !rounded-xl"><i class="fa-solid fa-rotate mr-1"></i> Skrining Ulang</button><button onclick="backToHome()" class="btn-outline !py-2.5 !px-5 text-sm !rounded-xl"><i class="fa-solid fa-house mr-1"></i> Beranda</button>';
                }
            } catch (err) {
                showToast(err.message || 'Gagal mendaftar', 'error');
            }

            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-user-plus mr-2"></i>Daftar & Simpan Hasil';
        }

        function showToast(message, type) {
            type = type || 'info';
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'toast toast-' + type;
            const icons = {
                success: 'fa-check-circle',
                error: 'fa-times-circle',
                warning: 'fa-exclamation-circle',
                info: 'fa-info-circle'
            };
            toast.innerHTML = '<i class="fa-solid ' + (icons[type] || icons.info) + ' mr-2"></i>' + message;
            container.appendChild(toast);
            setTimeout(() => {
                if (toast.parentNode) toast.parentNode.removeChild(toast)
            }, 3500);
        }

        async function init() {
            try {
                const [userRes, qRes] = await Promise.all([
                    apiFetch('/json/user'),
                    apiFetch('/json/pertanyaan'),
                ]);
                if (userRes.success && userRes.user) {
                    state.user = userRes.user;
                    state.penduduk = userRes.penduduk || null;
                }
                if (qRes.success && qRes.data) {
                    questions = qRes.data;
                }
            } catch (e) {
                console.warn('Init fetch error:', e);
            }
            showView('landing');
            updateAuthUI();
            renderFasyankes();
            const weightInput = document.getElementById('weight-input');
            if (weightInput) weightInput.addEventListener('input', function() {
                state.beratBadan = parseFloat(this.value) || 60
            });
        }
        init();
    </script>
</body>

</html>
