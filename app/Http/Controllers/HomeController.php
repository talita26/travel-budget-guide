<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Handle home page - redirect based on user role
     */
    public function index()
    {
        // Jika user tidak login, tampilkan halaman public home
        if (!auth()->check()) {
            return view('home');
        }

        // Jika user adalah admin, redirect ke admin dashboard
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Jika user adalah regular user, tampilkan halaman user home
        return view('user.home');
    }
}
