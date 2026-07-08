<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('dosen')->get();

        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:courses',
            'name' => 'required',
            'sks' => 'required|integer|min:1',
            'semester' => 'required|integer|min:1',
            'description' => 'nullable',
            'is_active' => 'nullable|boolean'
        ]);

        $course = Course::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Mata kuliah berhasil ditambahkan',
            'data' => $course
        ], 201);
    }

    public function show($id)
    {
        $course = Course::with(['dosen','groups'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $course
        ]);
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $request->validate([
            'code' => 'required|unique:courses,code,'.$id,
            'name' => 'required',
            'sks' => 'required|integer|min:1',
            'semester' => 'required|integer|min:1',
            'description' => 'nullable',
            'is_active' => 'nullable|boolean'
        ]);

        $course->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Mata kuliah berhasil diupdate',
            'data' => $course
        ]);
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        $course->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mata kuliah berhasil dihapus'
        ]);
    }
}