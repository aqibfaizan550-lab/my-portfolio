<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function onContactSend(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        $result = Contact::insert([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'message' => $validated['message'],
        ]);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => 'Contact submitted successfully!'
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'Contact could not be saved.'
        ], 500);
    }
}
