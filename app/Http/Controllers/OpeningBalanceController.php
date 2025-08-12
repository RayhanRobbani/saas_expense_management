<?php

namespace App\Http\Controllers;

use App\Models\OpeningBalance;
use Illuminate\Http\Request;

class OpeningBalanceController extends Controller
{
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        if ($request->ajax()) {
            if (OpeningBalance::updateOrCreate(['user_id' => business_id(), 'date' => $request->date], ['amount' => $request->amount])) {
                return response()->json(['success' => 'Opening Balance updated successfully']);
            }
            
            return response()->json(['error' => 'Something went wrong, please try again!']);
        }
    }
}
