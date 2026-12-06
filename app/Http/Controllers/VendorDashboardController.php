<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\VendorListing;

class VendorDashboardController extends Controller
{
    public function index()
    {
        $listings = Auth::user()->vendorListings;
        return view('vendor.dashboard', compact('listings'));
    }

    public function create()
    {
        return view('vendor.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|string',
            'company_name' => 'required|string|max:255',
            'price_from' => 'nullable|integer|min:1',
            'price_to' => 'nullable|integer|min:1|gte:price_from',
            'contact' => 'nullable|string',
            'social_media' => 'nullable|string|max:255',
            'state' => 'required|array|min:1',
            'state.*' => 'string',
            'description' => ['nullable', 'string', function ($attribute, $value, $fail) {
                if (str_word_count($value) > 100) {
                    $fail('The '.$attribute.' must not exceed 100 words.');
                }
            }],
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|max:2048',
        ]);

        if (!empty($data['description'])) {
            $data['description'] = trim($data['description']);
        }

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('listings', 'public');
            }
        }
        $data['images'] = $imagePaths;

        Auth::user()->vendorListings()->create($data);

        return redirect()->route('vendor.dashboard.index')->with('success', 'Listing created successfully.');
    }

    public function edit($id)
    {
        $listing = Auth::user()->vendorListings()->findOrFail($id);
        return view('vendor.edit', compact('listing'));
    }

    public function update(Request $request, $id)
    {
        $listing = Auth::user()->vendorListings()->findOrFail($id);

        $data = $request->validate([
            'category' => 'required|string',
            'company_name' => 'required|string|max:255',
            'price_from' => 'nullable|integer|min:1',
            'price_to' => 'nullable|integer|min:1|gte:price_from',
            'contact' => 'nullable|string',
            'social_media' => 'nullable|string|max:255',
            'state' => 'required|array|min:1',
            'state.*' => 'string',
            'description' => ['nullable', 'string', function ($attribute, $value, $fail) {
                if (str_word_count($value) > 100) {
                    $fail('The '.$attribute.' must not exceed 100 words.');
                }
            }],
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|max:2048',
        ]);

        if (!empty($data['description'])) {
            $data['description'] = trim($data['description']);
        }

        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('listings', 'public');
            }
            $data['images'] = $imagePaths;

            if (is_array($listing->images)) {
                foreach ($listing->images as $oldImage) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($oldImage);
                }
            }
        }

        $listing->update($data);

        return redirect()->route('vendor.dashboard.index')->with('success', 'Listing updated successfully.');
    }

    public function destroy($id)
    {
        Auth::user()->vendorListings()->findOrFail($id)->delete();
        return redirect()->route('vendor.dashboard.index')->with('success', 'Listing deleted.');
    }
}

