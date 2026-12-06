<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $listings = \App\Models\VendorListing::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where('company_name', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15);

        return view('admin.dashboard', compact('listings', 'search'));
    }

    public function destroy($id)
    {
        $listing = \App\Models\VendorListing::findOrFail($id);

        // Delete associated images if any
        if ($listing->images) {
            $images = json_decode($listing->images, true);
            if (is_array($images)) {
                foreach ($images as $image) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($image);
                }
            }
        }

        $listing->delete();

        return redirect()->route('admin.dashboard.index')->with('success', 'Vendor listing deleted successfully.');
    }
}
