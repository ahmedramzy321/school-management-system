<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StudentService;
use App\Http\Resources\StudentResource;
use Illuminate\Http\Request;

class StudentApiController extends Controller
{
    public function __construct(protected StudentService $service) {}

    public function index(Request $request)
    {
        return StudentResource::collection($this->service->list($request->integer('per_page',15), $request->get('search')));
    }
    public function store(Request $request)        { return new StudentResource($this->service->create($request->all())); }
    public function show($id)                      { return new StudentResource($this->service->get($id)); }
    public function update(Request $request, $id)  { return new StudentResource($this->service->update($id, $request->all())); }
    public function destroy($id)                   { return response()->json(['deleted' => $this->service->delete($id)]); }
}
