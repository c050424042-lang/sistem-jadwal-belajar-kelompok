<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GroupController extends Controller
{
    // ==========================
    // LIST GROUP
    // ==========================
    public function index()
    {
        $groups = Group::with(['course', 'dosen', 'members'])->get();

        return response()->json($groups);
    }

    // ==========================
    // DETAIL GROUP
    // ==========================
    public function show($id)
    {
        $group = Group::with([
            'course',
            'dosen',
            'members',
            'schedules.room'
        ])->findOrFail($id);

        return response()->json($group);
    }

    // ==========================
    // TAMBAH GROUP
    // ==========================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'course_id' => 'required|exists:courses,id',
        ]);

        $group = Group::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'course_id' => $request->course_id,
            'created_by' => Auth::id(),
            'dosen_id' => $request->dosen_id,
            'description' => $request->description,
            'max_members' => $request->max_members ?? 10,
            'status' => 'active',
            'is_public' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kelompok berhasil dibuat',
            'data' => $group
        ]);
    }

    // ==========================
    // UPDATE GROUP
    // ==========================
    public function update(Request $request, $id)
    {
        $group = Group::findOrFail($id);

        $group->update([
            'name' => $request->name,
            'course_id' => $request->course_id,
            'dosen_id' => $request->dosen_id,
            'description' => $request->description,
            'max_members' => $request->max_members,
            'status' => $request->status,
            'is_public' => $request->is_public,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kelompok berhasil diupdate',
            'data' => $group
        ]);
    }

    // ==========================
    // HAPUS GROUP
    // ==========================
    public function destroy($id)
    {
        Group::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kelompok berhasil dihapus'
        ]);
    }

    // ==========================
    // JOIN GROUP
    // ==========================
    public function joinGroup($id)
    {
        $group = Group::findOrFail($id);

        if (!$group->members()->where('user_id', Auth::id())->exists()) {

            $group->members()->attach(Auth::id(), [
                'status' => 'active',
                'role' => 'member',
                'joined_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Berhasil bergabung'
        ]);
    }

    // ==========================
    // LEAVE GROUP
    // ==========================
    public function leaveGroup($id)
    {
        $group = Group::findOrFail($id);

        $group->members()->detach(Auth::id());

        return response()->json([
            'success' => true,
            'message' => 'Berhasil keluar'
        ]);
    }
}