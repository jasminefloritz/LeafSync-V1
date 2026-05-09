<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plant;
use App\Models\Sale;
use Illuminate\Support\Facades\Auth;

class SalesController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate the request
        $request->validate([
            'plant_id' => 'required|exists:plants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $plant = Plant::findOrFail($request->plant_id);

        // 2. Check if there is enough stock
        if ($plant->stock < $request->quantity) {
            return redirect()->back()->with('error', 'Not enough stock available!');
        }

        // 3. Calculate total price
        $totalPrice = $plant->price * $request->quantity;

        // 4. Record the Sale (For Admin Reports)
        Sale::create([
            'plant_id' => $plant->id,
            'user_id' => Auth::id(), // Records which staff/admin is logged in
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
        ]);

        // 5. AUTOMATIC STOCK DEDUCTION
        $plant->stock -= $request->quantity;
        $plant->save();

        return redirect()->route('dashboard')->with('success', "Sale completed! Stock reduced for {$plant->name}.");
    }
}