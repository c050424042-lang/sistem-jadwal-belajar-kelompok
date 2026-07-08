<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Course;
use App\Models\Group;
use App\Models\Schedule;
use App\Models\Room;
use App\Models\Attendance;
use App\Models\Notification;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 MULAI SEEDING DATA DUMMY...');
        
        // ============================================
        // 1. ADMIN (1)
        // ============================================
        User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin@jadwal.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
        $this->command->info('✅ Admin created');

        // ============================================
        // 2. DOSEN (5)
        // ============================================
        $dosenNames = [
            'Dr. Budi Santoso, M.Kom',
            'Dr. Siti Rahayu, M.Sc',
            'Dr. Ahmad Fauzi, M.Kom',
            'Dr. Dewi Lestari, M.Pd',
            'Dr. Rudi Hartono, M.Sc'
        ];
        
        $dosens = [];
        foreach ($dosenNames as $i => $name) {
            $dosen = User::create([
                'name' => $name,
                'email' => 'dosen' . ($i+1) . '@jadwal.com',
                'nidn' => 'NIDN' . str_pad($i+1, 8, '0', STR_PAD_LEFT),
                'password' => Hash::make('password123'),
                'role' => 'dosen',
                'is_dosen' => true,
                'email_verified_at' => now(),
                'phone' => '0812' . rand(10000000, 99999999),
            ]);
            $dosens[] = $dosen;
        }
        $this->command->info('✅ 5 Dosen created');

        // ============================================
        // 3. MAHASISWA (50)
        // ============================================
        $mahasiswas = [];
        $prodi = ['Informatika', 'Sistem Informasi', 'Teknik Komputer', 'Manajemen Informatika', 'Ilmu Komputer'];
        
        for ($i = 1; $i <= 50; $i++) {
            $mahasiswa = User::create([
                'name' => 'Mahasiswa ' . $i,
                'email' => 'mahasiswa' . $i . '@jadwal.com',
                'nim' => 'NIM' . str_pad($i, 8, '0', STR_PAD_LEFT),
                'password' => Hash::make('password123'),
                'role' => $i <= 15 ? 'ketua' : 'anggota',
                'email_verified_at' => now(),
                'phone' => '0812' . rand(10000000, 99999999),
                'address' => 'Jl. Kampus No. ' . rand(1, 100),
            ]);
            $mahasiswas[] = $mahasiswa;
        }
        $this->command->info('✅ 50 Mahasiswa created');

        // ============================================
        // 4. MATA KULIAH (10)
        // ============================================
        $courseData = [
            ['code' => 'MK001', 'name' => 'Pemrograman Web', 'sks' => 3, 'semester' => 5],
            ['code' => 'MK002', 'name' => 'Basis Data', 'sks' => 3, 'semester' => 4],
            ['code' => 'MK003', 'name' => 'Rekayasa Perangkat Lunak', 'sks' => 4, 'semester' => 6],
            ['code' => 'MK004', 'name' => 'Jaringan Komputer', 'sks' => 3, 'semester' => 4],
            ['code' => 'MK005', 'name' => 'Kecerdasan Buatan', 'sks' => 3, 'semester' => 7],
            ['code' => 'MK006', 'name' => 'Sistem Operasi', 'sks' => 3, 'semester' => 4],
            ['code' => 'MK007', 'name' => 'Algoritma & Struktur Data', 'sks' => 4, 'semester' => 3],
            ['code' => 'MK008', 'name' => 'Pemrograman Mobile', 'sks' => 3, 'semester' => 6],
            ['code' => 'MK009', 'name' => 'Keamanan Informasi', 'sks' => 3, 'semester' => 7],
            ['code' => 'MK010', 'name' => 'Cloud Computing', 'sks' => 3, 'semester' => 8],
        ];

        $courses = [];
        foreach ($courseData as $c) {
            $course = Course::create([
                'code' => $c['code'],
                'name' => $c['name'],
                'sks' => $c['sks'],
                'semester' => $c['semester'],
                'description' => 'Mata kuliah ' . $c['name'] . ' semester ' . $c['semester'],
                'is_active' => true,
            ]);
            $courses[] = $course;
            
            // Assign dosen ke mata kuliah
            $dosenAssign = $dosens[array_rand($dosens)];
            $course->dosen()->attach($dosenAssign->id, ['is_main' => true]);
        }
        $this->command->info('✅ 10 Mata Kuliah created');

        // ============================================
        // 5. RUANGAN (8)
        // ============================================
        $roomData = [
            ['R301', 'Lab Komputer 301', 30, 'Gedung A Lt.3'],
            ['R302', 'Lab Komputer 302', 25, 'Gedung A Lt.3'],
            ['R101', 'Ruang Teori 101', 50, 'Gedung A Lt.1'],
            ['R201', 'Ruang Teori 201', 40, 'Gedung A Lt.2'],
            ['LAB1', 'Lab Multimedia', 20, 'Gedung B Lt.1'],
            ['LAB2', 'Lab Jaringan', 25, 'Gedung B Lt.2'],
            ['R401', 'Ruang Seminar', 100, 'Gedung A Lt.4'],
            ['R102', 'Ruang Teori 102', 35, 'Gedung A Lt.1'],
        ];
        
        $rooms = [];
        foreach ($roomData as $r) {
            $room = Room::create([
                'code' => $r[0],
                'name' => $r[1],
                'capacity' => $r[2],
                'location' => $r[3],
                'status' => 'available',
            ]);
            $rooms[] = $room;
        }
        $this->command->info('✅ 8 Ruangan created');

        // ============================================
        // 6. KELOMPOK BELAJAR (15)
        // ============================================
        $groupNames = [
            'Web Warriors', 'Database Ninjas', 'Software Architects',
            'Network Gurus', 'AI Innovators', 'OS Masters',
            'Algorithm Kings', 'Mobile Devs', 'Security Squad',
            'Cloud Rangers', 'Code Crafters', 'DevOps Heroes',
            'Frontend Legends', 'Backend Wizards', 'Fullstack Stars'
        ];

        $groups = [];
        foreach ($groupNames as $i => $name) {
            $course = $courses[array_rand($courses)];
            $dosen = $dosens[array_rand($dosens)];
            $creator = $mahasiswas[array_rand($mahasiswas)];

            $group = Group::create([
                'name' => $name,
                'slug' => Str::slug($name) . '-' . Str::random(6),
                'course_id' => $course->id,
                'created_by' => $creator->id,
                'dosen_id' => $dosen->id,
                'description' => 'Kelompok belajar ' . $name . ' untuk mata kuliah ' . $course->name,
                'max_members' => rand(5, 12),
                'status' => 'active',
                'is_public' => rand(0, 1) == 1,
            ]);

            // Tambah anggota (8-12 orang)
            $selectedMembers = collect($mahasiswas)->random(rand(8, 12));
            foreach ($selectedMembers as $member) {
                $group->members()->attach($member->id, [
                    'status' => 'active',
                    'role' => $member->id === $creator->id ? 'admin' : 'member',
                    'joined_at' => now(),
                ]);
            }

            $groups[] = $group;
        }
        $this->command->info('✅ 15 Kelompok Belajar created');

        // ============================================
        // 7. JADWAL BELAJAR (30)
        // ============================================
        $statuses = ['upcoming', 'upcoming', 'upcoming', 'done', 'done'];
        
        foreach ($groups as $group) {
            $scheduleCount = rand(2, 4);
            
            for ($j = 1; $j <= $scheduleCount; $j++) {
                $room = $rooms[array_rand($rooms)];
                $date = now()->addDays(rand(1, 30));
                $startHour = rand(8, 16);
                $duration = rand(2, 4);
                $status = $statuses[array_rand($statuses)];

                $schedule = Schedule::create([
                    'group_id' => $group->id,
                    'room_id' => $room->id,
                    'date' => $date,
                    'start_time' => sprintf('%02d:00:00', $startHour),
                    'end_time' => sprintf('%02d:00:00', $startHour + $duration),
                    'topic' => 'Pertemuan ' . $j . ': ' . fake()->sentence(3),
                    'description' => 'Materi: ' . fake()->paragraph(2),
                    'created_by' => $group->created_by,
                    'status' => $status,
                    'is_online' => rand(0, 1) == 1,
                    'meeting_link' => rand(0, 1) == 1 ? 'https://meet.google.com/' . Str::random(10) : null,
                ]);

                // === KEHADIRAN UNTUK SETIAP ANGGOTA ===
                $members = $group->members;
                foreach ($members as $member) {
                    $attStatus = null;
                    if ($status == 'done') {
                        $attStatus = ['present', 'present', 'present', 'absent', 'excused'][rand(0, 4)];
                    }
                    
                    Attendance::create([
                        'schedule_id' => $schedule->id,
                        'user_id' => $member->id,
                        'status' => $attStatus,
                        'confirmed_at' => $attStatus ? now() : null,
                        'note' => $attStatus == 'absent' ? 'Sakit' : null,
                    ]);
                }
            }
        }
        $this->command->info('✅ 30+ Jadwal Belajar created');

        // ============================================
        // 8. NOTIFIKASI (100+)
        // ============================================
        for ($i = 0; $i < 100; $i++) {
            $mahasiswa = $mahasiswas[array_rand($mahasiswas)];
            $dosen = $dosens[array_rand($dosens)];
            $schedule = Schedule::inRandomOrder()->first();

            Notification::create([
                'user_id' => $mahasiswa->id,
                'schedule_id' => $schedule?->id,
                'sender_id' => $dosen->id,
                'title' => fake()->sentence(2),
                'body' => fake()->paragraph(),
                'type' => ['reminder', 'announcement', 'dosen_comment'][rand(0, 2)],
                'is_read' => rand(0, 1) == 1,
                'sent_at' => now(),
                'read_at' => rand(0, 1) == 1 ? now() : null,
            ]);
        }
        $this->command->info('✅ 100+ Notifikasi created');

        // ============================================
        // SUMMARY
        // ============================================
        $this->command->info('');
        $this->command->info('═══════════════════════════════════════════════════');
        $this->command->info('🎉 SEEDING DATA DUMMY SELESAI!');
        $this->command->info('═══════════════════════════════════════════════════');
        $this->command->info('');
        $this->command->info('📊 TOTAL DATA:');
        $this->command->info('   👤 Users: ' . User::count() . ' (1 Admin + 5 Dosen + 50 Mahasiswa)');
        $this->command->info('   📚 Mata Kuliah: ' . Course::count() . ' Mata Kuliah');
        $this->command->info('   🏠 Kelompok: ' . Group::count() . ' Kelompok Belajar');
        $this->command->info('   📅 Jadwal: ' . Schedule::count() . ' Jadwal Belajar');
        $this->command->info('   ✅ Kehadiran: ' . Attendance::count() . ' Data Kehadiran');
        $this->command->info('   🔔 Notifikasi: ' . Notification::count() . ' Notifikasi');
        $this->command->info('');
        $this->command->info('🔑 AKUN LOGIN:');
        $this->command->info('   👑 Admin: admin@jadwal.com | Pass: password123');
        $this->command->info('   👨‍🏫 Dosen: dosen1@jadwal.com | Pass: password123');
        $this->command->info('   👨‍🎓 Mahasiswa: mahasiswa1@jadwal.com | Pass: password123');
        $this->command->info('');
        $this->command->info('📌 LINK AKSES:');
        $this->command->info('   🌐 Web: http://localhost:8000');
        $this->command->info('   📱 API: http://localhost:8000/api');
        $this->command->info('═══════════════════════════════════════════════════');
    }
};