<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Dosen;
use App\Models\Schedule;
use App\Models\Announcement;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Dosens
        $d1 = Dosen::create([
            'nip' => '198001012005011001',
            'nama' => 'Dr. Ahmad Fauzi, M.T.',
            'email' => 'ahmad.fauzi@unsil.ac.id',
            'spesialisasi' => 'Kecerdasan Buatan'
        ]);

        $d2 = Dosen::create([
            'nip' => '198505122010121002',
            'nama' => 'Budi Setiawan, S.Kom., M.Cs.',
            'email' => 'budi.setiawan@unsil.ac.id',
            'spesialisasi' => 'Pengembangan Web'
        ]);

        // Courses
        $c1 = Course::create([
            'code' => 'IF101',
            'name' => 'Algoritma dan Pemrograman',
            'credits' => 4,
            'semester' => 1,
            'department' => 'Teknik Informatika'
        ]);

        $c2 = Course::create([
            'code' => 'IF102',
            'name' => 'Struktur Data',
            'credits' => 3,
            'semester' => 2,
            'department' => 'Teknik Informatika'
        ]);

        $c3 = Course::create([
            'code' => 'IF103',
            'name' => 'Pemrograman Berorientasi Objek',
            'credits' => 3,
            'semester' => 3,
            'department' => 'Teknik Informatika'
        ]);

        $c4 = Course::create([
            'code' => 'SI101',
            'name' => 'Pengantar Sistem Informasi',
            'credits' => 3,
            'semester' => 1,
            'department' => 'Sistem Informasi'
        ]);

        $c5 = Course::create([
            'code' => 'SI102',
            'name' => 'Analisis Proses Bisnis',
            'credits' => 3,
            'semester' => 2,
            'department' => 'Sistem Informasi'
        ]);

        $c6 = Course::create([
            'code' => 'TE101',
            'name' => 'Rangkaian Listrik',
            'credits' => 4,
            'semester' => 1,
            'department' => 'Teknik Elektro'
        ]);

        // Schedules
        Schedule::create([
            'course_id' => $c1->id,
            'dosen_id' => $d1->id,
            'day' => 'Senin',
            'start_time' => '08:00',
            'end_time' => '10:30',
            'room' => 'Lab Komputer 1'
        ]);

        Schedule::create([
            'course_id' => $c2->id,
            'dosen_id' => $d2->id,
            'day' => 'Selasa',
            'start_time' => '13:00',
            'end_time' => '15:30',
            'room' => 'Ruang Teori 5'
        ]);

        // Announcements
        Announcement::create([
            'title' => 'Jadwal UTS Genap 2025/2026',
            'content' => 'Pelaksanaan UTS akan dimulai pada tanggal 23 Maret 2026. Persiapkan diri Anda dengan baik.',
            'type' => 'Penting'
        ]);

        Announcement::create([
            'title' => 'Pendaftaran Beasiswa PPA',
            'content' => 'Pendaftaran beasiswa PPA tahun 2026 telah dibuka untuk mahasiswa berprestasi.',
            'type' => 'Akademik'
        ]);
    }
}
