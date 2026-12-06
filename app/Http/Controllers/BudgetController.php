<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Saving;
use App\Models\WeddingBudget;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BudgetController extends Controller
{
    public function index() {
        return view('budget');
    }

    // --- SAVINGS METHODS ---

    public function showSavings()
    {
        $user = Auth::user();
        $savings = $user->savings()->orderBy('date', 'desc')->get();
        
        $targetGoal = $user->saving_goal ?? 0;
        $totalSavings = $savings->sum('bank_in') - $savings->sum('withdraw');
        
        $balance = $targetGoal - $totalSavings;
        $totals = ['in' => $totalSavings]; 

        return view('savings', compact('savings', 'totals', 'balance'));
    }

    public function storeSaving(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'financed_by' => 'required|string',
            'bank_in' => 'nullable|numeric|min:1',
            'withdraw' => 'nullable|numeric|min:1',
            'remark' => 'nullable|string',
        ]);

        Auth::user()->savings()->create([
            'date' => $request->date,
            'financed_by' => $request->financed_by,
            'bank_in' => $request->bank_in ?? 0,
            'withdraw' => $request->withdraw ?? 0,
            'remark' => $request->remark,
        ]);

        return back()->with('status', 'Saving Entry Added!');
    }

    public function updateSaving(Request $request, $id)
    {
        $saving = Auth::user()->savings()->findOrFail($id);
        $saving->update($request->all());
        return back()->with('status', 'Entry updated!');
    }

    public function destroySaving($id)
    {
        $saving = Auth::user()->savings()->findOrFail($id);
        $saving->delete();
        return back()->with('status', 'Entry deleted!');
    }

    // --- WEDDING BUDGET METHODS ---

    public function showBudget() {
        $user = Auth::user();
        $budgets = $user->wedding_budgets()->get();
        
        $savings = $user->savings()->get();
        $totalSavings = $savings->sum('bank_in') - $savings->sum('withdraw');
        
        $totals = [
            'est' => $budgets->sum('budget_estimate'),
            'act' => $budgets->sum('actual_cost'),
            'paid' => $budgets->sum('amount_paid'),
        ];
        
        $outstanding = $totals['act'] - $totals['paid'];

        // Find the next upcoming payment due date
        $due_payment = $budgets->where('due_date', '>=', now())
                               ->sortBy('due_date')
                               ->first()->due_date ?? 'No date set';

        if ($due_payment !== 'No date set') {
            $due_payment = Carbon::parse($due_payment)->format('d/m/Y');
        }

        return view('wedding', compact('budgets', 'totals', 'outstanding', 'due_payment', 'totalSavings'));
    }
        public function storeBudget(Request $request) {
            $data = $request->all();
            $data['date'] = now(); 

            if($request->hasFile('attachments')) {
                $files = [];
                foreach($request->file('attachments') as $file) {
                    if (count($files) < 5) {
                        $files[] = $file->store('budget_files', 'public');
                    }
                }
                // Save the raw array. Laravel Model will cast it to JSON for you.
                $data['attachments'] = $files; 
            }
            
            Auth::user()->wedding_budgets()->create($data);
            return back();
        }

    // ADD THESE: For Wedding Budget Edit & Delete
    public function updateBudget(Request $request, $id)
    {
        $request->validate([
            'item' => 'required|string|max:255',
            'budget_estimate' => 'required|numeric|min:0',
            'actual_cost' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
            'remark' => 'nullable|string',
            'attachments.*' => 'nullable|file|max:5120' // 5MB max
        ]);

        $budget = Auth::user()->wedding_budgets()->findOrFail($id);

        // 1. Handle normal fields
        $data = $request->only(['item', 'budget_estimate', 'actual_cost', 'amount_paid', 'due_date', 'remark']);

        // 2. Handle Attachments (Max 5 total)
        if ($request->hasFile('attachments')) {
            $rawAttachments = $budget->attachments;
            
            // Handle double encoded JSON if it exists
            if (is_string($rawAttachments)) {
                $decoded = json_decode($rawAttachments, true);
                if (is_array($decoded)) {
                    $rawAttachments = $decoded;
                }
            }
            
            $existingFiles = is_array($rawAttachments) ? $rawAttachments : [];
            $flatFiles = [];
            
            // Flatten any nested arrays (e.g., if it was stored as [["path"]])
            foreach ($existingFiles as $ef) {
                if (is_string($ef)) {
                    $flatFiles[] = $ef;
                } elseif (is_array($ef) && isset($ef[0]) && is_string($ef[0])) {
                    $flatFiles[] = $ef[0];
                }
            }
            
            foreach ($request->file('attachments') as $file) {
                if ($file->isValid() && count($flatFiles) < 5) {
                    $flatFiles[] = $file->store('budget_files', 'public');
                }
            }
            
            $data['attachments'] = $flatFiles; 
        }

            $budget->update($data);

            return back()->with('status', 'Budget updated successfully!');
        }

    public function destroyBudget($id)
    {
        $budget = Auth::user()->wedding_budgets()->findOrFail($id);
        $budget->delete();
        return back()->with('status', 'Budget item deleted!');
    }
}

