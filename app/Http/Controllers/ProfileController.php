<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller {
    public function edit() {
        return view('profile'); 
    }

    public function update(Request $request) {
        $user = Auth::user();

        $request->validate([
            'name' => 'nullable|string|max:255',
            'bride_name' => 'nullable|string|max:255',
            'groom_name' => 'nullable|string|max:255',
            'wedding_date' => 'nullable|date',
            'saving_goal' => 'nullable|numeric|min:1',
        ]);

        if ($request->has('name')) {
            $user->name = $request->name;
        }

        // Direct assignment is safer for a sprint
        $user->bride_name = $request->bride_name;
        $user->groom_name = $request->groom_name;
        $user->wedding_date = $request->wedding_date;
        $user->saving_goal = $request->saving_goal;
        
        $user->save();

        return redirect()->route('profile.edit')->with('status', 'Profile Updated Successfully!');
    }
}

