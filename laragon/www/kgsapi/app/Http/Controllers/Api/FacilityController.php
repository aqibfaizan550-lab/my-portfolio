<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {
        return response()->json(Facility::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string',
            'color_class' => 'required|string',
        ]);

        $facility = Facility::create($validated);

        return response()->json([
            'message' => 'Facility added successfully!',
            'data' => $facility
        ], 201);
    }
}