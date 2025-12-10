<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        $totalDestinations = Destination::count();
        $destinations = Destination::latest()->paginate(10);

        return view('admin.dashboard', compact('totalDestinations', 'destinations'));
    }
}
