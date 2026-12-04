<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(Auth::id());

        $bookings = $user->bookings()
            ->where('status', '!=', 'cancelled')
            ->latest()
            ->get();

        return view('user.dashboard.index', compact('bookings'));
    }
}