<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SubjectService;
use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function __construct(protected SubjectService $service) {}

    public function index(Request $request)
    {
        $items = $this->service->list(15, $request->get('search'));
        return view('subjects.index', compact('items'));
    }

    public function create() { return view('subjects.create'); }

    public function store(Request $request)
    {
        $this->service->create($request->all());
        return redirect()->route('subjects.index')->with('success', 'Subject created.');
    }

    public function show($id)
    {
        $item = $this->service->get($id);
        return view('subjects.show', compact('item'));
    }

    public function edit($id)
    {
        $item = $this->service->get($id);
        return view('subjects.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $this->service->update($id, $request->all());
        return redirect()->route('subjects.index')->with('success', 'Subject updated.');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return redirect()->route('subjects.index')->with('success', 'Subject deleted.');
    }
}
