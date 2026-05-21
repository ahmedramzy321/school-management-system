<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ExamService;
use Illuminate\Http\Request;
use App\Models\Exam;

class ExamController extends Controller
{
    public function __construct(protected ExamService $service) {}

    public function index(Request $request)
    {
        $items = $this->service->list(15, $request->get('search'));
        return view('exams.index', compact('items'));
    }

    public function create() { return view('exams.create'); }

    public function store(Request $request)
    {
        $this->service->create($request->all());
        return redirect()->route('exams.index')->with('success', 'Exam created.');
    }

    public function show($id)
    {
        $item = $this->service->get($id);
        return view('exams.show', compact('item'));
    }

    public function edit($id)
    {
        $item = $this->service->get($id);
        return view('exams.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $this->service->update($id, $request->all());
        return redirect()->route('exams.index')->with('success', 'Exam updated.');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return redirect()->route('exams.index')->with('success', 'Exam deleted.');
    }
}
