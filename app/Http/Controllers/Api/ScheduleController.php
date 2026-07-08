<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    // ==========================
    // LIST SCHEDULE
    // ==========================
    public function index()
    {
        $schedules = Schedule::with([
            'group',
            'room',
            'creator'
        ])
        ->orderBy('date')
        ->orderBy('start_time')
        ->get();

        return response()->json($schedules);
    }

    // ==========================
    // DETAIL SCHEDULE
    // ==========================
    public function show($id)
    {
        $schedule = Schedule::with([
            'group',
            'room',
            'creator',
            'attendances.user'
        ])->findOrFail($id);

        return response()->json($schedule);
    }

    // ==========================
    // CREATE SCHEDULE
    // ==========================
    public function store(Request $request)
    {
        $request->validate([
            'group_id'   => 'required|exists:groups,id',
            'room_id'    => 'required|exists:rooms,id',
            'date'       => 'required|date',
            'start_time' => 'required',
            'end_time'   => 'required',
            'topic'      => 'required',
        ]);

        $schedule = Schedule::create([
            'group_id'      => $request->group_id,
            'room_id'       => $request->room_id,
            'date'          => $request->date,
            'start_time'    => $request->start_time,
            'end_time'      => $request->end_time,
            'topic'         => $request->topic,
            'description'   => $request->description,
            'status'        => 'upcoming',
            'created_by'    => Auth::id(),
        ]);

        return response()->json([
            'success'=>true,
            'message'=>'Jadwal berhasil dibuat',
            'data'=>$schedule
        ]);
    }

    // ==========================
    // UPDATE SCHEDULE
    // ==========================
    public function update(Request $request,$id)
    {
        $schedule = Schedule::findOrFail($id);

        $schedule->update([
            'group_id'=>$request->group_id,
            'room_id'=>$request->room_id,
            'date'=>$request->date,
            'start_time'=>$request->start_time,
            'end_time'=>$request->end_time,
            'topic'=>$request->topic,
            'description'=>$request->description,
            'status'=>$request->status,
        ]);

        return response()->json([
            'success'=>true,
            'message'=>'Jadwal berhasil diupdate',
            'data'=>$schedule
        ]);
    }

    // ==========================
    // DELETE SCHEDULE
    // ==========================
    public function destroy($id)
    {
        Schedule::findOrFail($id)->delete();

        return response()->json([
            'success'=>true,
            'message'=>'Jadwal berhasil dihapus'
        ]);
    }

    // ==========================
    // UPDATE STATUS
    // ==========================
    public function updateStatus(Request $request,$id)
    {
        $schedule=Schedule::findOrFail($id);

        $schedule->update([
            'status'=>$request->status
        ]);

        return response()->json([
            'success'=>true,
            'message'=>'Status berhasil diubah'
        ]);
    }

    // ==========================
    // JADWAL PER GROUP
    // ==========================
    public function byGroup($id)
    {
        $schedule=Schedule::where('group_id',$id)
            ->with('room')
            ->orderBy('date')
            ->get();

        return response()->json($schedule);
    }
}