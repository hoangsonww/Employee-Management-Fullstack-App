<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController as ApiDashboardController;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly ApiDashboardController $apiDashboard) {}

    public function index(Request $request)
    {
        $payload = json_decode($this->apiDashboard->__invoke($request)->getContent(), true);

        return view('hr.dashboard', ['dashboard' => $payload]);
    }
}