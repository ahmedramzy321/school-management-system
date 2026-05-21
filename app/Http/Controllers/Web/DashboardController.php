<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $service) {}

    public function index()
    {
        return view('dashboard.index', [
            'stats'         => $this->service->stats(),
            'activities'    => $this->service->recentActivities(),
            'notifications' => $this->service->recentNotifications(),
        ]);
    }
}
