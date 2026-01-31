<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Store a contact message.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|min:5|max:255',
            'phone' => 'required|string|min:10',
            'message' => 'required|string|min:20'
        ]);

        // Here you can save to database or send email
        // For now, we'll just return success response
        
        return response()->json([
            'success' => true,
            'message' => 'Thank you for your message. We will get back to you soon!',
            'data' => $validated
        ], 201);
    }
}
