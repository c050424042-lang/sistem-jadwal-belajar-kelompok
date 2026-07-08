<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $totalGroups = Group::count();
        $totalSchedules = Schedule::count();
        $totalUsers = User::count();
        $totalDosen = User::where('is_dosen', true)->count();
        $totalMahasiswa = User::where('is_dosen', false)->count();
        
        $activeGroups = Group::where('status', 'active')->count();
        $inactiveGroups = Group::where('status', 'inactive')->count();
        
        $upcomingSchedules = Schedule::where('status', 'upcoming')->count();
        $ongoingSchedules = Schedule::where('status', 'ongoing')->count();
        $doneSchedules = Schedule::where('status', 'done')->count();
        $cancelledSchedules = Schedule::where('status', 'cancelled')->count();
        
        $attendancePresent = Attendance::where('status', 'present')->count();
        $attendanceAbsent = Attendance::where('status', 'absent')->count();
        $attendanceExcused = Attendance::where('status', 'excused')->count();
        $attendanceTotal = $attendancePresent + $attendanceAbsent + $attendanceExcused;
        
        $attendancePercentage = $attendanceTotal > 0 
            ? round(($attendancePresent / $attendanceTotal) * 100, 2) 
            : 0;
        
        $todaySchedules = Schedule::whereDate('date', today())
            ->with(['group', 'room'])
            ->orderBy('start_time', 'asc')
            ->get();
        
        $todayCount = $todaySchedules->count();
        
        if ($user->isDosen()) {
            $myGroups = Group::where('dosen_id', $user->id)
                ->with(['course', 'members'])
                ->where('groups.status', 'active')
                ->get();
        } else {
            $groupIds = $user->groups()->pluck('groups.id');
            $myGroups = Group::whereIn('id', $groupIds)
                ->with(['course', 'members'])
                ->where('status', 'active')
                ->get();
        }
        
        $myGroupsCount = $myGroups->count();
        
        $weekLabels = [];
        $weekData = [];
        $weekTotal = 0;
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $weekLabels[] = $date->format('d/m');
            $count = Schedule::whereDate('date', $date)->count();
            $weekData[] = $count;
            $weekTotal += $count;
        }
        
        $topGroups = Group::withCount(['schedules', 'members'])
            ->where('status', 'active')
            ->orderBy('schedules_count', 'desc')
            ->limit(5)
            ->get();
        
        $notifications = $user->notifications()
            ->latest()
            ->limit(5)
            ->get();
        
        $unreadCount = $user->notifications()->where('is_read', false)->count();

        return view('dashboard.index', compact(
            'totalGroups', 'totalSchedules', 'totalUsers', 'totalDosen',
            'totalMahasiswa', 'activeGroups', 'inactiveGroups',
            'upcomingSchedules', 'ongoingSchedules', 'doneSchedules', 'cancelledSchedules',
            'todaySchedules', 'todayCount',
            'myGroups', 'myGroupsCount',
            'weekLabels', 'weekData', 'weekTotal',
            'attendancePresent', 'attendanceAbsent', 'attendanceExcused',
            'attendanceTotal', 'attendancePercentage',
            'topGroups',
            'notifications', 'unreadCount'
        ));
    }

    // ============================================
    // NOTIFICATIONS
    // ============================================
    public function notifications()
    {
        $notifications = Auth::user()->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $unreadCount = Auth::user()->notifications()->where('is_read', false)->count();
        
        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    public function markRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
        
        return back()->with('success', 'Notifikasi sudah dibaca!');
    }

    public function markAllRead()
    {
        Auth::user()->notifications()->unread()->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
        
        return back()->with('success', 'Semua notifikasi sudah dibaca!');
    }

    public function destroyNotification($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->delete();
        
        return back()->with('success', 'Notifikasi berhasil dihapus!');
    }

    public function destroyAllNotifications()
    {
        Auth::user()->notifications()->delete();
        
        return back()->with('success', 'Semua notifikasi berhasil dihapus!');
    }

    public function getUnreadNotifications()
    {
        $unread = Auth::user()->notifications()
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $count = $unread->count();
        
        return response()->json([
            'success' => true,
            'count' => $count,
            'data' => $unread
        ]);
    }

    // ============================================
    // DOSEN
    // ============================================
    public function dosenList()
    {
        $dosens = User::where('is_dosen', true)
            ->with(['courses', 'supervisedGroups'])
            ->get();
        
        $totalDosen = $dosens->count();
        $totalMataKuliah = Course::count();
        $totalKelompokBinaan = Group::whereNotNull('dosen_id')->count();
        
        return view('dosen.index', compact('dosens', 'totalDosen', 'totalMataKuliah', 'totalKelompokBinaan'));
    }

    public function dosenDetail($id)
    {
        $dosen = User::with(['courses', 'supervisedGroups', 'supervisedGroups.members', 'supervisedGroups.course'])
            ->where('is_dosen', true)
            ->findOrFail($id);
        
        $totalKelompok = $dosen->supervisedGroups->count();
        $totalMahasiswaBinaan = 0;
        foreach ($dosen->supervisedGroups as $group) {
            $totalMahasiswaBinaan += $group->members()->count();
        }
        $totalMataKuliahDiampu = $dosen->courses->count();
        
        $kelompokIds = $dosen->supervisedGroups->pluck('id');
        $upcomingSchedules = Schedule::whereIn('group_id', $kelompokIds)
            ->where('status', 'upcoming')
            ->whereDate('date', '>=', today())
            ->orderBy('date', 'asc')
            ->limit(5)
            ->with(['group', 'room'])
            ->get();
        
        return view('dosen.detail', compact(
            'dosen',
            'totalKelompok',
            'totalMahasiswaBinaan',
            'totalMataKuliahDiampu',
            'upcomingSchedules'
        ));
    }

    // ============================================
    // PENGGUNA
    // ============================================
    public function penggunaList()
    {
        $users = User::with(['groups'])
            ->orderBy('name')
            ->get();
        
        $totalUsers = $users->count();
        $totalDosen = User::where('is_dosen', true)->count();
        $totalMahasiswa = User::where('is_dosen', false)->count();
        
        return view('pengguna.index', compact('users', 'totalUsers', 'totalDosen', 'totalMahasiswa'));
    }

    public function penggunaDetail($id)
    {
        $user = User::with(['groups', 'groups.course', 'groups.dosen', 'attendances.schedule'])
            ->findOrFail($id);
        
        $totalGroups = $user->groups->count();
        $totalAttendances = $user->attendances->count();
        $presentCount = $user->attendances->where('status', 'present')->count();
        $absentCount = $user->attendances->where('status', 'absent')->count();
        
        $attendancePercentage = $totalAttendances > 0 
            ? round(($presentCount / $totalAttendances) * 100, 2) 
            : 0;
        
        return view('pengguna.detail', compact(
            'user',
            'totalGroups',
            'totalAttendances',
            'presentCount',
            'absentCount',
            'attendancePercentage'
        ));
    }
}