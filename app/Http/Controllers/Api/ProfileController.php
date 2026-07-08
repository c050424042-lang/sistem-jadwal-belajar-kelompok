<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // ==========================
    // PROFILE
    // ==========================
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Auth::user(),
        ]);
    }

    // ==========================
    // UPDATE PROFILE
    // ==========================
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profile berhasil diupdate',
            'data' => $user,
        ]);
    }

    // ==========================
    // UPDATE PASSWORD
    // ==========================
    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password lama salah',
            ], 400);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah',
        ]);
    }

    // ==========================
    // UPLOAD FOTO
    // ==========================
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();

        if ($request->hasFile('photo')) {

            $file = $request->file('photo');

            $name = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('uploads/profile'), $name);

            $user->photo = 'uploads/profile/' . $name;

            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Foto berhasil diupload',
            'photo' => asset($user->photo),
        ]);
    }
}