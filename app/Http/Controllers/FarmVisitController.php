<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FarmVisit;

class FarmVisitController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'visitorName'     => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'phone'           => 'required|string|max:30',
            'visitDate'       => 'required|date',
            'visitTime'       => 'required|string',
            'groupSize'       => 'required|string',
            'visitType'       => 'required|string',
            'specialRequests' => 'nullable|string'
        ]);

        FarmVisit::create($validated);

        return response()->json(['message' => 'Booking received!'], 201);
    }
}
