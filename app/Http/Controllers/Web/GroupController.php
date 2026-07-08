<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Course;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class GroupController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isDosen()) {
            $groups = Group::where('dosen_id', $user->id)
                ->with(['course', 'creator', 'members'])
                ->get();
        } else {
            $groups = $user->groups()
                ->with(['course', 'creator', 'members'])
                ->get();
        }
        
        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        $courses = Course::where('is_active', true)->get();
        $dosens = User::where('is_dosen', true)->get();
        $mahasiswas = User::where('is_dosen', false)->where('is_active', true)->get();
        return view('groups.create', compact('courses', 'dosens', 'mahasiswas'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:groups',
            'course_id' => 'required|exists:courses,id',
            'dosen_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
            'max_members' => 'nullable|integer|min:1|max:50',
            'is_public' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $group = Group::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(6),
            'course_id' => $request->course_id,
            'created_by' => Auth::id(),
            'dosen_id' => $request->dosen_id,
            'description' => $request->description,
            'max_members' => $request->max_members ?? 10,
            'status' => 'active',
            'is_public' => $request->is_public ?? false,
        ]);

        $group->members()->attach(Auth::id(), [
            'status' => 'active',
            'role' => 'admin',
            'joined_at' => now(),
        ]);

        if ($request->has('members')) {
            foreach ($request->members as $memberId) {
                if ($memberId != Auth::id()) {
                    $group->members()->attach($memberId, [
                        'status' => 'active',
                        'role' => 'member',
                        'joined_at' => now(),
                    ]);
                }
            }
        }

        // ============================================
        // KIRIM NOTIFIKASI KELOMPOK BARU DIBUAT
        // ============================================
        $userName = Auth::user()->name;
        $members = $group->members;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => null,
                'sender_id' => Auth::id(),
                'title' => '📢 Kelompok Baru Dibuat',
                'body' => "Kelompok '{$group->name}' telah dibuat oleh {$userName}",
                'type' => 'group_created',
                'sent_at' => now(),
            ]);
        }

        return redirect()->route('groups.index')->with('success', 'Kelompok berhasil dibuat!');
    }

    public function show($id)
    {
        $group = Group::with([
            'course', 'creator', 'dosen', 'members', 'schedules.room', 'schedules.attendances.user'
        ])->findOrFail($id);
        
        $totalMembers = $group->members()->wherePivot('status', 'active')->count();
        $totalSchedules = $group->schedules()->count();
        $upcomingSchedules = $group->schedules()->where('status', 'upcoming')->count();
        $doneSchedules = $group->schedules()->where('status', 'done')->count();
        
        $allUsers = User::where('is_dosen', false)->where('is_active', true)->get();
        $memberIds = $group->members()->pluck('user_id')->toArray();
        $availableUsers = $allUsers->whereNotIn('id', $memberIds);
        
        return view('groups.show', compact('group', 'totalMembers', 'totalSchedules', 'upcomingSchedules', 'doneSchedules', 'availableUsers'));
    }

    public function edit($id)
    {
        $group = Group::with(['members'])->findOrFail($id);
        
        if (Auth::id() !== $group->created_by && !Auth::user()->isAdmin()) {
            return redirect()->route('groups.index')->with('error', 'Anda tidak memiliki izin!');
        }
        
        $courses = Course::where('is_active', true)->get();
        $dosens = User::where('is_dosen', true)->get();
        $allUsers = User::where('is_dosen', false)->where('is_active', true)->get();
        $memberIds = $group->members()->pluck('user_id')->toArray();
        
        return view('groups.edit', compact('group', 'courses', 'dosens', 'allUsers', 'memberIds'));
    }

    public function update(Request $request, $id)
    {
        $group = Group::findOrFail($id);
        
        if (Auth::id() !== $group->created_by && !Auth::user()->isAdmin()) {
            return redirect()->route('groups.index')->with('error', 'Anda tidak memiliki izin!');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:groups,name,' . $id,
            'course_id' => 'required|exists:courses,id',
            'dosen_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
            'max_members' => 'nullable|integer|min:1|max:50',
            'status' => 'required|in:active,inactive',
            'is_public' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $group->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(6),
            'course_id' => $request->course_id,
            'dosen_id' => $request->dosen_id,
            'description' => $request->description,
            'max_members' => $request->max_members ?? 10,
            'status' => $request->status,
            'is_public' => $request->is_public ?? false,
        ]);

        // ============================================
        // KIRIM NOTIFIKASI KELOMPOK DIUPDATE
        // ============================================
        $userName = Auth::user()->name;
        $members = $group->members;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => null,
                'sender_id' => Auth::id(),
                'title' => '🔄 Kelompok Diupdate',
                'body' => "Kelompok '{$group->name}' telah diupdate oleh {$userName}",
                'type' => 'group_updated',
                'sent_at' => now(),
            ]);
        }

        return redirect()->route('groups.show', $group->id)->with('success', 'Kelompok berhasil diupdate!');
    }

    public function destroy($id)
    {
        $group = Group::findOrFail($id);
        
        if (Auth::id() !== $group->created_by && !Auth::user()->isAdmin()) {
            return redirect()->route('groups.index')->with('error', 'Anda tidak memiliki izin!');
        }

        $activeSchedules = $group->schedules()->where('status', 'upcoming')->count();
        if ($activeSchedules > 0) {
            return redirect()->route('groups.index')->with('error', 'Tidak bisa menghapus kelompok yang memiliki jadwal aktif!');
        }

        // ============================================
        // KIRIM NOTIFIKASI KELOMPOK DIHAPUS
        // ============================================
        $userName = Auth::user()->name;
        $members = $group->members;
        $groupName = $group->name;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => null,
                'sender_id' => Auth::id(),
                'title' => '🗑️ Kelompok Dihapus',
                'body' => "Kelompok '{$groupName}' telah dihapus oleh {$userName}",
                'type' => 'group_deleted',
                'sent_at' => now(),
            ]);
        }

        $group->delete();
        return redirect()->route('groups.index')->with('success', 'Kelompok berhasil dihapus!');
    }

    public function addMember(Request $request, $id)
    {
        $group = Group::findOrFail($id);
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        if ($group->members()->where('user_id', $request->user_id)->exists()) {
            return back()->with('error', 'User sudah menjadi anggota!');
        }

        if ($group->is_full) {
            return back()->with('error', 'Kelompok sudah penuh!');
        }

        $user = User::find($request->user_id);
        $group->members()->attach($request->user_id, [
            'status' => 'active',
            'role' => 'member',
            'joined_at' => now(),
        ]);

        // ============================================
        // KIRIM NOTIFIKASI ANGGOTA BARU
        // ============================================
        $members = $group->members()->where('user_id', '!=', $request->user_id)->get();
        $userName = $user->name;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => null,
                'sender_id' => Auth::id(),
                'title' => '👋 Anggota Baru Bergabung',
                'body' => "{$userName} telah bergabung ke kelompok {$group->name}",
                'type' => 'member_joined',
                'sent_at' => now(),
            ]);
        }

        return back()->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function removeMember($id, $userId)
    {
        $group = Group::findOrFail($id);
        
        if (Auth::id() !== $group->created_by && !Auth::user()->isAdmin() && Auth::id() !== $userId) {
            return back()->with('error', 'Anda tidak memiliki izin!');
        }

        if ($group->created_by == $userId) {
            return back()->with('error', 'Tidak bisa menghapus pembuat kelompok!');
        }

        $user = User::find($userId);
        $group->members()->detach($userId);

        // ============================================
        // KIRIM NOTIFIKASI ANGGOTA DIHAPUS
        // ============================================
        $members = $group->members()->where('user_id', '!=', $userId)->get();
        $userName = $user->name;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => null,
                'sender_id' => Auth::id(),
                'title' => '👤 Anggota Dihapus',
                'body' => "{$userName} telah dihapus dari kelompok {$group->name}",
                'type' => 'member_removed',
                'sent_at' => now(),
            ]);
        }

        return back()->with('success', 'Anggota berhasil dihapus!');
    }

    public function updateMemberRole(Request $request, $id, $userId)
    {
        $group = Group::findOrFail($id);
        
        if (Auth::id() !== $group->created_by && !Auth::user()->isAdmin()) {
            return back()->with('error', 'Anda tidak memiliki izin!');
        }

        $request->validate([
            'role' => 'required|in:admin,member',
        ]);

        $group->members()->updateExistingPivot($userId, ['role' => $request->role]);

        // ============================================
        // KIRIM NOTIFIKASI ROLE BERUBAH
        // ============================================
        $user = User::find($userId);
        $members = $group->members()->where('user_id', '!=', $userId)->get();
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => null,
                'sender_id' => Auth::id(),
                'title' => '🔄 Role Anggota Berubah',
                'body' => "Role {$user->name} di kelompok {$group->name} berubah menjadi {$request->role}",
                'type' => 'role_updated',
                'sent_at' => now(),
            ]);
        }

        return back()->with('success', 'Role anggota berhasil diupdate!');
    }

    public function kickMember($id, $userId)
    {
        $group = Group::findOrFail($id);
        
        if (Auth::id() !== $group->created_by && !Auth::user()->isAdmin()) {
            return back()->with('error', 'Anda tidak memiliki izin!');
        }

        if ($group->created_by == $userId) {
            return back()->with('error', 'Tidak bisa mengeluarkan pembuat kelompok!');
        }

        $user = User::find($userId);
        $group->members()->updateExistingPivot($userId, [
            'status' => 'inactive',
            'left_at' => now(),
        ]);

        // ============================================
        // KIRIM NOTIFIKASI ANGGOTA DIKELUARKAN
        // ============================================
        $members = $group->members()->where('user_id', '!=', $userId)->get();
        $userName = $user->name;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => null,
                'sender_id' => Auth::id(),
                'title' => '🚪 Anggota Dikeluarkan',
                'body' => "{$userName} telah dikeluarkan dari kelompok {$group->name}",
                'type' => 'member_kicked',
                'sent_at' => now(),
            ]);
        }

        return back()->with('success', 'Anggota berhasil dikeluarkan!');
    }

    public function joinGroup($id)
    {
        $group = Group::findOrFail($id);
        
        if ($group->members()->where('user_id', Auth::id())->exists()) {
            return redirect()->route('groups.show', $group->id)->with('error', 'Anda sudah menjadi anggota!');
        }

        if ($group->is_full) {
            return redirect()->route('groups.show', $group->id)->with('error', 'Kelompok sudah penuh!');
        }

        if (!$group->is_public) {
            return redirect()->route('groups.show', $group->id)->with('error', 'Kelompok ini tidak publik!');
        }

        $group->members()->attach(Auth::id(), [
            'status' => 'active',
            'role' => 'member',
            'joined_at' => now(),
        ]);

        // ============================================
        // KIRIM NOTIFIKASI ANGGOTA BARU BERGABUNG
        // ============================================
        $members = $group->members()->where('user_id', '!=', Auth::id())->get();
        $userName = Auth::user()->name;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => null,
                'sender_id' => Auth::id(),
                'title' => '👋 Anggota Baru Bergabung',
                'body' => "{$userName} telah bergabung ke kelompok {$group->name}",
                'type' => 'member_joined',
                'sent_at' => now(),
            ]);
        }

        return redirect()->route('groups.show', $group->id)->with('success', 'Berhasil bergabung!');
    }

    public function leaveGroup($id)
    {
        $group = Group::findOrFail($id);
        
        if ($group->created_by == Auth::id()) {
            return redirect()->route('groups.show', $group->id)->with('error', 'Anda adalah pembuat, tidak bisa keluar!');
        }

        $group->members()->updateExistingPivot(Auth::id(), [
            'status' => 'inactive',
            'left_at' => now(),
        ]);

        // ============================================
        // KIRIM NOTIFIKASI ANGGOTA KELUAR
        // ============================================
        $members = $group->members()->where('user_id', '!=', Auth::id())->get();
        $userName = Auth::user()->name;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => null,
                'sender_id' => Auth::id(),
                'title' => '🚪 Anggota Keluar',
                'body' => "{$userName} telah keluar dari kelompok {$group->name}",
                'type' => 'member_left',
                'sent_at' => now(),
            ]);
        }

        return redirect()->route('groups.index')->with('success', 'Berhasil keluar dari kelompok!');
    }

    public function restore($id)
    {
        $group = Group::withTrashed()->findOrFail($id);
        
        if (Auth::id() !== $group->created_by && !Auth::user()->isAdmin()) {
            return redirect()->route('groups.index')->with('error', 'Anda tidak memiliki izin!');
        }

        $group->restore();

        // ============================================
        // KIRIM NOTIFIKASI KELOMPOK DI RESTORE
        // ============================================
        $members = $group->members;
        $userName = Auth::user()->name;
        
        foreach ($members as $member) {
            Notification::create([
                'user_id' => $member->id,
                'schedule_id' => null,
                'sender_id' => Auth::id(),
                'title' => '🔄 Kelompok Direstore',
                'body' => "Kelompok '{$group->name}' telah direstore oleh {$userName}",
                'type' => 'group_restored',
                'sent_at' => now(),
            ]);
        }

        return redirect()->route('groups.index')->with('success', 'Kelompok berhasil direstore!');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $groups = Group::where('name', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->with(['course', 'creator', 'members'])
            ->where('status', 'active')
            ->get();

        return response()->json($groups);
    }
}