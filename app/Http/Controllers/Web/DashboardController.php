<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $websites = $request->user()
            ->websites()
            ->latest()
            ->paginate(10);

        return view('dashboard', compact('websites'));
    }
}
