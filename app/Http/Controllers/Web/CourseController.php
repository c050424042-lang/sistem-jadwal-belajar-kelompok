<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('dosen')->get();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:courses',
            'name' => 'required',
            'sks' => 'required|integer|min:1',
            'semester' => 'required|integer|min:1',
        ]);

        Course::create($request->all());
        return redirect()->route('courses.index')->with('success', 'Mata kuliah berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        
        $request->validate([
            'code' => 'required|unique:courses,code,' . $id,
            'name' => 'required',
            'sks' => 'required|integer|min:1',
            'semester' => 'required|integer|min:1',
        ]);

        $course->update($request->all());
        return redirect()->route('courses.index')->with('success', 'Mata kuliah berhasil diupdate!');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Mata kuliah berhasil dihapus!');
    }
}