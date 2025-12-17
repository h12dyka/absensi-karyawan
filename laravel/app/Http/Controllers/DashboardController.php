<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendens;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $userId = auth()->id();
        $today = now()->toDateString();
        
        // Ambil data absensi hari ini
        $todayAttendens = Attendens::where('user_id', auth()->id())
            ->whereDate('checkIn_time', $today)
            ->first();
        
        $recentAttendens = Attendens::where('user_id', $userId)
            ->where('checkIn_time', '>=', now()->subDays(7))
            ->orderBy('checkOut_time', 'desc')
            ->get();

        return view('dashboard.index', compact('todayAttendens', 'recentAttendens'));
    }
}
