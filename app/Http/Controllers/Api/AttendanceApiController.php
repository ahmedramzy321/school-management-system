<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AttendanceService;
use App\Http\Resources\AttendanceResource;
use Illuminate\Http\Request;

class AttendanceApiController extends Controller
{
    public function __construct(protected AttendanceService $service) {}

    public function index(Request $request)
    {
        return AttendanceResource::collection($this->service->list($request->integer('per_page',15), $request->get('search')));
    }
    public function store(Request $request)        { return new AttendanceResource($this->service->create($request->all())); }
    public function show($id)                      { return new AttendanceResource($this->service->get($id)); }
    public function update(Request $request, $id)  { return new AttendanceResource($this->service->update($id, $request->all())); }
    public function destroy($id)                   { return response()->json(['deleted' => $this->service->delete($id)]); }
}
