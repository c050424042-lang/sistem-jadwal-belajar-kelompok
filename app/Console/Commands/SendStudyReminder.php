<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;
use App\Models\Notification;
use Carbon\Carbon;

class SendStudyReminder extends Command
{
    protected $signature = 'send:study-reminder';
    protected $description = 'Kirim notifikasi pengingat 30 menit sebelum jadwal';

    public function handle()
    {
        $now = Carbon::now();
        $targetTime = Carbon::now()->addMinutes(30);

        $this->info('⏰ Checking schedules at ' . $now->format('Y-m-d H:i:s'));
        $this->info('🎯 Target time: ' . $targetTime->format('Y-m-d H:i:s'));

        // Cari jadwal yang akan dimulai dalam 30 menit
        $schedules = Schedule::where('date', $now->toDateString())
            ->whereTime('start_time', '>=', $now->format('H:i:s'))
            ->whereTime('start_time', '<=', $targetTime->format('H:i:s'))
            ->where('status', 'upcoming')
            ->with(['group.members', 'group.dosen', 'room'])
            ->get();

        $this->info('📊 Found ' . $schedules->count() . ' schedules to remind');

        foreach ($schedules as $schedule) {
            $this->info('📌 Processing schedule ID: ' . $schedule->id . ' - ' . $schedule->topic);

            // Kirim ke semua anggota
            $memberCount = 0;
            foreach ($schedule->group->members as $member) {
                Notification::create([
                    'user_id' => $member->id,
                    'schedule_id' => $schedule->id,
                    'sender_id' => null,
                    'title' => '🔔 Pengingat Belajar Kelompok',
                    'body' => "Jadwal '{$schedule->topic}' akan dimulai dalam 30 menit di Ruang {$schedule->room->name}",
                    'type' => 'reminder',
                    'sent_at' => now(),
                ]);
                $memberCount++;
            }

            // Kirim ke dosen
            if ($schedule->group->dosen) {
                Notification::create([
                    'user_id' => $schedule->group->dosen->id,
                    'schedule_id' => $schedule->id,
                    'sender_id' => null,
                    'title' => '🔔 Pengingat Kelompok Binaan',
                    'body' => "Kelompok '{$schedule->group->name}' akan belajar dalam 30 menit",
                    'type' => 'reminder',
                    'sent_at' => now(),
                ]);
            }

            $this->info('✅ Reminder sent to ' . $memberCount . ' members and 1 dosen');
        }

        $this->info('✅ All reminders sent successfully!');
        return Command::SUCCESS;
    }
}