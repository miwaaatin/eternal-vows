<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VendorListing;

class DirectoryController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $location = $request->query('location');
        
        $query = VendorListing::query();

        if ($category !== null && strtolower($category) !== 'all') {
            $query->where('category', $category);
        }
        
        if ($location) {
            $query->where('state', 'like', '%' . $location . '%');
        }

        $listings = $query->get();

        return view('directory.index', compact('listings', 'category', 'location'));
    }
}
