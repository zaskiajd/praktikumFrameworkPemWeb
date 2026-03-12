<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Krs;
use App\Models\Student;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function index()
    {
        $user = auth()->user();
        $student = Student::where('user_id', $user->id)->first();
        if (!$student) return response()->json([], 200);

        $krs = Krs::with('course')->where('student_id', $student->id)->get();
        return response()->json($krs);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $student = Student::where('user_id', $user->id)->first();
        if (!$student) return response()->json(['message' => 'Student profile not found'], 404);

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'semester' => 'required',
            'academic_year' => 'required'
        ]);

        $krs = Krs::create([
            'student_id' => $student->id,
            'course_id' => $request->course_id,
            'semester' => $request->semester,
            'academic_year' => $request->academic_year
        ]);

        return response()->json($krs->load('course'), 201);
    }

    public function destroy($id)
    {
        $krs = Krs::find($id);
        if ($krs) $krs->delete();
        return response()->json(['message' => 'Course removed from KRS']);
    }
}
