<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DosenController extends Controller {
    public function __construct() { $this->middleware('auth:api'); }
    public function index() { return response()->json(Dosen::all()); }
    public function store(Request $request) {
        $v = Validator::make($request->all(), [
            'nip' => 'required|unique:dosens',
            'nama' => 'required',
            'email' => 'required|email|unique:dosens',
            'spesialisasi' => 'required'
        ]);
        if ($v->fails()) return response()->json($v->errors(), 400);
        return response()->json(Dosen::create($request->all()), 201);
    }
    public function show($id) { 
        $d = Dosen::find($id);
        return $d ? response()->json($d) : response()->json(['message' => 'Not Found'], 404);
    }
    public function update(Request $request, $id) {
        $d = Dosen::find($id);
        if (!$d) return response()->json(['message' => 'Not Found'], 404);
        $d->update($request->all());
        return response()->json($d);
    }
    public function destroy($id) {
        $d = Dosen::find($id);
        if ($d) $d->delete();
        return response()->json(['message' => 'Deleted']);
    }
}