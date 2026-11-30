<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_returns_ok_with_neumorphic_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('welcome');
        $response->assertViewHasAll([
            'totalStudents',
            'activeStudents',
            'completedStudents',
            'totalInstitutions',
            'institutions',
            'departments',
            'yearlyStats',
            'availableYears',
            'averageScore',
        ]);

        // Pastikan hanya landing page & sekolah serta menu dropdown statistik & profil yang hadir
        $response->assertSee('Kaderisasi Talenta Digital');
        $response->assertSee('Sekolah & Perguruan Tinggi Mitra', false);
        $response->assertSee('Halaman Statistik');
        $response->assertSee('Profile Utama');

        // Pastikan elemen kabel data terhubung hadir
        $response->assertSee('circuit-cables-svg');

        // Pastikan tombol login petugas dan navigasi lama dihilangkan
        $response->assertDontSee('Login Petugas');
        $response->assertDontSee('floating-nav');
    }

    public function test_public_home_aggregates_institutions_and_protects_student_privacy(): void
    {
        $dept = Department::where('code', 'TI')->firstOrFail();

        $secretName = 'RahasiaBudiPrakerin9988';
        $secretNis = 'NIS-RAHASIA-99881122';

        Student::create([
            'type' => 'prakerin',
            'identity_number' => $secretNis,
            'name' => $secretName,
            'major' => 'Rekayasa Perangkat Lunak',
            'institution' => 'SMKN 1 Pacitan Unggulan',
            'department_id' => $dept->id,
            'class' => 'XII RPL 1',
            'start_date' => Carbon::parse('2026-07-01'),
            'end_date' => Carbon::parse('2026-11-30'),
            'status' => 'active',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);

        // Institusi agregat harus tampil
        $response->assertSee('SMKN 1 PACITAN UNGGULAN');

        // Nama siswa rahasia dan NIS personal TIDAK BOLEH bocor di public landing page
        $response->assertDontSee($secretName);
        $response->assertDontSee($secretNis);
    }

    public function test_public_analytics_is_neumorphic_and_supports_filtering(): void
    {
        $dept = Department::where('code', 'TI')->firstOrFail();

        $secretStudent = 'SiswaRahasiaAnalitika7711';
        $secretNis = 'NIS-ANALITIKA-7711';

        Student::create([
            'type' => 'prakerin',
            'identity_number' => $secretNis,
            'name' => $secretStudent,
            'major' => 'Teknik Komputer Jaringan',
            'institution' => 'SMKN 2 Pacitan Juara',
            'department_id' => $dept->id,
            'class' => 'XI TKJ',
            'start_date' => Carbon::parse('2026-01-10'),
            'end_date' => Carbon::parse('2026-06-10'),
            'status' => 'completed',
        ]);

        // Akses analytics dengan filter query
        $response = $this->get('/analytics?year=2026&type=prakerin');

        $response->assertStatus(200);
        $response->assertSee('Statistik & Kinerja Pembinaan', false);
        $response->assertSee('Diagram Pertumbuhan Tahunan');
        $response->assertSee('Distribusi Penempatan Bidang');
        $response->assertSee('SMKN 2 PACITAN JUARA');

        // Jaminan privasi: nama siswa dan NIS tidak boleh terekspos
        $response->assertDontSee($secretStudent);
        $response->assertDontSee($secretNis);
    }

    public function test_public_profile_is_neumorphic(): void
    {
        $response = $this->get('/profile');

        $response->assertStatus(200);
        $response->assertSee('Dinas Komunikasi & Informatika', false);
        $response->assertSee('Pemerintah Kabupaten Pacitan');
        $response->assertSee('4 Pilar Pembinaan Siswa & Mahasiswa', false);
        $response->assertSee('Lokasi Gedung & Wilayah Kerja', false);
        $response->assertSee('Pertanyaan yang Sering Diajukan (FAQ)');
    }
}
