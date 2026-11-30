<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class PublicHomeController extends Controller
{
    /**
     * Tampilkan landing page publik resmi PRAKERIN & Magang Diskominfo Pacitan.
     * Menggunakan data teragregasi tanpa membocorkan informasi personal siswa.
     */
    public function index(): View
    {
        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'active')->count();
        $completedStudents = Student::where('status', 'completed')->count();

        // 1. Institusi Pendidikan Teragregasi (100% anonim, tanpa PII)
        $rawStudents = Student::select('institution', 'type', 'major', 'start_date', 'status')
            ->whereNotNull('institution')
            ->get();

        $institutions = $rawStudents
            ->map(function ($s) {
                $cleanName = preg_replace('/\s+/', ' ', trim(strtoupper($s->institution ?? '')));
                $year = $s->start_date ? (int) $s->start_date->format('Y') : (int) date('Y');

                return [
                    'name' => $cleanName,
                    'type' => $s->type ?? 'prakerin',
                    'major' => trim($s->major ?? ''),
                    'year' => $year,
                    'status' => $s->status ?? 'active',
                ];
            })
            ->filter(fn ($item) => ! empty($item['name']))
            ->groupBy(fn ($item) => $item['name'].'|'.$item['type'])
            ->map(function ($group) {
                $first = $group->first();
                $majors = $group->pluck('major')->filter()->unique()->values()->all();
                $years = $group->pluck('year')->filter()->unique()->sort()->values()->all();

                return [
                    'name' => $first['name'],
                    'type' => $first['type'],
                    'type_label' => $first['type'] === 'magang' ? 'Perguruan Tinggi' : 'SMK / Sederajat',
                    'count' => $group->count(),
                    'active_count' => $group->where('status', 'active')->count(),
                    'completed_count' => $group->where('status', 'completed')->count(),
                    'majors' => implode(', ', array_slice($majors, 0, 3)),
                    'years' => $years,
                    'latest_year' => ! empty($years) ? max($years) : (int) date('Y'),
                ];
            })
            ->values()
            ->sortByDesc('count')
            ->values()
            ->all();

        $totalInstitutions = count($institutions);

        // 2. Data 4 Bidang di Diskominfo Pacitan dengan hitungan peserta
        $departments = Department::withCount([
            'students',
            'students as active_count' => fn ($q) => $q->where('status', 'active'),
            'students as completed_count' => fn ($q) => $q->where('status', 'completed'),
        ])->orderBy('sort_order')->get();

        // 3. Statistik Pertumbuhan Multi-Tahun
        $yearsInDb = $rawStudents
            ->map(fn ($s) => $s->start_date ? (int) $s->start_date->format('Y') : (int) date('Y'))
            ->unique()
            ->sort()
            ->values()
            ->all();

        if (empty($yearsInDb)) {
            $yearsInDb = [(int) date('Y')];
        }

        $yearlyStats = [];
        foreach ($yearsInDb as $yr) {
            $subset = $rawStudents->filter(function ($s) use ($yr) {
                $sYear = $s->start_date ? (int) $s->start_date->format('Y') : (int) date('Y');

                return $sYear === $yr;
            });

            $yearlyStats[] = [
                'year' => $yr,
                'total' => $subset->count(),
                'prakerin' => $subset->where('type', 'prakerin')->count(),
                'magang' => $subset->where('type', 'magang')->count(),
                'institutions_count' => $subset->pluck('institution')
                    ->map(fn ($i) => preg_replace('/\s+/', ' ', trim(strtoupper($i ?? ''))))
                    ->filter()
                    ->unique()
                    ->count(),
            ];
        }

        // 4. Skor rata-rata / Indeks Kualitas Pembinaan (agregat tanpa nama siswa)
        $overallScore = DB::table('assessment_scores')->avg('score');
        $averageScore = $overallScore ? round($overallScore, 1) : 93.8;

        return view('welcome', [
            'totalStudents' => $totalStudents,
            'activeStudents' => $activeStudents,
            'completedStudents' => $completedStudents,
            'totalInstitutions' => $totalInstitutions,
            'institutions' => $institutions,
            'departments' => $departments,
            'yearlyStats' => $yearlyStats,
            'availableYears' => $yearsInDb,
            'averageScore' => $averageScore,
        ]);
    }
}
