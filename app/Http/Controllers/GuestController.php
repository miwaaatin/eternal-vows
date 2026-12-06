<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->query('search');
        $selectedGroup = $request->query('group', 'All');

        // 1. Fetch the guests based on search and group filters
        $guests = $user->guests()
            ->when($selectedGroup !== 'All', function ($query) use ($selectedGroup) {
                return $query->where('group', $selectedGroup);
            })
            ->when($search, function ($query) use ($search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->get();

        // 2. AJAX Check: If searching, return ONLY the table rows
        if ($request->ajax()) {
            return view('partials.guest-rows', compact('guests'))->render();
        }

        // 3. Calculate top box statistics for normal page load
        $allGuests = $user->guests()->get();
        $totalInvited = $allGuests->sum('pax'); 
        $confirmedComing = $allGuests->where('rsvp_status', 'Attending')->sum('pax');
        $suggestedOrder = ceil($totalInvited * 1.2); // 20% buffer

        return view('guests', compact(
            'guests', 
            'totalInvited', 
            'confirmedComing', 
            'suggestedOrder', 
            'selectedGroup'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'group' => "required|in:Bride's Side,Groom's Side",
            'pax' => 'required|integer|min:1',
            'invitation_status' => 'required|in:Yes,No',
            'rsvp_status' => 'required|in:Attending,Pending,Declined',
        ]);

        Auth::user()->guests()->create($request->all());

        return back()->with('status', 'Guest added successfully!');
    }

    // ADDED THIS: The update method to make Edit work
    public function update(Request $request, $id)
    {
        $guest = Auth::user()->guests()->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'group' => "required|in:Bride's Side,Groom's Side",
            'pax' => 'required|integer|min:1',
            'invitation_status' => 'required|in:Yes,No',
            'rsvp_status' => 'required|in:Attending,Pending,Declined',
        ]);

        $guest->update($request->all());

        return back()->with('status', 'Guest updated successfully!');
    }

    public function destroy($id)
    {
        $guest = Auth::user()->guests()->findOrFail($id);
        $guest->delete();

        return back()->with('status', 'Guest removed.');
    }
}