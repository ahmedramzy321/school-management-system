<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AcademicYearService;
use App\Http\Resources\AcademicYearResource;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcademicYearApiController extends Controller
{
    public function __construct(protected AcademicYearService $service) {}

    public function index(Request $request) { return AcademicYearResource::collection($this->service->list($request->integer('per_page', 15))); }
    public function store(Request $request) { return new AcademicYearResource($this->service->create($request->all())); }
    public function show($id)               { return new AcademicYearResource($this->service->get($id)); }
    public function update(Request $r, $id) { return new AcademicYearResource($this->service->update($id, $r->all())); }
    public function destroy($id)            { return response()->json(['deleted' => $this->service->delete($id)]); }

    public function activate(AcademicYear $academicYear)
    {
        DB::transaction(function () use ($academicYear) {
            AcademicYear::where('id','!=',$academicYear->id)->update(['is_active'=>false,'is_current'=>false]);
            $academicYear->update(['is_active'=>true,'is_current'=>true,'status'=>'active']);
        });
        return new AcademicYearResource($academicYear->fresh());
    }
}
