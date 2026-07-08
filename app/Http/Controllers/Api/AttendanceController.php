<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    // ==========================
    // LIST ABSENSI
    // ==========================
    public function index()
    {
        $attendance = Attendance::with([
            'user',
            'schedule.group'
        ])
        ->orderByDesc('id')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $attendance
        ]);
    }

    // ==========================
    // ABSENSI SAYA
    // ==========================
    public function myAttendance()
    {
        $attendance = Attendance::with('schedule.group')
            ->where('user_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $attendance
        ]);
    }

    // ==========================
    // ABSENSI PER JADWAL
    // ==========================
    public function bySchedule($scheduleId)
    {
        $attendance = Attendance::with('user')
            ->where('schedule_id', $scheduleId)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $attendance
        ]);
    }

    // ==========================
    // CHECK IN
    // ==========================
    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'status' => 'required|in:present,absent,excused',
            'note' => 'nullable|string'
        ]);

        $attendance = Attendance::updateOrCreate(

            [
                'schedule_id' => $request->schedule_id,
                'user_id' => Auth::id(),
            ],

            [
                'status' => $request->status,
                'note' => $request->note,
                'confirmed_at' => now(),
            ]

        );

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil disimpan',
            'data' => $attendance
        ]);
    }

    // ==========================
    // UPDATE ABSENSI
    // ==========================
    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $attendance->update([
            'status' => $request->status,
            'note' => $request->note,
            'confirmed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil diupdate',
            'data' => $attendance
        ]);
    }

    // ==========================
    // HAPUS ABSENSI
    // ==========================
    public function destroy($id)
    {
        Attendance::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil dihapus'
        ]);
    }

    // ==========================
    // DETAIL
    // ==========================
    public function show($id)
    {
        $attendance = Attendance::with([
            'user',
            'schedule.group'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $attendance
        ]);
    }
}