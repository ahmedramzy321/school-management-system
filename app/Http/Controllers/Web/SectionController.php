<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index() { return view('sections.index'); }
    public function create() { return view('sections.create'); }
    public function store(Request $r) { return redirect()->route('sections.index'); }
    public function show($id)
    {
        $section = Section::with('classroom')->withCount('students')->findOrFail($id);
        return view('sections.show', compact('section'));
    }
    public function edit($id)
    {
        $section = Section::findOrFail($id);
        return view('sections.edit', compact('section'));
    }
    public function update(Request $r, $id) { return redirect()->route('sections.index'); }
    public function destroy($id) { return redirect()->route('sections.index'); }
}
