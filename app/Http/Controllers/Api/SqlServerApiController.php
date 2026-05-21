<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SqlServerSyncService;
use App\Models\SyncLog;

class SqlServerApiController extends Controller
{
    public function __construct(protected SqlServerSyncService $service) {}

    public function test()     { return response()->json($this->service->testConnection()); }
    public function students() { return response()->json($this->service->fetchStudents()); }
    public function teachers() { return response()->json($this->service->fetchTeachers()); }
    public function sync()     { return response()->json($this->service->syncStudents()); }
    public function logs()     { return response()->json(SyncLog::latest()->limit(100)->get()); }
}
