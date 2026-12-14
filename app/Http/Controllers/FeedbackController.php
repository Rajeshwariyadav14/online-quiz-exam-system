<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('feedback.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Normally we'd save this to a database or send an email.
        // For now, just return with success.
        return redirect()->back()->with('success', 'Thank you! Your feedback has been submitted successfully.');
    }
}
