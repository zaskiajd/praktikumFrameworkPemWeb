<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Student;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function index()
    {
        $user = auth()->user();
        $student = Student::where('user_id', $user->id)->first();
        
        $query = Announcement::query();
        
        if ($student) {
            $query->where(function($q) use ($student) {
                $q->whereNull('target_department')
                  ->orWhere('target_department', $student->department);
            });
        }
        
        return response()->json($query->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'type' => 'required',
            'target_department' => 'nullable'
        ]);

        return response()->json(Announcement::create($request->all()), 201);
    }

    public function show($id)
    {
        $a = Announcement::find($id);
        return $a ? response()->json($a) : response()->json(['message' => 'Not Found'], 404);
    }

    public function update(Request $request, $id)
    {
        $a = Announcement::find($id);
        if (!$a) return response()->json(['message' => 'Not Found'], 404);
        $a->update($request->all());
        return response()->json($a);
    }

    public function destroy($id)
    {
        $a = Announcement::find($id);
        if ($a) $a->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
