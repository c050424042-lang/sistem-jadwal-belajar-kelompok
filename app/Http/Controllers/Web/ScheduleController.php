<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Group;
use App\Models\Room;
use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with(['group', 'room', 'creator'])
            ->orderBy('date', 'desc')
            ->get();
        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        $groups = Group::where('status', 'active')->get();
        $rooms = Room::where('status', 'available')->get();
        return view('schedules.create', compact('groups', 'rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'group_id' => 'required|exists:groups,id',
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date|after:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'topic' => 'required|string|max:255',
        ]);

        $data = $request->all();
        $data['created_by'] = auth()->id();
        $data['status'] = 'upcoming';

        $schedule = Schedule::create($data);

        // ============================================
        // KIRIM NOTIFIKASI JADWAL BARU
        // ============================================
        $group = Group::find($request->group_id);
        $members = $group->members;
        $userName = auth()->user()->name;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => $schedule->id,
                'sender_id' => auth()->id(),
                'title' => '📅 Jadwal Baru Dibuat',
                'body' => "Jadwal '{$schedule->topic}' telah dibuat oleh {$userName} untuk kelompok {$group->name}",
                'type' => 'schedule_created',
                'sent_at' => now(),
            ]);
        }

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dibuat!');
    }

    public function show($id)
    {
        $schedule = Schedule::with(['group', 'room', 'creator', 'attendances.user'])
            ->findOrFail($id);
        return view('schedules.show', compact('schedule'));
    }

    public function edit($id)
    {
        $schedule = Schedule::findOrFail($id);
        $groups = Group::where('status', 'active')->get();
        $rooms = Room::where('status', 'available')->get();
        return view('schedules.edit', compact('schedule', 'groups', 'rooms'));
    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);
        
        $request->validate([
            'group_id' => 'required|exists:groups,id',
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'topic' => 'required|string|max:255',
        ]);

        $oldTopic = $schedule->topic;
        $schedule->update($request->all());

        // ============================================
        // KIRIM NOTIFIKASI JADWAL DIUPDATE
        // ============================================
        $group = $schedule->group;
        $members = $group->members;
        $userName = auth()->user()->name;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => $schedule->id,
                'sender_id' => auth()->id(),
                'title' => '🔄 Jadwal Diupdate',
                'body' => "Jadwal '{$schedule->topic}' telah diupdate oleh {$userName}",
                'type' => 'schedule_updated',
                'sent_at' => now(),
            ]);
        }

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diupdate!');
    }

    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        
        // ============================================
        // KIRIM NOTIFIKASI JADWAL DIBATALKAN
        // ============================================
        $group = $schedule->group;
        $members = $group->members;
        $topic = $schedule->topic;
        $userName = auth()->user()->name;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => $schedule->id,
                'sender_id' => auth()->id(),
                'title' => '❌ Jadwal Dibatalkan',
                'body' => "Jadwal '{$topic}' telah dibatalkan oleh {$userName}",
                'type' => 'schedule_cancelled',
                'sent_at' => now(),
            ]);
        }

        $schedule->delete();

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus!');
    }

    public function byGroup($id)
    {
        $group = Group::findOrFail($id);
        $schedules = $group->schedules()->with(['room', 'attendances'])->get();
        return view('schedules.by-group', compact('group', 'schedules'));
    }

    public function updateStatus(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:upcoming,ongoing,done,cancelled',
        ]);

        $oldStatus = $schedule->status;
        $schedule->update(['status' => $request->status]);

        // ============================================
        // KIRIM NOTIFIKASI STATUS JADWAL BERUBAH
        // ============================================
        if ($oldStatus != $request->status) {
            $group = $schedule->group;
            $members = $group->members;
            $statusLabels = [
                'upcoming' => 'Akan Datang',
                'ongoing' => 'Sedang Berlangsung',
                'done' => 'Selesai',
                'cancelled' => 'Dibatalkan'
            ];
            
            foreach ($members as $member) {
                Notification::create([
                    'user_id' => $member->id,
                    'schedule_id' => $schedule->id,
                    'sender_id' => auth()->id(),
                    'title' => '📌 Status Jadwal Berubah',
                    'body' => "Status jadwal '{$schedule->topic}' berubah menjadi {$statusLabels[$request->status]}",
                    'type' => 'status_updated',
                    'sent_at' => now(),
                ]);
            }
        }

        return back()->with('success', 'Status jadwal berhasil diupdate!');
    }

    public function comment(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);
        $user = auth()->user();

        if ($schedule->group->dosen_id != $user->id && !$user->isAdmin()) {
            return back()->with('error', 'Hanya dosen pembimbing yang bisa memberi komentar!');
        }

        $request->validate([
            'comment' => 'required|string',
        ]);

        $schedule->update([
            'dosen_comment' => $request->comment,
            'dosen_comment_at' => now(),
        ]);

        // ============================================
        // KIRIM NOTIFIKASI KOMENTAR DOSEN
        // ============================================
        $members = $schedule->group->members;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => $schedule->id,
                'sender_id' => auth()->id(),
                'title' => '📚 Arahan dari Dosen',
                'body' => "Dosen: " . $request->comment,
                'type' => 'dosen_comment',
                'sent_at' => now(),
            ]);
        }

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }
}