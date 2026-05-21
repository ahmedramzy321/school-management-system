<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\StaffService;
use Illuminate\Http\Request;
use App\Models\Staff;

class StaffController extends Controller
{
    public function __construct(protected StaffService $service) {}

    public function index(Request $request)
    {
        $items = $this->service->list(15, $request->get('search'));
        return view('staff.index', compact('items'));
    }

    public function create() { return view('staff.create'); }

    public function store(Request $request)
    {
        $this->service->create($request->all());
        return redirect()->route('staff.index')->with('success', 'Staff created.');
    }

    public function show($id)
    {
        $item = $this->service->get($id);
        return view('staff.show', compact('item'));
    }

    public function edit($id)
    {
        $item = $this->service->get($id);
        return view('staff.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $this->service->update($id, $request->all());
        return redirect()->route('staff.index')->with('success', 'Staff updated.');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return redirect()->route('staff.index')->with('success', 'Staff deleted.');
    }
}
