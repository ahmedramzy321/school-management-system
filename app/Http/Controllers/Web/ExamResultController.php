<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ExamResult;
use Illuminate\Http\Request;

class ExamResultController extends Controller
{
    public function index() { return view('exam-results.index'); }
    public function create() { return view('exam-results.create'); }
    public function store(Request $r) { return redirect()->route('exam-results.index'); }
    public function show($id)
    {
        $examResult = ExamResult::with(['exam', 'student'])->findOrFail($id);
        return view('exam-results.show', compact('examResult'));
    }

    public function edit($id)
    {
        $examResult = ExamResult::findOrFail($id);
        return view('exam-results.edit', compact('examResult'));
    }
    public function update(Request $r, $id) { return redirect()->route('exam-results.index'); }
    public function destroy($id) { return redirect()->route('exam-results.index'); }
}
