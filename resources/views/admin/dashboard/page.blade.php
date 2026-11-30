@extends('layouts/admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', '')

@section('content')

<div class="space-y-8">

    {{-- ============================================================
         1. RINGKASAN METRIK
    ============================================================ --}}

    <div class="relative overflow-hidden rounded-3xl 
                    shadow-[7px_7px_14px_var(--color-slate-400),-7px_-7px_14px_var(--color-white)]">

        <div class="absolute inset-x-0 top-0 h-1"></div>

        <div class="grid grid-cols-1 divide-y divide-slate-300
                    sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">

            {{-- Total Peserta --}}
            <div class="flex items-start justify-between gap-3 p-6 bg-white">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-slate-500">
                        Total Peserta
                    </p>

                    <h3 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">
                        {{ $totalStudents }}
                    </h3>

                    <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                        <span class="font-bold text-sky-700">
                            {{ $totalPrakerin }} SMK
                        </span>

                        <span class="text-slate-400">&bull;</span>

                        <span class="font-bold text-indigo-700">
                            {{ $totalMagang }} Mahasiswa
                        </span>
                    </div>
                </div>

                <div class="flex h-12 w-12 shrink-0 items-center justify-center
                            rounded-2xl bg-slate-200 text-sky-700
                            shadow-[4px_4px_8px_var(--color-slate-400),-4px_-4px_8px_var(--color-white)]">
                    <i data-lucide="users" class="h-5 w-5"></i>
                </div>
            </div>

            {{-- Sedang Aktif --}}
            <div class="flex items-start justify-between gap-3 p-6">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-slate-500">
                        Sedang Aktif
                    </p>

                    <h3 class="mt-3 text-4xl font-extrabold tracking-tight text-emerald-700">
                        {{ $activeStudents }}
                    </h3>

                    <p class="mt-3 flex items-center gap-2 text-xs font-medium text-emerald-700">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-500"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-600"></span>
                        </span>
                        Aktif di bidang
                    </p>
                </div>

                <div class="flex h-12 w-12 shrink-0 items-center justify-center
                            rounded-2xl bg-slate-200 text-emerald-700
                            shadow-[4px_4px_8px_var(--color-slate-400),-4px_-4px_8px_var(--color-white)]">
                    <i data-lucide="user-check" class="h-5 w-5"></i>
                </div>
            </div>

            {{-- Selesai PKL --}}
            <div class="flex items-start justify-between gap-3 p-6 bg-white">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-slate-500">
                        Selesai PKL
                    </p>

                    <h3 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-800">
                        {{ $completedStudents }}
                    </h3>

                    <p class="mt-3 text-xs font-medium text-slate-500">
                        Durasi tuntas
                    </p>
                </div>

                <div class="flex h-12 w-12 shrink-0 items-center justify-center
                            rounded-2xl bg-slate-200 text-slate-700
                            shadow-[4px_4px_8px_var(--color-slate-400),-4px_-4px_8px_var(--color-white)]">
                    <i data-lucide="graduation-cap" class="h-5 w-5"></i>
                </div>
            </div>

            {{-- Rata-rata Nilai --}}
            <div class="flex items-start justify-between gap-3 bg-slate-300/40 p-6">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-slate-500">
                        Rata-rata Nilai
                    </p>

                    <h3 class="mt-3 text-4xl font-extrabold tracking-tight text-amber-700">
                        {{ $overallAvg }}
                    </h3>

                    <p class="mt-3 text-xs font-medium text-slate-500">
                        {{ $totalAssessed }} peserta dinilai
                    </p>
                </div>

                <div class="flex h-12 w-12 shrink-0 items-center justify-center
                            rounded-2xl bg-slate-200 text-amber-700
                            shadow-[4px_4px_8px_var(--color-slate-400),-4px_-4px_8px_var(--color-white)]">
                    <i data-lucide="award" class="h-5 w-5"></i>
                </div>
            </div>

        </div>
    </div>


    {{-- ============================================================
         2. DISTRIBUSI BIDANG PENEMPATAN
    ============================================================ --}}

    <div class="space-y-4">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl
                            bg-slate-200 text-blue-700
                            shadow-[4px_4px_8px_var(--color-slate-400),-4px_-4px_8px_var(--color-white)]">
                    <i data-lucide="layout-grid" class="h-4 w-4"></i>
                </div>

                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-slate-900">
                        Distribusi Bidang Penempatan
                    </h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Ringkasan peserta berdasarkan bidang
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.students.create') }}"
               class="inline-flex min-h-10 items-center gap-2 rounded-xl bg-slate-200
                      px-4 py-2 text-xs font-bold text-sky-800
                      shadow-[4px_4px_8px_var(--color-slate-400),-4px_-4px_8px_var(--color-white)]
                      transition-all duration-200
                      hover:text-blue-700 hover:shadow-inner
                      active:scale-[0.98]
                      focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">

                <i data-lucide="plus" class="h-4 w-4"></i>
                Tambah Peserta
            </a>
        </div>

        <div class="overflow-hidden rounded-3xl bg-slate-200
                    shadow-[7px_7px_14px_var(--color-slate-400),-7px_-7px_14px_var(--color-white)]">

            <div class="grid grid-cols-1 divide-y divide-slate-300
                        sm:grid-cols-2 sm:divide-y-0 sm:divide-x
                        lg:grid-cols-4">

                @foreach ($departments as $dept)

                    <article class="group relative min-w-0 p-6 transition-all duration-300
                                    hover:shadow-inner">

                        <div class="absolute inset-x-6 top-0 h-0.5 origin-left
                                    scale-x-0 rounded-full bg-blue-600
                                    transition-transform duration-300
                                    group-hover:scale-x-100"></div>

                        <div class="flex items-center justify-between gap-2">

                            <span class="inline-flex items-center rounded-lg bg-slate-200
                                         px-3 py-1.5 text-[10px] font-extrabold
                                         uppercase tracking-widest text-slate-700
                                         shadow-[3px_3px_6px_var(--color-slate-400),-3px_-3px_6px_var(--color-white)]">
                                {{ $dept->code }}
                            </span>

                            <span class="text-xs font-medium text-slate-500">
                                <strong class="text-base font-extrabold text-slate-900">
                                    {{ $dept->students_count }}
                                </strong>
                                Total
                            </span>
                        </div>

                        <h3 class="mt-5 text-sm font-extrabold leading-snug text-slate-900">
                            {{ $dept->name }}
                        </h3>

                        <div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-2">

                            <span class="flex items-center gap-2 text-xs font-bold text-emerald-700">
                                <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                                {{ $dept->active_count }} Aktif
                            </span>

                            <span class="flex items-center gap-2 text-xs font-medium text-slate-500">
                                <span class="h-2 w-2 rounded-full bg-slate-500"></span>
                                {{ $dept->completed_count }} Selesai
                            </span>

                        </div>
                    </article>

                @endforeach

            </div>
        </div>
    </div>


    {{-- ============================================================
         3. INFORMASI BAWAH
         Perlu Perhatian + Peserta Terbaru
    ============================================================ --}}

    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-5">


        {{-- ========================================================
             3A. SELESAI DALAM 7 HARI
        ======================================================== --}}

        <div class="flex min-w-0 flex-col rounded-3xl bg-slate-200 p-6
                    shadow-[7px_7px_14px_var(--color-slate-400),-7px_-7px_14px_var(--color-white)]
                    lg:col-span-2">

            {{-- Header --}}
            <div class="mb-6 flex items-center gap-3">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center
                            rounded-2xl bg-slate-200 text-amber-700
                            shadow-[4px_4px_8px_var(--color-slate-400),-4px_-4px_8px_var(--color-white)]">
                    <i data-lucide="clock" class="h-5 w-5"></i>
                </div>

                <div class="min-w-0">
                    <h2 class="text-sm font-extrabold text-slate-900">
                        Selesai Dalam 7 Hari
                    </h2>

                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                        Masa durasi PKL/Magang segera tuntas
                    </p>
                </div>
            </div>


            {{-- Empty State --}}
            @if ($endingSoon->isEmpty())

                <div class="flex flex-1 flex-col items-center justify-center
                            rounded-2xl bg-slate-200 px-5 py-10 text-center
                            shadow-inner">

                    <div class="mb-3 flex h-14 w-14 items-center justify-center
                                rounded-2xl bg-slate-200 text-emerald-700
                                shadow-[4px_4px_8px_var(--color-slate-400),-4px_-4px_8px_var(--color-white)]">
                        <i data-lucide="check-circle" class="h-7 w-7"></i>
                    </div>

                    <p class="max-w-xs text-xs font-semibold leading-relaxed text-slate-600">
                        Tidak ada peserta yang selesai dalam 7 hari ke depan.
                    </p>
                </div>

            @else

                {{-- Timeline --}}
                <div class="relative max-h-96 flex-1 overflow-y-auto pr-1">

                    <div class="absolute bottom-3 left-[5px] top-3 w-px bg-amber-400"></div>

                    <ul class="space-y-3">

                        @foreach ($endingSoon as $item)

                            <li class="relative pl-6">

                                <span class="absolute left-0 top-5 h-[11px] w-[11px]
                                             rounded-full bg-slate-200
                                             shadow-[2px_2px_4px_var(--color-slate-400),-2px_-2px_4px_var(--color-white)]
                                             ring-2 ring-amber-600">
                                </span>

                                <div class="flex items-center justify-between gap-3
                                            rounded-2xl bg-slate-200 p-4
                                            shadow-[4px_4px_8px_var(--color-slate-400),-4px_-4px_8px_var(--color-white)]
                                            transition-all duration-200
                                            hover:shadow-inner">

                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-xs font-extrabold text-slate-900">
                                            {{ $item->name }}
                                        </p>

                                        <p class="mt-1 truncate text-[11px] text-slate-500">
                                            {{ $item->institution ?? '-' }}
                                        </p>

                                        <p class="mt-2 text-[10px] font-bold text-amber-700">
                                            Selesai: {{ $item->end_date->format('d M Y') }}
                                        </p>
                                    </div>

                                    <a href="{{ route('admin.students.show', $item->id) }}"
                                       aria-label="Lihat detail {{ $item->name }}"
                                       class="flex h-9 w-9 shrink-0 items-center justify-center
                                              rounded-xl bg-slate-200 text-slate-600
                                              shadow-[3px_3px_6px_var(--color-slate-400),-3px_-3px_6px_var(--color-white)]
                                              transition-all duration-200
                                              hover:text-blue-700 hover:shadow-inner
                                              active:scale-95
                                              focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">

                                        <i data-lucide="chevron-right" class="h-4 w-4"></i>
                                    </a>

                                </div>
                            </li>

                        @endforeach

                    </ul>
                </div>

            @endif
        </div>


        {{-- ========================================================
             3B. PESERTA TERBARU
        ======================================================== --}}

        <div class="min-w-0 overflow-hidden rounded-3xl bg-slate-200
                    shadow-[7px_7px_14px_var(--color-slate-400),-7px_-7px_14px_var(--color-white)]
                    lg:col-span-3">

            {{-- Header --}}
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-300 p-6">

                <div class="flex min-w-0 items-center gap-3">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center
                                rounded-2xl bg-slate-200 text-sky-700
                                shadow-[4px_4px_8px_var(--color-slate-400),-4px_-4px_8px_var(--color-white)]">
                        <i data-lucide="user-plus" class="h-5 w-5"></i>
                    </div>

                    <div class="min-w-0">
                        <h2 class="text-sm font-extrabold text-slate-900">
                            Peserta Terbaru
                        </h2>

                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                            Prakerin & Mahasiswa yang baru didaftarkan
                        </p>
                    </div>
                </div>

                <a href="{{ route('admin.students.index') }}"
                   class="group inline-flex min-h-10 shrink-0 items-center gap-2
                          rounded-xl bg-slate-200 px-3 py-2
                          text-xs font-bold text-sky-800
                          shadow-[3px_3px_6px_var(--color-slate-400),-3px_-3px_6px_var(--color-white)]
                          transition-all duration-200
                          hover:text-blue-700 hover:shadow-inner
                          active:scale-[0.98]
                          focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">

                    Lihat Semua

                    <i data-lucide="arrow-right"
                       class="h-3.5 w-3.5 transition-transform duration-200
                              group-hover:translate-x-1">
                    </i>
                </a>
            </div>


            {{-- Table --}}
            <div class="overflow-x-auto">

                <table class="w-full min-w-[650px] text-left text-xs">

                    <thead>
                        <tr class="text-[10px] font-extrabold uppercase
                                   tracking-widest text-slate-500">

                            <th class="px-6 py-4">
                                Peserta
                            </th>

                            <th class="px-3 py-4">
                                Tipe
                            </th>

                            <th class="px-3 py-4">
                                Bidang
                            </th>

                            <th class="px-3 py-4">
                                Status
                            </th>

                            <th class="px-6 py-4 text-right">
                                Aksi
                            </th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-300">

                        @forelse ($recentStudents as $student)

                            <tr class="transition-colors duration-200 hover:bg-slate-300/50">

                                {{-- Peserta --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">

                                        <img src="{{ $student->photo_url }}"
                                             alt="{{ $student->name }}"
                                             class="h-10 w-10 shrink-0 rounded-full
                                                    object-cover ring-2 ring-slate-200
                                                    shadow-[3px_3px_6px_var(--color-slate-400),-3px_-3px_6px_var(--color-white)]">

                                        <div class="min-w-0">
                                            <a href="{{ route('admin.students.show', $student->id) }}"
                                               class="block truncate font-extrabold text-slate-900
                                                      transition-colors hover:text-blue-700">
                                                {{ $student->name }}
                                            </a>

                                            <p class="mt-1 max-w-40 truncate text-[11px] text-slate-500">
                                                {{ $student->institution ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>


                                {{-- Tipe --}}
                                <td class="px-3 py-4">
                                    <span class="inline-flex whitespace-nowrap rounded-lg
                                                 bg-slate-200 px-2.5 py-1
                                                 text-[10px] font-bold
                                                 shadow-[2px_2px_4px_var(--color-slate-400),-2px_-2px_4px_var(--color-white)]
                                                 {{ $student->type === 'magang' ? 'text-indigo-700' : 'text-sky-700' }}">
                                        {{ $student->type_label }}
                                    </span>
                                </td>


                                {{-- Bidang --}}
                                <td class="px-3 py-4 font-semibold text-slate-600">
                                    {{ $student->department?->name ?? '-' }}
                                </td>


                                {{-- Status --}}
                                <td class="px-3 py-4">
                                    @include('components.admin.badge-status', ['status' => $student->status])
                                </td>


                                {{-- Aksi --}}
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.students.show', $student->id) }}"
                                       class="inline-flex min-h-9 items-center justify-center
                                              rounded-xl bg-slate-200 px-4 py-2
                                              text-[11px] font-bold text-slate-700
                                              shadow-[3px_3px_6px_var(--color-slate-400),-3px_-3px_6px_var(--color-white)]
                                              transition-all duration-200
                                              hover:text-blue-700 hover:shadow-inner
                                              active:scale-[0.98]
                                              focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">

                                    <div class="mx-auto flex max-w-xs flex-col items-center">

                                        <div class="mb-3 flex h-14 w-14 items-center justify-center
                                                    rounded-2xl bg-slate-200 text-slate-500
                                                    shadow-[4px_4px_8px_var(--color-slate-400),-4px_-4px_8px_var(--color-white)]">
                                            <i data-lucide="users" class="h-6 w-6"></i>
                                        </div>

                                        <p class="text-xs font-semibold text-slate-600">
                                            Belum ada data peserta.
                                        </p>

                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        </div>

</div>

@endsection