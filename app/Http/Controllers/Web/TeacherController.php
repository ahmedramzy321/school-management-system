<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\TeacherService;
use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function __construct(protected TeacherService $service) {}

    public function index(Request $request)
    {
        $items = $this->service->list(15, $request->get('search'));
        return view('teachers.index', compact('items'));
    }

    public function create() { return view('teachers.create'); }

    public function store(Request $request)
    {
        $this->service->create($request->all());
        return redirect()->route('teachers.index')->with('success', 'Teacher created.');
    }

    public function show($id)
    {
        $item = $this->service->get($id);
        return view('teachers.show', compact('item'));
    }

    public function edit($id)
    {
        $item = $this->service->get($id);
        return view('teachers.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $this->service->update($id, $request->all());
        return redirect()->route('teachers.index')->with('success', 'Teacher updated.');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted.');
    }
}
