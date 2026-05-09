<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plant; 
use Illuminate\Support\Facades\Auth;

class PlantController extends Controller
{
    /**
     * Display the Dashboard.
     * Admin sees full stats; Staff sees operational stats.
     */
    public function index(Request $request)
    {
        $query = Plant::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $plants = $query->get();
        $lowStock = Plant::where('stock', '<=', 5)->get();

        // Check Role and return the correct view folder
        if (Auth::user()->role === 'admin') {
            return view('admin.dashboard', compact('plants', 'lowStock'));
        }
        
        return view('staff.dashboard', compact('plants', 'lowStock'));
    }

    /**
     * Show the form for creating a new plant.
     */
    public function create()
    {
        // Both roles can use the same Add form, but we check for a staff-specific one first
        if (view()->exists('staff.add-plant') && Auth::user()->role === 'staff') {
            return view('staff.add-plant');
        }
        return view('admin.add-plant');
    }

    /**
     * Store a newly created plant in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $plant = new Plant();
        $plant->name = $request->name;
        $plant->category = $request->category;
        $plant->price = $request->price;
        $plant->stock = $request->stock;

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads'), $imageName);
            $plant->image = $imageName;
        }

        $plant->save();

        return redirect()->route('dashboard')->with('success', 'New plant added to inventory!');
    }

    /**
     * Show the edit form.
     * Redirects to the staff-restricted edit view if the user is staff.
     */
    public function edit($id)
    {
        $plant = Plant::findOrFail($id);

        if (Auth::user()->role === 'admin') {
            return view('admin.edit-plant', compact('plant'));
        }

        return view('staff.edit-plant', compact('plant'));
    }

    /**
     * Update the plant details.
     */
    public function update(Request $request, $id)
    {
        $plant = Plant::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $plant->name = $request->name;
        $plant->category = $request->category;
        $plant->price = $request->price;
        $plant->stock = $request->stock;

        if ($request->hasFile('image')) {
            if($plant->image && file_exists(public_path('uploads/'.$plant->image))){
                unlink(public_path('uploads/'.$plant->image));
            }
            
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads'), $imageName);
            $plant->image = $imageName;
        }

        $plant->save();

        return redirect()->route('dashboard')->with('success', 'Plant details updated successfully!');
    }

    /**
     * Remove the plant (Admin Only).
     */
    public function destroy($id)
    {
        // Security check: Only Admin can delete
        if (Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $plant = Plant::findOrFail($id);

        if ($plant->image && file_exists(public_path('uploads/' . $plant->image))) {
            unlink(public_path('uploads/' . $plant->image));
        }

        $plant->delete();

        return redirect()->route('dashboard')->with('success', 'Plant successfully removed.');
    }

    /**
     * View the Full Inventory.
     */
    public function inventory(Request $request)
    {
        $query = Plant::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $plants = $query->get();

        if (Auth::user()->role === 'admin') {
            return view('admin.inventory', compact('plants'));
        }

        return view('staff.inventory', compact('plants'));
    }
}