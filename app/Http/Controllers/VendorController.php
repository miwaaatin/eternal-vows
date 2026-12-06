<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
        public function index() {
            $vendors = Auth::user()->vendors()->get()->groupBy('category');
            return view('vendors', compact('vendors')); 
        }

    public function store(Request $request) {
        $data = $request->validate([
            'category' => 'required',
            'company_name' => 'required',
            'quotation' => 'required|numeric|min:1',
            'deposit' => 'required|numeric|min:1',
            'included' => 'nullable',
            'contact' => 'required',
        ]);

        Auth::user()->vendors()->create($data);
        return back();
    }

        public function select($id) {
            $vendor = Auth::user()->vendors()->findOrFail($id);
            // Unselect others in same category
            Auth::user()->vendors()->where('category', $vendor->category)->update(['is_selected' => false]);
            $vendor->update(['is_selected' => true]);
            return back();
        }

        public function destroy($id) {
            Auth::user()->vendors()->findOrFail($id)->delete();
            return back();
        }
}


