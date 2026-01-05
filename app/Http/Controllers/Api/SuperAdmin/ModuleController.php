<?php
namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index() { return response()->json(Module::all()); }

    public function store(Request $request) {
        $data = $request->validate(['name' => 'required|unique:modules', 'slug' => 'required|unique:modules']);
        return response()->json(Module::create($data), 201);
    }
}