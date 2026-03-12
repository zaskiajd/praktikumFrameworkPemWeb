<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function index()
    {
        $user = auth()->user();
        $student = \App\Models\Student::where('user_id', $user->id)->first();

        if ($student) {
            return response()->json(Course::where('department', $student->department)->get());
        }

        return response()->json(Course::all());
    }

    public function store(Request $request)
    {
        $v = Validator::make($request->all(), [
            'code' => 'required|unique:courses',
            'name' => 'required',
            'credits' => 'required|integer',
            'semester' => 'required|integer'
        ]);
        if ($v->fails()) return response()->json($v->errors(), 400);
        return response()->json(Course::create($request->all()), 201);
    }

    public function show($id)
    {
        $c = Course::find($id);
        return $c ? response()->json($c) : response()->json(['message' => 'Not Found'], 404);
    }

    public function update(Request $request, $id)
    {
        $c = Course::find($id);
        if (!$c) return response()->json(['message' => 'Not Found'], 404);
        $c->update($request->all());
        return response()->json($c);
    }

    public function destroy($id)
    {
        $c = Course::find($id);
        if ($c) $c->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
