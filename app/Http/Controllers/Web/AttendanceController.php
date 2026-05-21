<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    public function __construct(protected AttendanceService $service) {}

    public function index(Request $request)
    {
        $items = $this->service->list(15, $request->get('search'));
        return view('attendance.index', compact('items'));
    }

    public function create() { return view('attendance.create'); }

    public function store(Request $request)
    {
        $this->service->create($request->all());
        return redirect()->route('attendance.index')->with('success', 'Attendance created.');
    }

    public function show($id)
    {
        $item = $this->service->get($id);
        return view('attendance.show', compact('item'));
    }

    public function edit($id)
    {
        $item = $this->service->get($id);
        return view('attendance.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $this->service->update($id, $request->all());
        return redirect()->route('attendance.index')->with('success', 'Attendance updated.');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return redirect()->route('attendance.index')->with('success', 'Attendance deleted.');
    }
}
