<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Group;
use App\Models\Notification;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $myGroups = $user->isDosen()
            ? Group::where('dosen_id', $user->id)->count()
            : $user->groups()->count();

        return response()->json([

            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'photo' => $user->photo,
            ],

            'my_groups' => $myGroups,

            'today_schedule' => Schedule::whereDate('date', today())->count(),

            'notifications' => Notification::where('user_id', $user->id)
                ->where('is_read', false)
                ->count(),

            'attendance' => Attendance::where('user_id', $user->id)->count(),

            'total_users' => User::count(),

            'total_groups' => Group::count(),

            'total_schedules' => Schedule::count(),

        ]);
    }
}