<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\QueryConsoleService;
use App\Http\Requests\RunQueryRequest;

class QueryConsoleController extends Controller
{
    public function __construct(protected QueryConsoleService $service) {}

    public function index() { return view('query-console.index'); }

    public function run(RunQueryRequest $request)
    {
        $result = $this->service->execute(
            $request->input('sql'),
            $request->input('connection', 'mysql'),
            $request->user()?->id,
        );
        return response()->json($result);
    }
}
