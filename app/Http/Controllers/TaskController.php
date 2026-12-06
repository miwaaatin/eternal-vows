<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $weddingDate = $user->wedding_date ? Carbon::parse($user->wedding_date) : now();

        $defaultTasks = $this->defaultTasks();
        $expectedTaskCount = collect($defaultTasks)->map(fn ($items) => count($items))->sum();
        $tasks = $user->tasks()->get();

        // 1. Create default tasks if user is new
        if ($tasks->count() === 0) {
            foreach ($defaultTasks as $categoryKey => $items) {
                $dueDate = $this->dueDateForCategory($categoryKey, $weddingDate);
                foreach ($items as $item) {
                    $user->tasks()->create([
                        'item' => $item,
                        'category' => $categoryKey,
                        'status' => 'Not Yet',
                        'due_date' => $dueDate,
                    ]);
                }
            }
            $tasks = $user->tasks()->get();
        }

        /* SECTION 2 REMOVED: 
           We no longer force sync dates here so that your manual tasks 
           like "Goodies Booking" keep the date you actually typed!
        */

        // 3. Filtering and Progress logic
        $selectedCategory = $request->query('category', 'all');
        if ($selectedCategory === 'all') {
            $tasks = $user->tasks()->orderBy('due_date', 'asc')->get();
        } else {
            $tasks = $user->tasks()->where('category', $selectedCategory)->get();
        }

        $allTasks = $user->tasks()->get();
        $progress = $allTasks->count() > 0 ? round(($allTasks->where('status', 'Completed')->count() / $allTasks->count()) * 100) : 0;

        return view('checklist', compact('tasks', 'progress', 'selectedCategory'));
    }


public function store(Request $request)
{
    $user = Auth::user();
    
    // Validate that due_date is not after the wedding date
    if ($user->wedding_date) {
        $request->validate([
            'item' => 'required|string|max:255',
            'due_date' => 'required|date|before_or_equal:' . Carbon::parse($user->wedding_date)->format('Y-m-d'),
        ], [
            'due_date.before_or_equal' => 'Task due date cannot be later than your set wedding date.',
        ]);
    } else {
        $request->validate([
            'item' => 'required|string|max:255',
            'due_date' => 'required|date',
        ]);
    }

    // 1. Set dates to start of day for clean math (ignoring hours/minutes)
    $weddingDate = Carbon::parse($user->wedding_date)->startOfDay();
    $dueDate = Carbon::parse($request->due_date)->startOfDay();

    // 2. Determine category based on distance from wedding
    $diffInDays = $dueDate->diffInDays($weddingDate, false);
    $monthDiff = $dueDate->diffInMonths($weddingDate);

    if ($dueDate->equalTo($weddingDate)) {
        $category = 'd_day';
    } elseif ($diffInDays > 0 && $diffInDays <= 7) {
        $category = '1_week';
    } elseif ($diffInDays > 7 && $diffInDays <= 31) {
        $category = '1_month';
    } elseif ($monthDiff <= 3) {
        $category = '3_months';
    } elseif ($monthDiff <= 6) {
        $category = '6_months';
    } elseif ($monthDiff <= 9) {
        $category = '9_months';
    } else {
        $category = '12_months';
    }

    $user->tasks()->create([
        'item' => $request->item,
        'due_date' => $request->due_date,
        'category' => $category,
        'status' => 'Not Yet',
    ]);

    return redirect()->route('checklist.index', ['category' => $category]);
}

public function update(Request $request, $id)
{
    $task = Auth::user()->tasks()->findOrFail($id);
    $user = Auth::user();
    
    // Validate that due_date is not after the wedding date
    if ($user->wedding_date) {
        $request->validate([
            'due_date' => 'required|date|before_or_equal:' . Carbon::parse($user->wedding_date)->format('Y-m-d'),
        ], [
            'due_date.before_or_equal' => 'Task due date cannot be later than your set wedding date.',
        ]);
    } else {
        $request->validate([
            'due_date' => 'required|date',
        ]);
    }

    // Logic to recalculate category if the date was changed during Edit
    $weddingDate = Carbon::parse($user->wedding_date)->startOfDay();
    $dueDate = Carbon::parse($request->due_date)->startOfDay();
    $diffInDays = $dueDate->diffInDays($weddingDate, false);
    $monthDiff = $dueDate->diffInMonths($weddingDate);

    if ($dueDate->equalTo($weddingDate)) {
        $newCategory = 'd_day';
    } elseif ($diffInDays > 0 && $diffInDays <= 7) {
        $newCategory = '1_week';
    } elseif ($diffInDays > 7 && $diffInDays <= 31) {
        $newCategory = '1_month';
    } elseif ($monthDiff <= 3) {
        $newCategory = '3_months';
    } elseif ($monthDiff <= 6) {
        $newCategory = '6_months';
    } elseif ($monthDiff <= 9) {
        $newCategory = '9_months';
    } else {
        $newCategory = '12_months';
    }

    $task->update([
        'status' => $request->status,
        'due_date' => $request->due_date,
        'category' => $newCategory, // Move task to new tab if date changed
    ]);

    return redirect()->route('checklist.index', ['category' => $newCategory])
                     ->with('status', 'Task updated and moved to ' . $newCategory);
}
    private function dueDateForCategory(string $category, Carbon $weddingDate): Carbon
    {
        return match ($category) {
            '12_months' => $weddingDate->copy()->subMonths(12),
            '9_months'  => $weddingDate->copy()->subMonths(9),
            '6_months'  => $weddingDate->copy()->subMonths(6),
            '3_months'  => $weddingDate->copy()->subMonths(3),
            '1_month'   => $weddingDate->copy()->subMonth(),
            '1_week'    => $weddingDate->copy()->subWeek(),
            'd_day'     => $weddingDate->copy(),
            default     => $weddingDate->copy(),
        };
    }

    private function defaultTasks(): array
    {
        return [
            '12_months' => ['Fix wedding date & venue', 'Set overall wedding budget', 'Book Marriage Course', 'Create initial guest list', 'Research & book Caterer'],
            '9_months'  => ['Hire Photo & Videographer', 'Select wedding theme', 'Search for wedding attire', 'Book Makeup Artist (MUA)', 'Confirm Pelamin & Decor'],
            '6_months'  => ['Order wedding rings', 'Finalize Guest List names', 'Order wedding invitations', 'Book Henna & Spa', 'Choose Door Gifts'],
            '3_months'  => ['Submit Marriage Application', 'Attend outfit fitting', 'Finalize menu with caterer', 'Send out invitations', 'Medical check & HIV test'],
            '1_month'   => ['Confirm final RSVP count', 'Follow up with vendors', 'Prepare Hantaran items', 'Finalize seating plan', 'Pack Emergency Kit'],
            '1_week'    => ['Final outfit fitting', 'Pick up wedding attire', 'Confirm guest list', 'Rehearse ceremony', 'Confirm vendor arrival'],
            'd_day'     => ['Eat healthy breakfast', 'Check rings and documents', 'Start makeup early', 'Distribute vendor payments', 'Relax and enjoy!'],
        ];
    }


    public function destroy($id)
    {
        $task = Auth::user()->tasks()->where('user_id', Auth::id())->findOrFail($id);
        $task->delete();
        return back()->with('status', 'Task removed.');
    }
}