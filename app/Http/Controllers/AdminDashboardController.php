<?php

namespace App\Http\Controllers;

use App\Services\GovernanceDashboardService;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin governance dashboard.
     */
    public function index(GovernanceDashboardService $governance): View
    {
        return view('admin.dashboard', $governance->data());
    }
}