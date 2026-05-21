<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TeacherService;
use App\Http\Resources\TeacherResource;
use Illuminate\Http\Request;

class TeacherApiController extends Controller
{
    public function __construct(protected TeacherService $service) {}

    public function index(Request $request)
    {
        return TeacherResource::collection($this->service->list($request->integer('per_page',15), $request->get('search')));
    }
    public function store(Request $request)        { return new TeacherResource($this->service->create($request->all())); }
    public function show($id)                      { return new TeacherResource($this->service->get($id)); }
    public function update(Request $request, $id)  { return new TeacherResource($this->service->update($id, $request->all())); }
    public function destroy($id)                   { return response()->json(['deleted' => $this->service->delete($id)]); }
}
