<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClassItem;
use Illuminate\Http\Request;

class ClassItemController extends Controller
{
    public function index()
    {
        return response()->json(ClassItem::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|string',
            'teacher_name' => 'nullable|string|max:255',
            'price' => 'required|numeric',
            'age_group' => 'nullable|string',
            'time_slot' => 'nullable|string',
            'capacity' => 'required|integer',
        ]);

        $classItem = ClassItem::create($validated);

        return response()->json([
            'message' => 'Class created successfully!',
            'data' => $classItem
        ], 201);
    }
}