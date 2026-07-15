<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return view('admin.dashboard', [
                'clientCount' => \App\Models\User::where('role', 'cliente')->count(),
            ]);
        }

        return view('client.dashboard');
    }
}
