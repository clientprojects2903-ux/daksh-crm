<?php

namespace App\Http\Controllers\SalesManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SalesDashboardController extends Controller
{
    public function index()
    {
        return view('salesmanager.dashboard');
    }
}