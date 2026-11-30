<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal resmi PRAKERIN & Magang Dinas Komunikasi dan Informatika Kabupaten Pacitan. Ekosistem pembinaan talenta digital dan kemitraan institusi pendidikan.">
    <meta name="theme-color" content="#ebf0f7">

    <title>PRAKERIN & Magang — DISKOMINFO Kabupaten Pacitan</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }

        /* ============================================================
           STAGE KANAN — TANPA HOVER SAMA SEKALI
           pointer-events: none membuat kursor "menembus" seluruh elemen,
           jadi tidak ada hover, tooltip, maupun reaksi apa pun.
        ============================================================ */
        .stage-viewport {
            position: relative;
            width: 100%;
            max-width: 600px;
            aspect-ratio: 1 / 1;
            margin-inline: auto;
            pointer-events: none;
            user-select: none;
            -webkit-user-select: none;
        }

        .stage-canvas {
            position: absolute;
            left: 0;
            top: 0;
            width: 600px;
            height: 600px;
            transform-origin: 0 0;
            perspective: 1500px;
            perspective-origin: 50% 38%;
        }

        .stage-canvas * { pointer-events: none !important; }

        .p3d { transform-style: preserve-3d; }

        /* Seluruh adegan: 3D sungguhan, bergoyang pelan sendiri (idle) */
        .scene {
            position: absolute;
            inset: 0;
            transform-style: preserve-3d;
            animation: scene-sway 14s ease-in-out infinite;
            will-change: transform;
        }

        /* ---------- HUB ---------- */
        .hub-core {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 244px;
            height: 300px;
            margin: -150px 0 0 -122px;
            transform-style: preserve-3d;
        }

        .hub-top {
            position: absolute;
            inset: 0;
            padding: 18px;
            background: #ebf0f7;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.85);
            box-shadow: inset 3px 3px 8px rgba(255, 255, 255, 0.9), inset -3px -3px 8px rgba(176, 190, 206, 0.35);
            transform: translateZ(70px);
            transform-style: preserve-3d;
        }

        .reactor-well {
            background-color: #ebf0f7;
            box-shadow:
                inset 6px 6px 12px #c0cddc,
                inset -6px -6px 12px #ffffff,
                0 0 24px rgba(59, 130, 246, 0.14);
        }

        /* ---------- KUBUS 3D (pod, node tengah, node orbit) ---------- */
        .node3d {
            position: absolute;
            width: var(--s);
            height: var(--s);
            margin: calc(var(--s) / -2) 0 0 calc(var(--s) / -2);
            transform-style: preserve-3d;
        }

        .lift {
            position: absolute;
            left: 0; top: 0;
            width: var(--s);
            height: var(--s);
            transform-style: preserve-3d;
            transform: translateZ(calc(var(--s) / 2));
            animation: lift-bob 5.4s ease-in-out infinite;
        }

        .cube {
            position: absolute;
            inset: 0;
            transform-style: preserve-3d;
            animation: cube-turn 20s linear infinite;
        }

        .face {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.65);
        }

        .face-top    { transform: translateZ(calc(var(--s) / 2));
                       background: linear-gradient(145deg, #fbfdff, #e3eaf4);
                       box-shadow: inset 2px 2px 6px #ffffff, inset -3px -3px 8px #c9d5e4; }
        .face-bottom { transform: rotateY(180deg) translateZ(calc(var(--s) / 2)); background: #c3cfdf; }
        .face-fn     { transform: rotateX(90deg)  translateZ(calc(var(--s) / 2)); background: linear-gradient(#dbe5f0, #c6d3e3); }
        .face-fs     { transform: rotateX(-90deg) translateZ(calc(var(--s) / 2)); background: linear-gradient(#c8d5e5, #b4c4d9); }
        .face-fe     { transform: rotateY(90deg)  translateZ(calc(var(--s) / 2)); background: linear-gradient(#d3deec, #bfcee1); }
        .face-fw     { transform: rotateY(-90deg) translateZ(calc(var(--s) / 2)); background: linear-gradient(#c1cfe1, #adbdd3); }

        .cube-shadow {
            position: absolute;
            left: 50%; top: 50%;
            width: calc(var(--s) * 1.6);
            height: calc(var(--s) * 1.6);
            margin: calc(var(--s) * -0.8) 0 0 calc(var(--s) * -0.8);
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(70, 90, 120, 0.3), transparent 65%);
            transform: translateZ(1px);
        }

        /* ---------- ORBIT ---------- */
        .ring-wrap {
            position: absolute;
            inset: 0;
            transform-style: preserve-3d;
        }

        .orbit-ring {
            position: absolute;
            border-radius: 9999px;
            transform-style: preserve-3d;
        }

        .orbit-ring.ring-a {
            width: 340px; height: 340px;
            left: 130px; top: 130px;
            border: 1.5px dashed rgba(59, 130, 246, 0.45);
            animation: spin-cw 42s linear infinite;
        }

        .orbit-ring.ring-b {
            width: 440px; height: 440px;
            left: 80px; top: 80px;
            border: 1.5px dotted rgba(120, 146, 180, 0.8);
            animation: spin-ccw 66s linear infinite;
        }

        /* Aura & sonar di lantai */
        .hub-glow {
            position: absolute;
            left: 50%; top: 50%;
            width: 340px; height: 340px;
            margin: -170px 0 0 -170px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.26), rgba(6, 182, 212, 0.09) 55%, transparent 72%);
            animation: glow-pulse 4.2s ease-in-out infinite;
        }

        .sonar {
            position: absolute;
            left: 50%; top: 50%;
            width: 260px; height: 260px;
            margin: -130px 0 0 -130px;
            border-radius: 9999px;
            border: 1.5px solid rgba(59, 130, 246, 0.5);
            opacity: 0;
            animation: sonar 5.4s ease-out infinite;
        }
        .sonar.s2 { animation-delay: 1.8s; }
        .sonar.s3 { animation-delay: 3.6s; }

        /* Kabel */
        .cable-flow {
            stroke-dasharray: 7 11;
            animation: dash-flow 1.1s linear infinite;
        }
        .cable-flow.rev { animation-direction: reverse; }

        @keyframes scene-sway {
            0%, 100% { transform: rotateX(46deg) rotateZ(-7deg); }
            50%      { transform: rotateX(38deg) rotateZ(7deg); }
        }
        @keyframes cube-turn { to { transform: rotateZ(360deg); } }
        @keyframes lift-bob {
            0%, 100% { transform: translateZ(calc(var(--s) / 2)); }
            50%      { transform: translateZ(calc(var(--s) / 2 + 12px)); }
        }
        @keyframes spin-cw  { to { transform: rotateZ(360deg); } }
        @keyframes spin-ccw { to { transform: rotateZ(-360deg); } }
        @keyframes dash-flow { to { stroke-dashoffset: -36; } }
        @keyframes glow-pulse {
            0%, 100% { transform: scale(0.92); opacity: 0.7; }
            50%      { transform: scale(1.08); opacity: 1; }
        }
        @keyframes sonar {
            0%   { transform: scale(0.8); opacity: 0.55; }
            100% { transform: scale(2.1); opacity: 0; }
        }

        /* Partikel semburan */
        .burst-particle {
            pointer-events: none;
            position: absolute;
            border-radius: 9999px;
            box-shadow: 2px 2px 6px #c5d0de, -2px -2px 6px #ffffff;
            will-change: transform, opacity;
        }

        @media (prefers-reduced-motion: reduce) {
            .stage-canvas *, .stage-canvas { animation: none !important; }
        }
    </style>
</head>

<body
    class="min-h-screen overflow-x-hidden bg-[#ebf0f7] text-slate-800 antialiased selection:bg-[#3b52f6] selection:text-white"
    x-data="{
        starMenuOpen: false,
        activeTabYear: 'all',
        filterType: 'all',
        searchQuery: '',
        sortBy: 'count_desc',
        replayBurst() {
            this.starMenuOpen = false;
            window.scrollTo({ top: 0, behavior: 'smooth' });
            setTimeout(() => { if (window.triggerBurst) window.triggerBurst(); }, 250);
        }
    }"
>

    {{-- ============================================================
         1. HEADER
    ============================================================ --}}
    <header class="sticky top-0 z-50 w-full px-4 pt-3 sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-7xl items-center justify-between rounded-2xl bg-[#ebf0f7]/95 px-4 py-3 shadow-[6px_6px_14px_#c5d0de,-6px_-6px_14px_#ffffff] backdrop-blur-md">

            <a href="{{ route('home') }}" class="group flex items-center ">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center">
                    <img src="{{ asset('image/logo.png') }}" alt="Logo Kabupaten Pacitan" class="h-12 w-12 object-contain">
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-extrabold tracking-tight text-slate-900 sm:text-base">DINAS KOMUNIKASI DAN INFORMATIKA</span>
                    </div>
                    <p class="text-[10px] font-semibold text-slate-500">Pemerintah Kabupaten Pacitan</p>
                </div>
            </a>

            <div class="flex items-center gap-3">
                <a href="#sekolah" class="btn-press neu-btn hidden items-center gap-2 rounded-xl px-4 py-2 text-xs font-bold text-slate-700 transition hover:text-[#3b52f6] sm:flex">
                    <i data-lucide="graduation-cap" class="h-4 w-4 text-[#3b52f6]"></i>
                    <span>Sekolah</span>
                </a>

                <div class="relative" @click.outside="starMenuOpen = false">
                    <button
                        type="button"
                        @click="starMenuOpen = !starMenuOpen"
                        title="Buka Menu Statistik, Profil & Fitur"
                        aria-label="Menu Opsi Navigasi"
                        :class="starMenuOpen ? 'neu-active text-[#3b52f6]' : 'neu-btn text-amber-500'"
                        class="btn-press flex h-8 items-center gap-2 rounded-xl px-3 transition hover:text-[#3b52f6]"
                    >
                        <span class="hidden text-xs font-extrabold text-slate-800 sm:inline">Menu</span>
                        <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-slate-500 transition-transform" :class="starMenuOpen ? 'rotate-180' : ''"></i>
                    </button>

                    <div
                        x-show="starMenuOpen"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                        class="absolute right-0 z-50 mt-2.5 w-64 rounded-2xl border border-white/60 bg-[#ebf0f7] p-2.5 shadow-[10px_10px_24px_#c5d0de,-10px_-10px_24px_#ffffff]"
                    >

                        <div class="mt-1 space-y-1">
                            <a href="{{ route('analytics.index') }}" class="btn-press group flex items-center gap-3 rounded-xl p-2.5 text-xs font-bold text-slate-800 transition hover:bg-[#dfe7f2]">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg neu-inset text-[#3b52f6] group-hover:scale-105">
                                    <i data-lucide="chart-no-axes-combined" class="h-4 w-4"></i>
                                </span>
                                <div>
                                    <p class="font-extrabold text-slate-900 group-hover:text-[#3b52f6]">Statistik</p>
                                </div>
                            </a>

                            <a href="{{ route('profile.index') }}" class="btn-press group flex items-center gap-3 rounded-xl p-2.5 text-xs font-bold text-slate-800 transition hover:bg-[#dfe7f2]">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg neu-inset text-teal-600 group-hover:scale-105">
                                    <i data-lucide="building-2" class="h-4 w-4"></i>
                                </span>
                                <div>
                                    <p class="font-extrabold text-slate-900 group-hover:text-teal-600">Profile</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </header>

    <main class="relative">

        {{-- ============================================================
             2. HERO
        ============================================================ --}}
        <section class="relative overflow-hidden px-4 pb-10 pt-8 sm:px-6 sm:pt-12 lg:px-8">

            <div class="pointer-events-none absolute inset-0 -z-10">
                <div class="absolute -right-24 top-0 h-[460px] w-[460px] rounded-full bg-[#dbe5f2]/60 blur-[120px]"></div>
                <div class="absolute -left-24 bottom-0 h-[320px] w-[320px] rounded-full bg-[#e3ecf8]/80 blur-[100px]"></div>
            </div>

            <div class="mx-auto max-w-7xl">
                <div class="grid items-center gap-8 lg:grid-cols-12 lg:gap-6">

                    {{-- KIRI --}}
                    <div class="z-20 text-left lg:col-span-6">

                        {{-- Headline --}}
                        <h1 class="hero-headline text-4xl font-black leading-[1.08] tracking-tight text-slate-900 sm:text-5xl lg:text-6xl xl:text-[4.1rem]">
                            <span class="block text-slate-900">DINAS KOMUNIKASI</span>
                            <span class="block text-slate-900">DAN INFORMATIKA</span>
                            <span class="mt-2 block bg-gradient-to-r from-[#3b52f6] via-[#2563eb] to-[#06b6d4] bg-clip-text text-3xl font-black tracking-tight text-transparent sm:text-4xl lg:text-5xl">
                                Pemerintah Kabupaten Pacitan
                            </span>
                        </h1>

                        {{-- Subtitle --}}
                        <p class="hero-subtitle mt-6 max-w-xl text-base font-normal leading-relaxed text-slate-600 sm:text-lg">
                            Platform pengelolaan dan evaluasi siswa PKL & Magang di Dinas Komunikasi dan Informatika Kabupaten Pacitan secara terstruktur, transparan, dan efisien
                        </p>

                        {{-- CTA Actions (Tanpa hover, klik taktil aktif saja) --}}
                        <div class="hero-actions my-8 flex flex-wrap items-center gap-4">
                            <a href="#sekolah" class="btn-press neu-primary flex items-center gap-3 rounded-2xl px-7 py-4 text-sm font-extrabold text-white shadow-lg transition-transform active:scale-95 sm:text-base">
                                <i data-lucide="graduation-cap" class="h-5 w-5"></i>
                                <span>Jelajahi Mitra Sekolah</span>
                                <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </a>

                            <a href="{{ route('analytics.index') }}" class="btn-press neu-btn flex items-center gap-3 rounded-2xl px-6 py-4 text-sm font-extrabold text-slate-800 transition-transform active:scale-95 sm:text-base">
                                <i data-lucide="chart-no-axes-combined" class="h-5 w-5 text-[#3b52f6]"></i>
                                <span>Halaman Statistik</span>
                            </a>
                        </div>
                    </div>


                    {{-- ============================================================
                         KANAN
                    ============================================================ --}}
                    <div class="lg:col-span-6" aria-hidden="true">
                        <div id="stage-viewport" class="stage-viewport">
                            <div id="stage-canvas" class="stage-canvas">

                                @php
                                    // Kubus 3D: top + 4 sisi + bawah. Ikon ada di atas & sisi.
                                    $cube = function (string $icon, string $color, int $s, float $delay = 0, int $dur = 20) {
                                        $ic = max(12, (int) ($s * 0.42));
                                        $faces = '';
                                        foreach (['top', 'bottom', 'fn', 'fs', 'fe', 'fw'] as $f) {
                                            $inner = $f === 'bottom' ? '' : '<i data-lucide="' . $icon . '" style="width:' . $ic . 'px;height:' . $ic . 'px"></i>';
                                            $faces .= '<div class="face face-' . $f . ' ' . $color . '">' . $inner . '</div>';
                                        }
                                        return '<div class="lift" style="animation-delay:-' . $delay . 's"><div class="cube" style="animation-duration:' . $dur . 's;animation-delay:-' . $delay . 's">' . $faces . '</div></div><div class="cube-shadow"></div>';
                                    };

                                    $pods = [
                                        [90, 90,   'cpu',            'text-[#3b52f6]',    0],
                                        [510, 90,  'award',          'text-amber-500',    3],
                                        [90, 510,  'shield-check',   'text-emerald-600',  6],
                                        [510, 510, 'graduation-cap', 'text-cyan-600',     9],
                                    ];
                                    $mids = [
                                        [300, 38,  'server',   'text-indigo-600', 2],
                                        [562, 300, 'wifi',     'text-sky-500',    5],
                                        [300, 562, 'database', 'text-teal-600',   8],
                                        [38, 300,  'binary',   'text-sky-600',    11],
                                    ];
                                    $ringA = [
                                        [170, 0,   'sparkles', 'text-indigo-500', 1],
                                        [317, 255, 'zap',      'text-amber-500',  4],
                                        [23, 255,  'layers',   'text-teal-600',   7],
                                    ];
                                    $ringB = [
                                        [410, 110, 'cloud',    'text-sky-500',    2],
                                        [220, 440, 'lock',     'text-emerald-600', 6],
                                        [30, 110,  'activity', 'text-rose-500',   10],
                                    ];

                                    // 8 kabel ke hub + 8 kabel perimeter keliling (total 16, koordinat rapi di 600x600)
                                    $cables = [
                                        ['M90 90 C -220 90, 50 150, 300 300',      'gBlue',   2.6, false],
                                        ['M510 90 C 200 -100, 500 100, 300 300',     'gAmber',  2.6, true],
                                        ['M510 90 C 200 300, 1000 50, 510 510',   'gAmber',  2.6, true],
                                        ['M90 510 C 310 510, 300 400, 300 300',    'gGreen',  2.6, true],
                                        ['M510 510 C 150 300, 350 750, 90 510',   'gGreen',  2.6, true],
                                        ['M90 510 C -400 -30, 380 280, 300 38',       'gGreen',  1.8, false],
                                        ['M90 510 C 400 400, -300 380, 90 90',       'gGreen',  2.6, false],
                                        ['M510 510 C 220 510, 400 300, 300 300',   'gIndigo', 2.6, false],
                                        ['M300 38 C 330 120, 270 200, 300 300',    'gBlue',   2.2, false],
                                        ['M562 300 C 480 330, 400 270, 300 300',   'gAmber',  2.2, true],
                                        ['M300 562 C 270 480, 330 400, 300 300',   'gGreen',  2.2, false],
                                        ['M38 300 C 120 270, 200 330, 300 300',    'gIndigo', 2.2, true],
                                        ['M90 90 C 150 50, 220 38, 300 38',        'gBlue',   1.8, false],
                                        ['M510 90 C 350 250, 662 220, 562 300',    'gAmber',  1.8, false],
                                        ['M562 300 C 562 380, 550 450, 510 510',   'gIndigo', 1.8, false],
                                        ['M510 510 C 450 550, 380 562, 300 562',   'gBlue',   1.8, false],
                                        ['M510 90 C 750 550, 680 80, 300 562',   'gBlue',   1.8, false],
                                        ['M300 38 C 50 100, -100 -400, 38 300',   'gBlue',   1.8, false],
                                        ['M300 562 C 200 500, 200 600, 90 510',    'gGreen',  1.8, false],
                                        ['M90 510 C 200 400, 38 380, 38 300',       'gGreen',  1.8, false],
                                        ['M38 300 C 38 220, 50 150, 90 90',        'gBlue',   1.8, false],
                                    ];
                                    $gradColor = ['gBlue' => '#3b52f6', 'gAmber' => '#f59e0b', 'gGreen' => '#10b981', 'gIndigo' => '#6366f1'];
                                @endphp

                                <div class="scene">


                                    <div class="hub-glow"></div>
                                    <div class="sonar"></div>
                                    <div class="sonar s2"></div>

                                    {{-- KABEL & PAKET DATA (di lantai, viewBox 600x600) --}}
                                    <svg id="circuit-cables-svg" class="circuit-cables-svg absolute inset-0" width="600" height="600" viewBox="0 0 600 600" fill="none" style="overflow:visible">

                                        @foreach ($cables as $i => $c)
                                            @php
                                                $id = 'cb' . $i;
                                                $col = $gradColor[$c[1]];
                                                $dur = number_format(2.3 + ($i % 5) * 0.35, 2, '.', '');
                                                $begin = number_format($i * 0.37, 2, '.', '');
                                                $isHub = $i < 8;
                                            @endphp
                                            <path id="{{ $id }}" d="{{ $c[0] }}" stroke="#c5d0de" stroke-width="{{ $c[2] + 1.6 }}" stroke-linecap="round" />
                                            <path d="{{ $c[0] }}" stroke="#ffffff" stroke-width="1.3" stroke-linecap="round" opacity=".9" />
                                            <path class="cable-flow {{ $c[3] ? 'rev' : '' }}" d="{{ $c[0] }}" stroke="url(#{{ $c[1] }})" stroke-width="{{ $c[2] }}" stroke-linecap="round" />

                                            <circle r="{{ $isHub ? 5 : 3.8 }}" fill="{{ $col }}" stroke="#ffffff" stroke-width="1.4">
                                                <animateMotion dur="{{ $dur }}s" repeatCount="indefinite" begin="{{ $begin }}s" @if ($c[3]) keyPoints="1;0" keyTimes="0;1" calcMode="linear" @endif>
                                                    <mpath href="#{{ $id }}" />
                                                </animateMotion>
                                            </circle>

                                            @if ($isHub)
                                                {{-- paket balik arah: hub -> node --}}
                                                <circle r="3.6" fill="#ffffff" stroke="{{ $col }}" stroke-width="1.6">
                                                    <animateMotion dur="{{ number_format($dur + 0.9, 2, '.', '') }}s" repeatCount="indefinite" begin="{{ number_format($begin + 0.6, 2, '.', '') }}s" @if (! $c[3]) keyPoints="1;0" keyTimes="0;1" calcMode="linear" @endif>
                                                        <mpath href="#{{ $id }}" />
                                                    </animateMotion>
                                                </circle>
                                            @endif
                                        @endforeach
                                    </svg>

                                    {{-- ORBIT: ring berputar membawa kubus kecil --}}
                                    <div class="ring-wrap" data-fx="ring">
                                        <div class="orbit-ring ring-a">
                                            @foreach ($ringA as $n)
                                                <div class="node3d" style="left:{{ $n[0] }}px; top:{{ $n[1] }}px; --s:28px;">
                                                    {!! $cube($n[2], $n[3], 28, $n[4], 14) !!}
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="ring-wrap" data-fx="ring">
                                        <div class="orbit-ring ring-b">
                                            @foreach ($ringB as $n)
                                                <div class="node3d" style="left:{{ $n[0] }}px; top:{{ $n[1] }}px; --s:28px;">
                                                    {!! $cube($n[2], $n[3], 28, $n[4], 16) !!}
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    {{-- HUB TENGAH --}}
                                    <div class="hub-core" id="stage-hub">

                                        <div class="hub-top">
                                            <div class="flex items-center justify-between border-b border-slate-200/70 pb-3">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="h-2 w-2 rounded-full bg-rose-400"></span>
                                                    <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                                                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                                    <span class="ml-1 font-mono text-[9px] font-bold uppercase tracking-wider text-slate-500">SYS // CORE 4.0</span>
                                                </div>
                                                <div class="flex items-center gap-1.5 rounded-full neu-inset-sm px-2 py-0.5 text-[8px] font-extrabold text-[#3b52f6]">
                                                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                                                    <span>ACTIVE</span>
                                                </div>
                                            </div>

                                            <div class="p3d relative my-3 flex items-center justify-center">
                                                <div class="reactor-well p3d relative flex h-32 w-32 items-center justify-center rounded-full" style="transform: translateZ(8px);">
                                                    <div class="absolute inset-1 rounded-full border border-dashed border-[#3b52f6]/40 animate-spin [animation-duration:18s]"></div>
                                                    <div class="absolute inset-4 rounded-full border border-dotted border-cyan-500/40 animate-spin [animation-direction:reverse] [animation-duration:12s]"></div>
                                                    <div class="absolute inset-3 rounded-full bg-gradient-to-tr from-[#3b52f6]/10 to-[#06b6d4]/10 blur-sm"></div>

                                                    <div class="relative flex h-20 w-20 items-center justify-center" style="transform: translateZ(3px);">
                                                        <img src="{{ asset('image/logo.png') }}" alt="" class="h-20 w-20 object-contain">
                                                    </div>

                                                    <span class="absolute top-1.5 h-1.5 w-1.5 rounded-full bg-[#3b52f6] shadow-[0_0_5px_#3b52f6]"></span>
                                                    <span class="absolute bottom-1.5 h-1.5 w-1.5 rounded-full bg-emerald-500 shadow-[0_0_5px_#10b981]"></span>
                                                    <span class="absolute left-1.5 h-1.5 w-1.5 rounded-full bg-cyan-500 shadow-[0_0_5px_#06b6d4]"></span>
                                                    <span class="absolute right-1.5 h-1.5 w-1.5 rounded-full bg-amber-500 shadow-[0_0_5px_#f59e0b]"></span>
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-3 gap-2 border-t border-slate-200/70 pt-3">
                                                <div class="rounded-xl neu-inset-sm p-2 text-center">
                                                    <span class="block font-mono text-[8px] font-bold text-slate-400">PDP</span>
                                                    <span class="font-mono text-[9px] font-black text-emerald-600">SECURE</span>
                                                </div>
                                                <div class="rounded-xl neu-inset-sm p-2 text-center">
                                                    <span class="block font-mono text-[8px] font-bold text-slate-400">LINK</span>
                                                    <span class="font-mono text-[9px] font-black text-[#3b52f6]">16 BUS</span>
                                                </div>
                                                <div class="rounded-xl neu-inset-sm p-2 text-center">
                                                    <span class="block font-mono text-[8px] font-bold text-slate-400">MODE</span>
                                                    <span class="font-mono text-[9px] font-black text-cyan-600">TALENTA</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- 4 POD SUDUT (kubus besar) --}}
                                    @foreach ($pods as $p)
                                        <div class="node3d" data-burst="pod" style="left:{{ $p[0] }}px; top:{{ $p[1] }}px; --s:60px;">
                                            {!! $cube($p[2], $p[3], 60, $p[4], 22) !!}
                                        </div>
                                    @endforeach

                                    {{-- 4 NODE TENGAH-SISI (kubus sedang) --}}
                                    @foreach ($mids as $m)
                                        <div class="node3d" data-burst="pod" style="left:{{ $m[0] }}px; top:{{ $m[1] }}px; --s:44px;">
                                            {!! $cube($m[2], $m[3], 44, $m[4], 18) !!}
                                        </div>
                                    @endforeach

                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        {{-- ============================================================
             3. CPU STAGE — full Tailwind CSS (tepat di bawah hero)
        ============================================================ --}}
        @php
    $W = 740; $H = 240;
    $edgeL = 228;        // tepi kiri panel
    $edgeR = $W - 228;   // tepi kanan panel
    $mid   = 124;        // garis tengah (lurus)

    // ---- Pengaturan kerapatan ----
    $count   = 15;   // jumlah garis per sisi (ganjil agar ada 1 garis lurus di tengah)
    $gap     = 12;   // jarak antar garis dekat panel (px) -> kecil = lebih rapat
    $spread  = 1.35; // seberapa melebar di tepi layar (1 = sejajar, makin besar makin menyebar)
    $palette = ['#f59e0b', '#3b82f6', '#22c55e', '#f43f5e', '#06b6d4', '#6366f1'];

    // [y dekat panel, y di tepi layar, warna dot, durasi, delay]
    $lines = [];
    $half  = intdiv($count, 2);

    for ($n = 0; $n < $count; $n++) {
        $offset = ($n - $half) * $gap;                         // -84 ... 0 ... +84
        $y0     = $mid + $offset;                              // posisi dekat panel
        $y1     = max(4, min($H - 4, $mid + $offset * $spread)); // posisi di tepi layar

        $lines[] = [
            $y0,
            $y1,
            $palette[$n % count($palette)],
            3.6 + (($n * 7) % 5) * 0.45,   // durasi bervariasi 3.6 - 5.4 dtk
            (($n * 13) % 9) * 0.37,        // delay bervariasi agar dot tidak serempak
        ];
    }

    $linePaths = [];
    foreach ($lines as $k => [$y0, $y1, $color, $dur, $delay]) {
        // titik awal tikungan sedikit berbeda per garis supaya lengkungannya organik
        $bend = 120 + (($k * 11) % 6) * 8; // 120 - 160

        // sisi kiri: dari tepi layar -> panel (data masuk)
        $linePaths[] = [
            'id'    => "l{$k}",
            'd'     => "M0 {$y1} C " . ($bend - 80) . " {$y1}, " . ($bend - 60) . " {$y0}, {$bend} {$y0} L{$edgeL} {$y0}",
            'color' => $color, 'dur' => $dur, 'delay' => $delay,
        ];
        // sisi kanan: dari panel -> tepi layar (data keluar)
        $linePaths[] = [
            'id'    => "r{$k}",
            'd'     => "M{$edgeR} {$y0} L" . ($W - $bend) . " {$y0} C " . ($W - $bend + 60) . " {$y0}, " . ($W - $bend + 80) . " {$y1}, {$W} {$y1}",
            'color' => $color, 'dur' => $dur + 0.6, 'delay' => $delay + 0.5,
        ];
    }
@endphp

        <section class="relative">
            <div class="mx-auto max-w-7xl">
                <div id="stage-cpu"
                     class="relative mx-auto aspect-[740/240] w-full max-w-[1040px] select-none overflow-visible"
                     aria-hidden="true">

                    {{-- ================= GARIS PUTUS-PUTUS ================= --}}
                    <svg class="absolute inset-0 h-full w-full" viewBox="0 0 {{ $W }} {{ $H }}" fill="none" style="overflow:visible">

                        @foreach ($linePaths as $lp)
                            <path id="{{ $lp['id'] }}" d="{{ $lp['d'] }}"
                                  stroke="#cbd5e1"
                                  class="stroke-slate-300"
                                  stroke-width="1.2" stroke-dasharray="4 5" stroke-linecap="round" />

                            {{-- dot bercahaya yang berjalan di sepanjang garis --}}
                            <g>
                                <circle r="8" fill="{{ $lp['color'] }}" opacity=".2">
                                    <animateMotion dur="{{ $lp['dur'] }}s" begin="{{ $lp['delay'] }}s" repeatCount="indefinite">
                                        <mpath href="#{{ $lp['id'] }}" />
                                    </animateMotion>
                                </circle>
                                <circle r="3.5" fill="{{ $lp['color'] }}">
                                    <animateMotion dur="{{ $lp['dur'] }}s" begin="{{ $lp['delay'] }}s" repeatCount="indefinite">
                                        <mpath href="#{{ $lp['id'] }}" />
                                    </animateMotion>
                                </circle>
                            </g>
                        @endforeach
                    </svg>

                    {{-- fade tepi kiri & kanan agar garis menyatu dengan background halaman --}}
                    <div class="pointer-events-none absolute inset-y-0 left-0 w-12 bg-gradient-to-r from-[#ebf0f7] to-transparent sm:w-16"></div>
                    <div class="pointer-events-none absolute inset-y-0 right-0 w-12 bg-gradient-to-l from-[#ebf0f7] to-transparent sm:w-16"></div>

                    {{-- ================= PANEL TENGAH ================= --}}
                    <div class="absolute left-[30.8%] top-[6%] h-[88%] w-[38.4%] rounded-[28px] p-[2.5px] shadow-[0_16px_40px_-10px_rgba(37,99,235,0.25)]"
                         style="background-color: #0f172a;
                                background-image:
                                    radial-gradient(rgba(56, 189, 248, 0.4) 1px, transparent 1px),
                                    repeating-linear-gradient(45deg, rgba(37, 99, 235, 0.25) 0, rgba(37, 99, 235, 0.25) 2px, transparent 2px, transparent 6px),
                                    linear-gradient(135deg, #1d4ed8 0%, #0284c7 50%, #0f172a 100%);
                                background-size: 8px 8px, 12px 12px, 100% 100%;">

                        {{--
                            Semua ukuran teks memakai satuan cqw (persen lebar kartu ini),
                            jadi tipografi selalu proporsional dengan kartu, di layar apa pun.
                            max(px, cqw) = batas minimum agar tetap terbaca.
                        --}}
                        <div class="relative flex h-full w-full flex-col items-center justify-center overflow-hidden rounded-[26px] px-[7%] py-[4%] text-center shadow-[0_12px_36px_-10px_rgba(15,23,42,0.12),0_2px_8px_rgba(15,23,42,0.04)] backdrop-blur-md"
                             style="container-type:inline-size">

                            {{-- Headline --}}
                            <h2 class="relative mt-[4cqw] text-[max(15px,14.5cqw)] font-black leading-[0.95] tracking-[-0.06em] text-slate-900">
                                <span class="block">
                                    Ruang
                                    <span class="font-light italic tracking-[-0.02em] text-slate-400">untuk</span>
                                </span>
                                <span class="relative inline-block pb-[0.5cqw] text-white">
                                    bertumbuh.
                                </span>
                            </h2>

                        </div>
                    </div>{{-- /panel tengah --}}

                </div>{{-- /#stage-cpu --}}
            </div>
        </section>


        {{-- ============================================================
             5. DIREKTORI SEKOLAH & PERGURUAN TINGGI MITRA (#sekolah)
        ============================================================ --}}
        <section id="sekolah" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full neu-inset-sm px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-[#3b52f6]">
                        <i data-lucide="graduation-cap" class="h-3.5 w-3.5"></i>
                        <span>Direktori Institusi Pendidikan</span>
                    </div>
                    <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                        Sekolah & Perguruan Tinggi Mitra
                    </h2>
                    <p class="mt-1 max-w-2xl text-xs font-medium text-slate-600 sm:text-sm">
                        Data institusi pendidikan yang berkolaborasi dalam program pembinaan talenta, teragregasi secara aman tanpa menampilkan identitas personal siswa.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-1.5 rounded-xl neu-inset-sm px-3 py-1.5 text-[11px] font-bold text-emerald-700">
                    <i data-lucide="shield-check" class="h-3.5 w-3.5 text-emerald-600"></i>
                    <span>Privasi Siswa Aman</span>
                </div>
            </div>

            <div class="rounded-3xl neu-card p-5 sm:p-7">

                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="mr-1 text-xs font-bold uppercase text-slate-400">Tipe:</span>
                        <button type="button" @click="filterType = 'all'" :class="filterType === 'all' ? 'neu-active text-[#3b52f6]' : 'neu-btn text-slate-700'" class="btn-press rounded-xl px-3.5 py-2 text-xs font-bold transition">Semua Tipe</button>
                        <button type="button" @click="filterType = 'prakerin'" :class="filterType === 'prakerin' ? 'neu-active text-[#3b52f6]' : 'neu-btn text-slate-700'" class="btn-press rounded-xl px-3.5 py-2 text-xs font-bold transition">Siswa SMK</button>
                        <button type="button" @click="filterType = 'magang'" :class="filterType === 'magang' ? 'neu-active text-[#3b52f6]' : 'neu-btn text-slate-700'" class="btn-press rounded-xl px-3.5 py-2 text-xs font-bold transition">Mahasiswa Kampus</button>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="mr-1 text-xs font-bold uppercase text-slate-400">Tahun:</span>
                        <button type="button" @click="activeTabYear = 'all'" :class="activeTabYear === 'all' ? 'neu-active text-[#3b52f6]' : 'neu-btn text-slate-700'" class="btn-press rounded-xl px-3 py-1.5 text-xs font-bold transition">Semua</button>
                        @foreach ($availableYears as $year)
                            <button type="button" @click="activeTabYear = '{{ $year }}'" :class="activeTabYear === '{{ $year }}' ? 'neu-active text-[#3b52f6]' : 'neu-btn text-slate-700'" class="btn-press rounded-xl px-3 py-1.5 text-xs font-bold transition">{{ $year }}</button>
                        @endforeach
                    </div>

                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <div class="relative w-full sm:w-52">
                            <i data-lucide="search" class="absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"></i>
                            <input type="text" x-model="searchQuery" placeholder="Cari institusi..." class="neu-input w-full py-1.5 pl-8 pr-3 text-xs font-medium text-slate-800 placeholder:text-slate-400">
                        </div>

                        <select x-model="sortBy" class="neu-input px-2.5 py-1.5 text-xs font-semibold text-slate-700">
                            <option value="count_desc">Peserta Terbanyak</option>
                            <option value="name_asc">Nama (A - Z)</option>
                            <option value="year_desc">Tahun Terbaru</option>
                        </select>
                    </div>

                </div>

                <div
                    x-data="{
                        items: {{ json_encode($institutions) }},
                        get filteredItems() {
                            return this.items.filter(item => {
                                const matchType = this.filterType === 'all' || item.type === this.filterType;
                                const matchYear = this.activeTabYear === 'all' || item.years.includes(parseInt(this.activeTabYear));
                                const matchQuery = !this.searchQuery.trim() || item.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || (item.majors && item.majors.toLowerCase().includes(this.searchQuery.toLowerCase()));
                                return matchType && matchYear && matchQuery;
                            }).sort((a, b) => {
                                if (this.sortBy === 'count_desc') return b.count - a.count;
                                if (this.sortBy === 'name_asc') return a.name.localeCompare(b.name);
                                if (this.sortBy === 'year_desc') return b.latest_year - a.latest_year;
                                return 0;
                            });
                        }
                    }"
                    class="mt-6"
                >
                    <div class="mb-4 flex items-center justify-between text-xs text-slate-500">
                        <span>Menampilkan <strong class="text-slate-900" x-text="filteredItems.length"></strong> institusi</span>
                        <span class="text-[11px] text-slate-400">Agregasi resmi Diskominfo Pacitan</span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <template x-for="item in filteredItems" :key="item.name + item.type">
                            <div class="neu-card group flex flex-col justify-between p-5 transition duration-200">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-center gap-1.5">
                                            <span :class="item.type === 'magang' ? 'bg-indigo-100 text-indigo-700' : 'bg-blue-100 text-[#3b52f6]'" class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wide" x-text="item.type_label"></span>
                                            <span class="rounded-full neu-inset-sm px-2 py-0.5 text-[10px] font-bold text-slate-600" x-text="'Thn ' + item.latest_year"></span>
                                        </div>
                                        <span class="flex h-7 w-7 items-center justify-center rounded-xl neu-inset text-slate-600 group-hover:text-[#3b52f6]">
                                            <i data-lucide="building" class="h-3.5 w-3.5"></i>
                                        </span>
                                    </div>

                                    <h4 class="mt-3 text-sm font-extrabold text-slate-900 group-hover:text-[#3b52f6]" x-text="item.name"></h4>

                                    <div class="mt-2 text-xs text-slate-600">
                                        <span class="text-[10px] font-bold uppercase text-slate-400">Jurusan / Keahlian:</span>
                                        <p class="font-semibold text-slate-700" x-text="item.majors || 'Kompetensi Terapan'"></p>
                                    </div>
                                </div>

                                <div class="mt-4 flex items-center justify-between border-t border-slate-200/60 pt-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold text-slate-500">Jumlah Peserta:</span>
                                        <span class="rounded-lg neu-inset-sm px-2 py-0.5 text-xs font-extrabold text-slate-900" x-text="item.count + ' Orang'"></span>
                                    </div>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Mitra Resmi</span>
                                    </span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div x-show="filteredItems.length === 0" class="rounded-2xl neu-inset p-8 text-center" x-cloak>
                        <i data-lucide="folder-search" class="mx-auto h-8 w-8 text-slate-400"></i>
                        <p class="mt-2 text-xs font-bold text-slate-700">Tidak ada institusi yang sesuai filter</p>
                        <button type="button" @click="filterType = 'all'; activeTabYear = 'all'; searchQuery = ''" class="btn-press neu-btn mt-3 inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-bold text-[#3b52f6]">
                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                            <span>Reset Filter</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>


        {{-- ============================================================
             6. CTA PENUTUP
        ============================================================ --}}
        <section class="mx-auto max-w-7xl px-4 pb-4 sm:px-6 lg:px-8">
            <div class="neu-card relative overflow-hidden rounded-3xl p-8 sm:p-10">
                <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-[#3b52f6]/10 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-12 left-10 h-40 w-40 rounded-full bg-cyan-400/10 blur-3xl"></div>

                <div class="relative flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                    <div class="max-w-xl">
                        <h2 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                            Lihat capaian program secara transparan
                        </h2>
                        <p class="mt-2 text-xs font-medium leading-relaxed text-slate-600 sm:text-sm">
                            Buka halaman statistik untuk melihat tren peserta per tahun, sebaran institusi, dan performa program PRAKERIN & Magang.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('analytics.index') }}" class="btn-press neu-primary group flex items-center gap-2.5 rounded-2xl px-6 py-3.5 text-xs font-bold text-white shadow-lg sm:text-sm">
                            <i data-lucide="chart-no-axes-combined" class="h-4 w-4"></i>
                            <span>Buka Statistik</span>
                            <i data-lucide="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-1"></i>
                        </a>
                        <a href="{{ route('profile.index') }}" class="btn-press neu-btn flex items-center gap-2.5 rounded-2xl px-5 py-3.5 text-xs font-bold text-slate-800 transition hover:text-[#3b52f6] sm:text-sm">
                            <i data-lucide="building-2" class="h-4 w-4 text-teal-600"></i>
                            <span>Profile Utama</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>


    {{-- FOOTER --}}
    <footer class="mt-16 border-t border-slate-200/80 bg-[#ebf0f7] py-8 text-slate-600">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('image/logo.png') }}" alt="Logo Pacitan" class="h-7 w-7 object-contain">
                    <div>
                        <span class="text-xs font-extrabold text-slate-900">PRAKERIN DISKOMINFO PACITAN</span>
                        <p class="text-[10px] text-slate-500">&copy; {{ date('Y') }} Dinas Komunikasi dan Informatika Kabupaten Pacitan</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4 text-xs font-semibold text-slate-600">
                    <a href="#sekolah" class="hover:text-[#3b52f6]">Mitra Sekolah</a>
                    <a href="{{ route('analytics.index') }}" class="hover:text-[#3b52f6]">Halaman Statistik</a>
                    <a href="{{ route('profile.index') }}" class="hover:text-[#3b52f6]">Profile Utama</a>
                </div>
            </div>

            <div class="mt-4 text-center text-[10px] text-slate-400">
                Data teragregasi secara aman demi menjamin kerahasiaan dan privasi data siswa (Undang-Undang Perlindungan Data Pribadi).
            </div>
        </div>
    </footer>


    @include('partials.page-transition')

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons({ attrs: { 'stroke-width': 1.8 } });
        }

        // --- Skala kanvas 600x600 agar muat di lebar kontainer apa pun ---
        const viewport = document.getElementById('stage-viewport');
        const canvas = document.getElementById('stage-canvas');

        function fitStage() {
            if (!viewport || !canvas) return;
            const s = viewport.clientWidth / 600;
            canvas.style.transform = 'scale(' + s + ')';
        }
        fitStage();
        window.addEventListener('resize', fitStage);
        if (window.ResizeObserver && viewport) new ResizeObserver(fitStage).observe(viewport);

        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!window.gsap) {
            window.triggerBurst = function () {};
            return;
        }

        // --- Partikel semburan dari bawah stage ---
        function createBurstParticles() {
            if (reduced || !viewport) return;
            const colors = [
                'linear-gradient(135deg, rgba(59,130,246,.95), rgba(6,182,212,.85))',
                'linear-gradient(135deg, rgba(16,185,129,.95), rgba(52,211,153,.85))',
                'linear-gradient(135deg, rgba(245,158,11,.95), rgba(251,191,36,.85))',
                'linear-gradient(135deg, rgba(255,255,255,.98), rgba(219,234,254,.85))'
            ];
            const count = 26;
            for (let i = 0; i < count; i++) {
                const p = document.createElement('div');
                p.className = 'burst-particle';
                const size = Math.random() * 8 + 4;
                p.style.cssText = 'width:' + size + 'px;height:' + size + 'px;left:50%;bottom:6%;background:' + colors[i % colors.length];
                viewport.appendChild(p);

                const angle = (Math.PI / count) * i + (Math.random() * 0.4 - 0.2);
                const dist = Math.random() * 240 + 100;
                gsap.to(p, {
                    x: Math.cos(angle) * dist * (Math.random() > 0.5 ? 1 : -1),
                    y: -Math.sin(angle) * dist - 60,
                    opacity: 0,
                    scale: Math.random() * 1.6 + 0.5,
                    duration: Math.random() * 0.9 + 0.7,
                    ease: 'power3.out',
                    onComplete: () => p.remove()
                });
            }
        }

        // --- Animasi masuk (idle CSS tetap jalan karena beda elemen) ---
        window.triggerBurst = function () {
            const hero = ['.hero-headline', '.hero-subtitle', '.hero-actions'];
            const stageEls = ['#stage-hub', '[data-burst="pod"]', '[data-fx="ring"]'];

            if (reduced) {
                gsap.set(hero.concat(stageEls), { clearProps: 'all' });
                return;
            }

            gsap.killTweensOf(hero.concat(stageEls));

            const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

            tl.fromTo('.hero-headline',  { y: 34, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7 }, 0.25)
              .fromTo('.hero-subtitle',  { y: 20, opacity: 0 }, { y: 0, opacity: 1, duration: 0.5 }, '-=0.35')
              .fromTo('.hero-actions',   { y: 16, opacity: 0 }, { y: 0, opacity: 1, duration: 0.45 }, '-=0.2');

            tl.fromTo('[data-fx="ring"]', { scale: 0.6 },
                      { scale: 1, duration: 0.9, stagger: 0.12, ease: 'power2.out' }, 0.2);

            tl.fromTo('#stage-hub', { scale: 0.8, y: 34 },
                      { scale: 1, y: 0, duration: 0.9, ease: 'back.out(1.6)' }, 0.3);

            tl.call(createBurstParticles, null, 0.55);

            tl.fromTo('[data-burst="pod"]', { scale: 0.2 },
                      { scale: 1, duration: 0.8, stagger: 0.08, ease: 'back.out(2)' }, 0.6);

            tl.set(hero, { clearProps: 'transform,opacity' });
            tl.set(stageEls, { clearProps: 'transform' });
        };

        window.triggerBurst();
    });
    </script>

</body>
</html>