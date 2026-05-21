<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;

class DashboardApiController extends Controller
{
    public function __construct(protected DashboardService $service) {}
    public function stats() { return response()->json($this->service->stats()); }
}
