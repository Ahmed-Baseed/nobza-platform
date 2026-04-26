<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Show the SaaS landing page.
     */
    public function index()
    {
        $plans = Plan::active()->ordered()->get();
        return view('landing', compact('plans'));
    }
}
