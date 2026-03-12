<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Krs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ScheduleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function index()
    {
        $user = auth()->user();
        $student = Student::where('user_id', $user->id)->first();
        
        if (!$student) {
            return response()->json(Schedule::with(['course', 'lecturer'])->get());
        }

        // Get course IDs from student's KRS
        $courseIds = Krs::where('student_id', $student->id)->pluck('course_id');

        $schedules = Schedule::with(['course', 'lecturer'])
            ->whereIn('course_id', $courseIds)
            ->get();

        return response()->json($schedules);
    }

    public function store(Request $request)
    {
        $v = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'dosen_id' => 'required|exists:dosens,id',
            'day' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'room' => 'required'
        ]);
        if ($v->fails()) return response()->json($v->errors(), 400);
        $s = Schedule::create($request->all());
        return response()->json($s->load(['course', 'lecturer']), 201);
    }

    public function show($id)
    {
        $s = Schedule::with(['course', 'lecturer'])->find($id);
        return $s ? response()->json($s) : response()->json(['message' => 'Not Found'], 404);
    }

    public function update(Request $request, $id)
    {
        $s = Schedule::find($id);
        if (!$s) return response()->json(['message' => 'Not Found'], 404);
        $s->update($request->all());
        return response()->json($s->load(['course', 'lecturer']));
    }

    public function destroy($id)
    {
        $s = Schedule::find($id);
        if ($s) $s->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
