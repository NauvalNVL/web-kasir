<?php

namespace App\Http\Controllers\Admin;

use App\Features\Admin\Services\DashboardService;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService) {}

    public function index()
    {
        $data = $this->dashboardService->getStats();

        return view('admin.dashboard', $data);
    }
}
