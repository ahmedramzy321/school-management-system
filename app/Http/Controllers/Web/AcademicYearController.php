<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AcademicYearService;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcademicYearController extends Controller
{
    public function __construct(protected AcademicYearService $service) {}

    public function index(Request $request)
    {
        $items = $this->service->list(15, $request->get('search'));
        return view('academic-years.index', compact('items'));
    }
    public function create()  { return view('academic-years.create'); }
    public function store(Request $r) { $this->service->create($r->all()); return redirect()->route('academic-years.index')->with('success','Created.'); }
    public function show($id) { return view('academic-years.show', ['item' => $this->service->get($id)]); }
    public function edit($id) { return view('academic-years.edit', ['item' => $this->service->get($id)]); }
    public function update(Request $r, $id) { $this->service->update($id, $r->all()); return redirect()->route('academic-years.index')->with('success','Updated.'); }
    public function destroy($id) { $this->service->delete($id); return redirect()->route('academic-years.index')->with('success','Deleted.'); }

    public function activate(AcademicYear $academicYear)
    {
        DB::transaction(function () use ($academicYear) {
            AcademicYear::where('id','!=',$academicYear->id)->update(['is_active' => false, 'is_current' => false]);
            $academicYear->update(['is_active' => true, 'is_current' => true, 'status' => 'active']);
        });
        return back()->with('success','Academic year activated.');
    }
}
