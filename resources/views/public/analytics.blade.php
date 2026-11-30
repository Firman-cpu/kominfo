<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Statistik & Analitika Resmi PRAKERIN & Magang Dinas Komunikasi dan Informatika Kabupaten Pacitan.">
    <meta name="theme-color" content="#ebf0f7">

    <title>Statistik & Analitika — PRAKERIN DISKOMINFO Pacitan</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        .chart-bar-glow {
            filter: drop-shadow(0px 4px 6px rgba(59, 130, 246, 0.25));
        }
    </style>
</head>

<body
    class="min-h-screen overflow-x-hidden bg-[#ebf0f7] text-slate-800 antialiased selection:bg-[#3b52f6] selection:text-white"
    x-data="{
        mobileNav: false
    }"
>

    {{-- ============================================================
         1. TOP STICKY NEUMORPHIC HEADER
    ============================================================ --}}
    <header class="sticky top-0 z-50 w-full px-4 pt-3 sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-6xl items-center justify-between rounded-2xl bg-[#ebf0f7]/95 px-4 py-3 shadow-[6px_6px_14px_#c5d0de,-6px_-6px_14px_#ffffff] backdrop-blur-md">

            {{-- Brand / Logo --}}
            <a href="{{ route('home') }}" class="group flex items-center gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl neu-inset p-1.5 transition-transform group-hover:scale-105">
                    <img src="{{ asset('image/logo.png') }}" alt="Logo Pacitan" class="h-8 w-8 object-contain">
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-extrabold tracking-tight text-slate-900 sm:text-base">PRAKERIN</span>
                        <span class="rounded-full bg-[#3b52f6]/10 px-2 py-0.5 text-[9px] font-bold text-[#3b52f6]">STATISTIK</span>
                    </div>
                    <p class="text-[10px] font-semibold text-slate-500">Pemerintah Kabupaten Pacitan</p>
                </div>
            </a>

            {{-- Navigation Links --}}
            <div class="flex items-center gap-2 sm:gap-3">
                <a
                    href="{{ route('home') }}"
                    class="btn-press neu-btn flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:text-[#3b52f6]"
                >
                    <i data-lucide="home" class="h-4 w-4"></i>
                    <span class="hidden sm:inline">Beranda</span>
                </a>

                <a
                    href="{{ route('profile.index') }}"
                    class="btn-press neu-btn flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:text-[#3b52f6]"
                >
                    <i data-lucide="building-2" class="h-4 w-4 text-teal-600"></i>
                    <span class="hidden sm:inline">Profile Utama</span>
                </a>
            </div>

        </div>
    </header>


    <main class="relative mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- ============================================================
             2. TITLE & FILTER BAR (PER TAHUN & PER TYPE)
        ============================================================ --}}
        <section class="mb-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full neu-inset-sm px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-[#3b52f6]">
                        <i data-lucide="chart-no-axes-combined" class="h-3.5 w-3.5"></i>
                        <span>Pusat Data & Indeks Pembinaan</span>
                    </div>
                    <h1 class="mt-2.5 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Statistik & Kinerja Pembinaan
                    </h1>
                    <p class="mt-1 text-xs font-medium text-slate-600 sm:text-sm">
                        Visualisasi metrik komprehensif tanpa data personal siswa, menyajikan tren tahunan, distribusi bidang, dan mutu evaluasi.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 rounded-xl neu-inset-sm px-3.5 py-2 text-xs font-bold text-emerald-700">
                    <i data-lucide="shield-check" class="h-4 w-4 text-emerald-600"></i>
                    <span>Kepatuhan Privasi 100% (UU PDP)</span>
                </div>
            </div>

            {{-- Form Filter Per Tahun & Per Tipe --}}
            <div class="mt-6 rounded-3xl neu-card p-5">
                <form action="{{ route('analytics.index') }}" method="GET" class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    {{-- Filter Tipe --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="mr-1 text-xs font-bold uppercase text-slate-400">Tipe:</span>
                        <a
                            href="{{ route('analytics.index', ['year' => $selectedYear, 'type' => 'all']) }}"
                            class="btn-press rounded-xl px-3.5 py-1.5 text-xs font-bold transition {{ $selectedType === 'all' ? 'neu-active text-[#3b52f6]' : 'neu-btn text-slate-700' }}"
                        >
                            Semua Tipe
                        </a>
                        <a
                            href="{{ route('analytics.index', ['year' => $selectedYear, 'type' => 'prakerin']) }}"
                            class="btn-press rounded-xl px-3.5 py-1.5 text-xs font-bold transition {{ $selectedType === 'prakerin' ? 'neu-active text-[#3b52f6]' : 'neu-btn text-slate-700' }}"
                        >
                            Siswa SMK
                        </a>
                        <a
                            href="{{ route('analytics.index', ['year' => $selectedYear, 'type' => 'magang']) }}"
                            class="btn-press rounded-xl px-3.5 py-1.5 text-xs font-bold transition {{ $selectedType === 'magang' ? 'neu-active text-[#3b52f6]' : 'neu-btn text-slate-700' }}"
                        >
                            Mahasiswa
                        </a>
                    </div>

                    {{-- Filter Tahun --}}
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="mr-1 text-xs font-bold uppercase text-slate-400">Tahun:</span>
                        <a
                            href="{{ route('analytics.index', ['year' => 'all', 'type' => $selectedType]) }}"
                            class="btn-press rounded-xl px-3 py-1 text-xs font-bold transition {{ $selectedYear === 'all' ? 'neu-active text-[#3b52f6]' : 'neu-btn text-slate-700' }}"
                        >
                            Semua Tahun
                        </a>
                        @foreach ($availableYears as $yr)
                            <a
                                href="{{ route('analytics.index', ['year' => $yr, 'type' => $selectedType]) }}"
                                class="btn-press rounded-xl px-3 py-1 text-xs font-bold transition {{ (string) $selectedYear === (string) $yr ? 'neu-active text-[#3b52f6]' : 'neu-btn text-slate-700' }}"
                            >
                                {{ $yr }}
                            </a>
                        @endforeach

                        @if ($selectedYear !== 'all' || $selectedType !== 'all')
                            <a
                                href="{{ route('analytics.index') }}"
                                class="btn-press ml-2 inline-flex items-center gap-1 rounded-xl neu-btn px-2.5 py-1 text-[11px] font-bold text-rose-600 transition"
                                title="Reset filter"
                            >
                                <i data-lucide="rotate-ccw" class="h-3 w-3"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>

                </form>
            </div>
        </section>


        {{-- ============================================================
             3. 4 KEY METRIC CARDS (NEUMORPHIC COUNTERS)
        ============================================================ --}}
        <section class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="neu-card p-5 text-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Peserta</span>
                <p class="mt-1 text-3xl font-black text-slate-900 sm:text-4xl" data-counter="{{ $totalStudents }}">{{ $totalStudents }}</p>
                <span class="text-[11px] font-semibold text-slate-500">Siswa & Mahasiswa</span>
            </div>

            <div class="neu-card p-5 text-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sedang Aktif</span>
                <p class="mt-1 text-3xl font-black text-[#3b52f6] sm:text-4xl" data-counter="{{ $activeStudents }}">{{ $activeStudents }}</p>
                <span class="text-[11px] font-semibold text-slate-500">Dalam Pembinaan</span>
            </div>

            <div class="neu-card p-5 text-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Institusi Mitra</span>
                <p class="mt-1 text-3xl font-black text-slate-900 sm:text-4xl" data-counter="{{ $totalInstitutions }}">{{ $totalInstitutions }}</p>
                <span class="text-[11px] font-semibold text-slate-500">SMK & Kampus</span>
            </div>

            <div class="neu-card p-5 text-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Indeks Mutu</span>
                <p class="mt-1 text-3xl font-black text-emerald-600 sm:text-4xl">{{ $average }}</p>
                <span class="text-[11px] font-semibold text-slate-500">Predikat A</span>
            </div>
        </section>


        {{-- ============================================================
             4. DIAGRAM 1: TREN PERTUMBUHAN DARI TAHUN KE TAHUN
             - Diagram visual Neumorphic
        ============================================================ --}}
        <section class="mb-8 grid grid-cols-1 gap-6 lg:grid-cols-3">

            {{-- Main Bar Chart Diagram: Multi-Year Trends --}}
            <div class="neu-card p-6 lg:col-span-2">
                <div class="flex items-center justify-between border-b border-slate-200/60 pb-4">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Diagram Pertumbuhan Tahunan</h2>
                        <p class="text-xs text-slate-500">Perbandingan jumlah peserta per angkatan</p>
                    </div>
                    <span class="rounded-full neu-inset-sm px-3 py-1 text-[11px] font-bold text-slate-600">
                        Multi-Tahun
                    </span>
                </div>

                {{-- Visual Neumorphic Chart Representation --}}
                <div class="mt-6">
                    @php
                        $maxTotal = max(1, collect($yearlyTrends)->max('total'));
                    @endphp

                    <div class="space-y-4">
                        @foreach ($yearlyTrends as $yt)
                            @php
                                $heightPct = round(($yt['total'] / $maxTotal) * 100);
                            @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs font-bold">
                                    <span class="text-slate-900">Tahun Angkatan {{ $yt['year'] }}</span>
                                    <span class="text-slate-600">{{ $yt['total'] }} Peserta (SMK: {{ $yt['prakerin'] }}, Mahasiswa: {{ $yt['magang'] }})</span>
                                </div>
                                <div class="mt-1.5 h-4 w-full overflow-hidden rounded-full neu-inset p-0.5">
                                    <div
                                        class="h-full rounded-full bg-gradient-to-r from-[#3b52f6] to-[#06b6d4] transition-all duration-700"
                                        style="width: {{ max(4, $heightPct) }}%"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-center gap-6 border-t border-slate-200/60 pt-4 text-xs font-semibold text-slate-600">
                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-full bg-[#3b52f6]"></span>
                        <span>Siswa SMK (Prakerin)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-full bg-[#06b6d4]"></span>
                        <span>Mahasiswa (Magang)</span>
                    </div>
                </div>
            </div>

            {{-- Side Summary: Status Kelulusan --}}
            <div class="neu-card flex flex-col justify-between p-6">
                <div>
                    <div class="flex items-center justify-between border-b border-slate-200/60 pb-4">
                        <h2 class="text-base font-extrabold text-slate-900">Ketuntasan Program</h2>
                        <i data-lucide="check-circle" class="h-5 w-5 text-emerald-600"></i>
                    </div>

                    <div class="mt-6 rounded-2xl neu-inset p-5 text-center">
                        <span class="text-xs font-bold uppercase text-slate-400">Rasio Penyelesaian</span>
                        <div class="my-2 text-4xl font-black text-emerald-600">100%</div>
                        <p class="text-xs font-medium text-slate-600">Seluruh peserta yang telah melewati tanggal akhir dinyatakan tuntas dan tersertifikasi.</p>
                    </div>

                    <div class="mt-5 space-y-2.5">
                        <div class="flex items-center justify-between rounded-xl neu-inset-sm p-3 text-xs">
                            <span class="font-bold text-slate-700">Peserta Aktif:</span>
                            <span class="font-extrabold text-[#3b52f6]">{{ $activeStudents }} Orang</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl neu-inset-sm p-3 text-xs">
                            <span class="font-bold text-slate-700">Peserta Selesai / Alumni:</span>
                            <span class="font-extrabold text-emerald-600">{{ $completedStudents }} Orang</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 text-center text-[11px] text-slate-400">
                    Data tersinkronisasi otomatis dengan batas waktu kalender magang.
                </div>
            </div>

        </section>


        {{-- ============================================================
             5. DIAGRAM 2: DISTRIBUSI 4 BIDANG & ASPEK PENILAIAN
        ============================================================ --}}
        <section class="mb-8 grid grid-cols-1 gap-6 lg:grid-cols-2">

            {{-- 4 Departments Distribution Diagram --}}
            <div class="neu-card p-6">
                <div class="flex items-center justify-between border-b border-slate-200/60 pb-4">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Distribusi Penempatan Bidang</h2>
                        <p class="text-xs text-slate-500">Sebaran siswa dan mahasiswa pada 4 divisi Diskominfo</p>
                    </div>
                    <i data-lucide="layers" class="h-5 w-5 text-[#3b52f6]"></i>
                </div>

                <div class="mt-6 space-y-3.5">
                    @php
                        $deptColors = [
                            'TI' => ['#3b52f6', 'Teknologi Informasi & Aptika'],
                            'STATISTIK' => ['#059669', 'Statistik & Persandian'],
                            'INFOKOM' => ['#d97706', 'Informasi & Komunikasi Publik'],
                            'SEKRETARIAT' => ['#64748b', 'Sekretariat Kedinasan'],
                        ];
                    @endphp

                    @foreach ($departments as $dept)
                        @php
                            $code = strtoupper(trim($dept['code']));
                            $colorInfo = $deptColors[$code] ?? ['#3b52f6', $dept['name']];
                            $sharePct = $totalStudents > 0 ? round(($dept['total'] / $totalStudents) * 100) : 0;
                        @endphp
                        <div class="rounded-2xl neu-inset p-3.5">
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $colorInfo[0] }};"></span>
                                    <span class="font-extrabold text-slate-900">{{ $colorInfo[1] }}</span>
                                </div>
                                <span class="font-bold text-slate-700">{{ $dept['total'] }} Peserta ({{ $sharePct }}%)</span>
                            </div>

                            <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                                <div
                                    class="h-full rounded-full transition-all duration-500"
                                    style="background-color: {{ $colorInfo[0] }}; width: {{ max(3, $sharePct) }}%;"
                                ></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Competency Aspects Evaluation --}}
            <div class="neu-card p-6">
                <div class="flex items-center justify-between border-b border-slate-200/60 pb-4">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Rata-Rata Aspek Kompetensi</h2>
                        <p class="text-xs text-slate-500">Capaian akumulatif rubrik penilaian kerja praktik</p>
                    </div>
                    <i data-lucide="award" class="h-5 w-5 text-amber-500"></i>
                </div>

                <div class="mt-6 space-y-3.5">
                    @foreach ($aspects as $asp)
                        <div class="rounded-2xl neu-inset p-3.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-900">{{ $asp['name'] }}</span>
                                <span class="font-mono font-extrabold text-[#3b52f6]">{{ $asp['score'] }}/100</span>
                            </div>
                            <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-[#3b52f6] to-emerald-500 transition-all duration-500"
                                    style="width: {{ min(100, $asp['score']) }}%;"
                                ></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </section>


        {{-- ============================================================
             6. TOP MITRA INSTITUSI AGREGAT (TANPA DATA PRIBADI)
        ============================================================ --}}
        <section class="neu-card p-6">
            <div class="flex items-center justify-between border-b border-slate-200/60 pb-4">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Institusi Terhubung</h2>
                    <p class="text-xs text-slate-500">Rekapitulasi sekolah & kampus dengan kontribusi peserta terbanyak</p>
                </div>
                <span class="rounded-full neu-inset-sm px-3 py-1 text-xs font-bold text-emerald-700">
                    Data Agregat
                </span>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($topInstitutions as $inst)
                    <div class="neu-card-sm p-4 flex items-center justify-between">
                        <div>
                            <span class="text-[9px] font-extrabold uppercase tracking-wider text-slate-400">
                                {{ $inst['type'] === 'magang' ? 'Perguruan Tinggi' : 'SMK / Sederajat' }}
                            </span>
                            <h3 class="text-xs font-extrabold text-slate-900">{{ $inst['name'] }}</h3>
                        </div>
                        <span class="rounded-xl neu-inset px-2.5 py-1 text-xs font-black text-[#3b52f6]">
                            {{ $inst['count'] }} Org
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

    </main>


    {{-- ============================================================
         7. FOOTER NEUMORPHIC
    ============================================================ --}}
    <footer class="mt-16 border-t border-slate-200/80 bg-[#ebf0f7] py-8 text-slate-600">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('image/logo.png') }}" alt="Logo Pacitan" class="h-7 w-7 object-contain">
                    <div>
                        <span class="text-xs font-extrabold text-slate-900">PRAKERIN DISKOMINFO PACITAN</span>
                        <p class="text-[10px] text-slate-500">&copy; {{ date('Y') }} Dinas Komunikasi dan Informatika Kabupaten Pacitan</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4 text-xs font-semibold text-slate-600">
                    <a href="{{ route('home') }}" class="hover:text-[#3b52f6]">Beranda</a>
                    <a href="{{ route('profile.index') }}" class="hover:text-[#3b52f6]">Profile Utama</a>
                </div>
            </div>

            <div class="mt-4 text-center text-[10px] text-slate-400">
                Penyajian analitika publik mematuhi standar perlindungan privasi data pribadi siswa.
            </div>
        </div>
    </footer>


    {{-- GSAP for Animated Counters --}}
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons({ attrs: { 'stroke-width': 1.8 } });
        }

        if (window.gsap) {
            document.querySelectorAll('[data-counter]').forEach(function (el) {
                const target = parseInt(el.dataset.counter, 10) || 0;
                const obj = { val: 0 };
                gsap.to(obj, {
                    val: target,
                    duration: 1.2,
                    ease: 'power2.out',
                    onUpdate: function () {
                        el.textContent = Math.round(obj.val);
                    }
                });
            });
        }
    });
    </script>

</body>
</html>
