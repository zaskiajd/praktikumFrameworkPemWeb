<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function index()
    {
        return response()->json(Student::all());
    }

    public function store(Request $request)
    {
        $v = Validator::make($request->all(), [
            'nim' => 'required|unique:students',
            'name' => 'required',
            'email' => 'required|email|unique:students',
            'department' => 'required'
        ]);
        if ($v->fails()) return response()->json($v->errors(), 400);
        return response()->json(Student::create($request->all()), 201);
    }

    public function show($id)
    {
        $m = Student::find($id);
        return $m ? response()->json($m) : response()->json(['message' => 'Not Found'], 404);
    }

    public function update(Request $request, $id)
    {
        $m = Student::find($id);
        if (!$m) return response()->json(['message' => 'Not Found'], 404);
        $m->update($request->all());
        return response()->json($m);
    }

    public function destroy($id)
    {
        $m = Student::find($id);
        if ($m) $m->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function profile()
    {
        $user = auth()->user();
        $student = Student::where('user_id', $user->id)->first();
        return $student ? response()->json($student) : response()->json(['message' => 'Profile not found'], 404);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $student = Student::where('user_id', $user->id)->first();
        if (!$student) return response()->json(['message' => 'Profile not found'], 404);
        
        $student->update($request->only(['name', 'email', 'department', 'faculty', 'semester', 'photo']));

        // Sync back to users table if name or email changed
        if ($request->has('name') || $request->has('email')) {
            $user->update($request->only(['name', 'email']));
        }

        return response()->json($student);
    }
}
