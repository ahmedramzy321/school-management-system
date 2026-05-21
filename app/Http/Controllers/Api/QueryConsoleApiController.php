<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\QueryConsoleService;
use App\Http\Requests\RunQueryRequest;

class QueryConsoleApiController extends Controller
{
    public function __construct(protected QueryConsoleService $service) {}

    public function run(RunQueryRequest $request)
    {
        return response()->json($this->service->execute(
            $request->input('sql'),
            $request->input('connection', 'mysql'),
            $request->user()?->id,
        ));
    }
}
