<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function onContactSend(Request $request)
    {
        $result = Contact::insert([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'message' => $request->input('message'),
        ]);

        if ($result) {
            return response()->json(['message' => 'Request sent successfully!']);
        } else {
            return response()->json(['message' => 'Failed to send request.'], 400);
        }
    }
}