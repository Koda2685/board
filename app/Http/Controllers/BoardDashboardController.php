<?php

namespace App\Http\Controllers;

use App\Services\GovernanceDashboardService;
use Illuminate\View\View;

class BoardDashboardController extends Controller
{
    /**
     * Display the read-only Board Governance Dashboard.
     */
    public function index(GovernanceDashboardService $governance): View
    {
        return view('board.dashboard', $governance->data());
    }
}