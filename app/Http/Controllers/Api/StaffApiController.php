<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StaffService;
use App\Http\Resources\StaffResource;
use Illuminate\Http\Request;

class StaffApiController extends Controller
{
    public function __construct(protected StaffService $service) {}

    public function index(Request $request)
    {
        return StaffResource::collection($this->service->list($request->integer('per_page',15), $request->get('search')));
    }
    public function store(Request $request)        { return new StaffResource($this->service->create($request->all())); }
    public function show($id)                      { return new StaffResource($this->service->get($id)); }
    public function update(Request $request, $id)  { return new StaffResource($this->service->update($id, $request->all())); }
    public function destroy($id)                   { return response()->json(['deleted' => $this->service->delete($id)]); }
}
