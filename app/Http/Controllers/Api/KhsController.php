<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Khs;
use App\Models\Student;
use Illuminate\Http\Request;

class KhsController extends Controller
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

        $khs = Khs::with('course')->where('student_id', $student->id)->get();
        return response()->json($khs);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $student = Student::where('user_id', $user->id)->first();
        if (!$student) return response()->json(['message' => 'Student profile not found'], 404);

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'semester' => 'required',
            'academic_year' => 'required',
            'score' => 'required|integer',
            'grade' => 'required|string'
        ]);

        $khs = Khs::create([
            'student_id' => $student->id,
            'course_id' => $request->course_id,
            'semester' => $request->semester,
            'academic_year' => $request->academic_year,
            'score' => $request->score,
            'grade' => $request->grade
        ]);

        return response()->json($khs->load('course'), 201);
    }
}
