<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
public function index(Request $request)
{
    $user = Auth::user();
    if ($user->role === 'vendor') {
        return redirect()->route('vendor.dashboard.index');
    }
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard.index');
    }

    $now = Carbon::now();
    $weddingDate = $user->wedding_date;

    // 1. Countdown Logic
    $countdown = ['months' => 0, 'days' => 0, 'hours' => 0, 'minutes' => 0, 'total_days' => 0];
    if ($weddingDate) {
        $weddingCarbon = Carbon::parse($weddingDate);
        if ($weddingCarbon->isFuture()) {
            $diff = $now->diff($weddingCarbon);
            $countdown['total_days'] = (int) $now->diffInDays($weddingCarbon);
            $countdown['months'] = $diff->m;
            $countdown['days'] = $diff->d;
            $countdown['hours'] = $diff->h;
            $countdown['minutes'] = $diff->i;
        }
    }

    // 2. Checklist Progress
    $tasks = $user->tasks()->get();
    $overallProgress = $tasks->count() > 0 
        ? round(($tasks->where('status', 'Completed')->count() / $tasks->count()) * 100) 
        : 0;

    // 3. Savings Progress (New!)
    $totalSaved = $user->savings()->sum('bank_in') - $user->savings()->sum('withdraw');
    $goal = $user->saving_goal > 0 ? $user->saving_goal : 50000;
    $savingsProgress = round(($totalSaved / $goal) * 100);

    // 4. Reminders
    $reminders = $user->tasks()
        ->where('status', '!=', 'Completed')
        ->orderBy('due_date', 'asc')
        ->take(3)
        ->get();

    return view('dashboard', compact('user', 'countdown', 'overallProgress', 'savingsProgress', 'totalSaved', 'reminders'));
}
}
