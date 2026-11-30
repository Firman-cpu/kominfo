@php
    $org = [
        'name'    => 'Dinas Komunikasi dan Informatika',
        'region'  => 'Kabupaten Pacitan',
        'address' => 'Jl. Jaksa Agung Suprapto No.8, Pacitan, Kec. Pacitan, Kabupaten Pacitan, Jawa Timur 63511',
        'phone'   => '(0357) 882114',
        'email'   => 'diskominfo@pacitankab.go.id',
        'website' => 'https://kominfo.pacitankab.go.id',
        'days'    => 'Senin – Jumat',
        'hours'   => '07.30 – 16.00 WIB',
    ];

    $mapQuery = $org['name'] . ' ' . $org['region'] . ', Jl. Jaksa Agung Suprapto, Pacitan';
    $mapEmbed = 'https://www.google.com/maps?q=' . urlencode($mapQuery) . '&hl=id&z=16&output=embed';
    $mapOpen  = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapQuery);

    $faqs = [
        [
            'q' => 'Apa itu program PRAKERIN & Magang di Diskominfo Pacitan?',
            'a' => 'Program pendidikan dan pelatihan terapan yang menempatkan siswa SMK dan mahasiswa perguruan tinggi di lingkungan kedinasan untuk memperoleh pengalaman kerja industri nyata di bidang TIK, komunikasi, statistik, dan administrasi.',
        ],
        [
            'q' => 'Bagaimana prosedur pendaftaran untuk sekolah/kampus?',
            'a' => 'Pihak sekolah atau fakultas mengirimkan surat permohonan resmi yang ditujukan kepada Kepala Dinas Komunikasi dan Informatika Kabupaten Pacitan, melampirkan usulan nama dan jurusan peserta.',
        ],
        [
            'q' => 'Berapa durasi pelaksanaan magang?',
            'a' => 'Durasi umumnya berlangsung antara 3 sampai 6 bulan, disesuaikan dengan kalender akademik dan ketentuan kurikulum masing-masing institusi pendidikan pengirim.',
        ],
        [
            'q' => 'Apakah peserta mendapatkan bimbingan teknis?',
            'a' => 'Ya, setiap peserta didampingi secara langsung oleh mentor ASN praktisi profesional di bidang penempatan masing-masing (TI/Aptika, Statistik, IKP, atau Sekretariat).',
        ],
        [
            'q' => 'Apakah peserta memperoleh sertifikat resmi?',
            'a' => 'Ya, peserta yang menyelesaikan periode magang dengan tuntas akan menerima sertifikat resmi dan transkrip nilai performa bertanda tangan pejabat kedinasan.',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Profil resmi Dinas Komunikasi dan Informatika Kabupaten Pacitan — Penyelenggara Program PRAKERIN & Magang.">
    <meta name="theme-color" content="#ebf0f7">

    <title>Profile — DISKOMINFO Kabupaten Pacitan</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body
    class="min-h-screen overflow-x-hidden bg-[#ebf0f7] text-slate-800 antialiased selection:bg-[#3b52f6] selection:text-white"
    x-data="{ activeFaq: 0 }"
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
                        <span class="text-sm font-extrabold tracking-tight text-slate-900 sm:text-base">DISKOMINFO</span>
                        <span class="rounded-full bg-teal-500/10 px-2 py-0.5 text-[9px] font-bold text-teal-600">PROFIL</span>
                    </div>
                    <p class="text-[10px] font-semibold text-slate-500">Kabupaten Pacitan</p>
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
                    href="{{ route('analytics.index') }}"
                    class="btn-press neu-btn flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:text-[#3b52f6]"
                >
                    <i data-lucide="chart-no-axes-combined" class="h-4 w-4 text-[#3b52f6]"></i>
                    <span class="hidden sm:inline">Statistik</span>
                </a>
            </div>

        </div>
    </header>


    <main class="relative mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 space-y-10">

        {{-- ============================================================
             2. HERO PROFIL INSTANSI (NEUMORPHIC HERO)
        ============================================================ --}}
        <section class="neu-card p-6 sm:p-10">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full neu-inset-sm px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-teal-700">
                        <i data-lucide="building-2" class="h-3.5 w-3.5 text-teal-600"></i>
                        <span>Organisasi Perangkat Daerah</span>
                    </div>

                    <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl lg:text-5xl">
                        Dinas Komunikasi & Informatika
                    </h1>
                    <p class="text-sm font-extrabold uppercase tracking-wider text-teal-700 mt-1">
                        Pemerintah Kabupaten Pacitan
                    </p>

                    <p class="mt-4 text-xs font-medium leading-relaxed text-slate-600 sm:text-sm">
                        Instansi pembina penyelenggaraan teknologi informasi, Sistem Pemerintahan Berbasis Elektronik (SPBE), pengelolaan informasi dan komunikasi publik, serta kompilasi data statistik sektoral daerah.
                    </p>

                    {{-- Quick Badges --}}
                    <div class="mt-6 flex flex-wrap items-center gap-2 text-xs">
                        <span class="flex items-center gap-1.5 rounded-xl neu-inset-sm px-3 py-1.5 font-bold text-slate-700">
                            <i data-lucide="map-pin" class="h-3.5 w-3.5 text-teal-600"></i>
                            <span>Pacitan, Jawa Timur</span>
                        </span>
                        <span class="flex items-center gap-1.5 rounded-xl neu-inset-sm px-3 py-1.5 font-bold text-slate-700">
                            <i data-lucide="clock" class="h-3.5 w-3.5 text-[#3b52f6]"></i>
                            <span>{{ $org['days'] }} ({{ $org['hours'] }})</span>
                        </span>
                        <span class="flex items-center gap-1.5 rounded-xl neu-inset-sm px-3 py-1.5 font-bold text-slate-700">
                            <i data-lucide="phone" class="h-3.5 w-3.5 text-emerald-600"></i>
                            <span>{{ $org['phone'] }}</span>
                        </span>
                    </div>
                </div>

                {{-- Visual Emblem Hub --}}
                <div class="flex shrink-0 items-center justify-center">
                    <div class="h-36 w-36 rounded-3xl neu-card-elevated flex items-center justify-center p-6">
                        <img src="{{ asset('image/logo.png') }}" alt="Logo Pacitan" class="h-24 w-24 object-contain">
                    </div>
                </div>
            </div>
        </section>


        {{-- ============================================================
             3. VISI, MISI & NILAI KERJA (BENTO NEUMORPHIC)
        ============================================================ --}}
        <section class="grid grid-cols-1 gap-6 md:grid-cols-2">

            {{-- Visi & Misi --}}
            <div class="neu-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 border-b border-slate-200/60 pb-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl neu-inset text-teal-600">
                            <i data-lucide="compass" class="h-4 w-4"></i>
                        </span>
                        <h2 class="text-base font-extrabold text-slate-900">Visi & Mandat Instansi</h2>
                    </div>

                    <div class="mt-4 rounded-2xl neu-inset p-4">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-teal-700">Visi Utama:</span>
                        <p class="mt-1 text-xs font-semibold leading-relaxed text-slate-800">
                            "Mewujudkan tata kelola pemerintahan digital yang terpadu, transparan, dan berdaya saing menuju Pacitan Bahagia dan Sejahtera."
                        </p>
                    </div>

                    <div class="mt-4 space-y-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pilar Misi:</span>
                        <div class="flex items-start gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-teal-600"></i>
                            <span>Penyediaan infrastruktur teknologi informasi & komunikasi terintegrasi.</span>
                        </div>
                        <div class="flex items-start gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-teal-600"></i>
                            <span>Keterbukaan informasi publik dan peningkatan literasi digital daerah.</span>
                        </div>
                        <div class="flex items-start gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-teal-600"></i>
                            <span>Penguatan Satu Data Indonesia & keamanan siber (CSIRT).</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 border-t border-slate-200/60 pt-3 text-[11px] font-medium text-slate-400">
                    Amanat Peraturan Bupati Pacitan tentang Tugas dan Fungsi Diskominfo.
                </div>
            </div>

            {{-- 4 Nilai Utama Pembinaan --}}
            <div class="neu-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 border-b border-slate-200/60 pb-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl neu-inset text-[#3b52f6]">
                            <i data-lucide="shield-check" class="h-4 w-4"></i>
                        </span>
                        <h2 class="text-base font-extrabold text-slate-900">4 Pilar Pembinaan Siswa & Mahasiswa</h2>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-2xl neu-inset p-3.5">
                            <span class="text-xs font-black text-slate-900">Integritas Data</span>
                            <p class="mt-1 text-[11px] text-slate-500">Perlindungan privasi, etika birokrasi, dan kepatuhan hukum TIK.</p>
                        </div>

                        <div class="rounded-2xl neu-inset p-3.5">
                            <span class="text-xs font-black text-[#3b52f6]">Inovasi Praktis</span>
                            <p class="mt-1 text-[11px] text-slate-500">Pengembangan aplikasi dan multimedia yang aplikatif bagi masyarakat.</p>
                        </div>

                        <div class="rounded-2xl neu-inset p-3.5">
                            <span class="text-xs font-black text-teal-600">Sinergi Terbuka</span>
                            <p class="mt-1 text-[11px] text-slate-500">Kemitraan erat dengan SMK dan perguruan tinggi vokasi.</p>
                        </div>

                        <div class="rounded-2xl neu-inset p-3.5">
                            <span class="text-xs font-black text-amber-600">Standar Mutu</span>
                            <p class="mt-1 text-[11px] text-slate-500">Penyelesaian proyek nyata dengan standar evaluasi profesional.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 border-t border-slate-200/60 pt-3 text-[11px] font-medium text-slate-400">
                    Disupervisi langsung oleh pejabat struktural dan fungsional Diskominfo.
                </div>
            </div>

        </section>


        {{-- ============================================================
             4. PETA LOKASI & LINGKUNGAN KERJA (NEUMORPHIC WELL)
        ============================================================ --}}
        <section class="neu-card p-6 sm:p-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center border-b border-slate-200/60 pb-4">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Lokasi Gedung & Wilayah Kerja</h2>
                    <p class="text-xs text-slate-500">{{ $org['address'] }}</p>
                </div>

                <a
                    href="{{ $mapOpen }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-press neu-btn inline-flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-bold text-slate-800 transition"
                >
                    <i data-lucide="external-link" class="h-3.5 w-3.5 text-[#3b52f6]"></i>
                    <span>Buka Navigasi Maps</span>
                </a>
            </div>

            {{-- Google Maps Embed dalam Neumorphic Inset --}}
            <div class="mt-6 h-72 sm:h-80 w-full overflow-hidden rounded-2xl neu-inset p-2">
                <iframe
                    title="Peta Lokasi Diskominfo Pacitan"
                    src="{{ $mapEmbed }}"
                    class="h-full w-full rounded-xl border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </section>


        {{-- ============================================================
             5. FAQ SEPUTAR PRAKERIN & MAGANG
        ============================================================ --}}
        <section class="neu-card p-6 sm:p-8">
            <div class="flex items-center gap-2 border-b border-slate-200/60 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl neu-inset text-amber-500">
                    <i data-lucide="help-circle" class="h-4 w-4"></i>
                </span>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Pertanyaan yang Sering Diajukan (FAQ)</h2>
                    <p class="text-xs text-slate-500">Panduan umum pelaksanaan praktik kerja lapangan di Diskominfo</p>
                </div>
            </div>

            <div class="mt-6 space-y-3">
                @foreach ($faqs as $idx => $faq)
                    <div class="rounded-2xl neu-inset p-4">
                        <button
                            type="button"
                            @click="activeFaq = activeFaq === {{ $idx }} ? null : {{ $idx }}"
                            class="flex w-full items-center justify-between text-left text-xs sm:text-sm font-extrabold text-slate-900"
                        >
                            <span>{{ $faq['q'] }}</span>
                            <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 transition-transform" :class="activeFaq === {{ $idx }} ? 'rotate-180 text-[#3b52f6]' : 'text-slate-400'"></i>
                        </button>
                        <div x-show="activeFaq === {{ $idx }}" x-cloak class="mt-2 text-xs font-medium leading-relaxed text-slate-600">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

    </main>


    {{-- ============================================================
         6. FOOTER NEUMORPHIC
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
                    <a href="{{ route('analytics.index') }}" class="hover:text-[#3b52f6]">Halaman Statistik</a>
                </div>
            </div>
        </div>
    </footer>


    {{-- Lucide Init --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons({ attrs: { 'stroke-width': 1.8 } });
        }
    });
    </script>

</body>
</html>
