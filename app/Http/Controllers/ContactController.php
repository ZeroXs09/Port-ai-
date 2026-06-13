<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'message' => 'required|string|min:5|max:1000',
        ], [
            'name.required' => 'Full name is required.',
            'name.max' => 'Name must not exceed 100 characters.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email must not exceed 150 characters.',
            'message.required' => 'Message content is required.',
            'message.min' => 'Message must be at least 5 characters long.',
            'message.max' => 'Message must not exceed 1000 characters.',
        ]);

        ContactMessage::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Thank you, ' . $validated['name'] . '! Your message has been received successfully. Adrian will get back to you shortly.',
            ]);
        }

        return back()->with('success', 'Thank you! Your message has been sent successfully.');
    }
}
