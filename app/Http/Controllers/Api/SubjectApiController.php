<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SubjectService;
use App\Http\Resources\SubjectResource;
use Illuminate\Http\Request;

class SubjectApiController extends Controller
{
    public function __construct(protected SubjectService $service) {}

    public function index(Request $request)
    {
        return SubjectResource::collection($this->service->list($request->integer('per_page',15), $request->get('search')));
    }
    public function store(Request $request)        { return new SubjectResource($this->service->create($request->all())); }
    public function show($id)                      { return new SubjectResource($this->service->get($id)); }
    public function update(Request $request, $id)  { return new SubjectResource($this->service->update($id, $request->all())); }
    public function destroy($id)                   { return response()->json(['deleted' => $this->service->delete($id)]); }
}
