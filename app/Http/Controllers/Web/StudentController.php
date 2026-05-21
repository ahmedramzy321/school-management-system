<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\StudentService;
use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function __construct(protected StudentService $service) {}

    public function index(Request $request)
    {
        $items = $this->service->list(15, $request->get('search'));
        return view('students.index', compact('items'));
    }

    public function create() { return view('students.create'); }

    public function store(Request $request)
    {
        $this->service->create($request->all());
        return redirect()->route('students.index')->with('success', 'Student created.');
    }

    public function show($id)
    {
        $item = $this->service->get($id);
        return view('students.show', compact('item'));
    }

    public function edit($id)
    {
        $item = $this->service->get($id);
        return view('students.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $this->service->update($id, $request->all());
        return redirect()->route('students.index')->with('success', 'Student updated.');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return redirect()->route('students.index')->with('success', 'Student deleted.');
    }
}
