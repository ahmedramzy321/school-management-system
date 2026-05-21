<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index() { return view('classrooms.index'); }
    public function create() { return view('classrooms.create'); }
    public function store(Request $r) { return redirect()->route('classrooms.index'); }
    public function show($id)
    {
        $classroom = Classroom::withCount('sections')->findOrFail($id);
        return view('classrooms.show', compact('classroom'));
    }

    public function edit($id)
    {
        $classroom = Classroom::findOrFail($id);
        return view('classrooms.edit', compact('classroom'));
    }
    public function update(Request $r, $id) { return redirect()->route('classrooms.index'); }
    public function destroy($id) { return redirect()->route('classrooms.index'); }
}
