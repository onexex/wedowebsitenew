<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validate
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:255'],
            'company'    => ['nullable', 'string', 'max:200'],
            'service'    => ['nullable', 'string', 'max:100'],
            'message'    => ['required', 'string', 'min:20', 'max:3000'],
        ], [
            'first_name.required' => 'Please enter your first name.',
            'last_name.required'  => 'Please enter your last name.',
            'email.required'      => 'Please enter your email address.',
            'email.email'         => 'Please enter a valid email address.',
            'message.required'    => 'Please tell us about your needs.',
            'message.min'         => 'Please provide at least 20 characters in your message.',
        ]);

        // Log the inquiry (replace with Mail::to() in production)
        Log::info('New contact inquiry from Wedo website', [
            'name'    => $validated['first_name'] . ' ' . $validated['last_name'],
            'email'   => $validated['email'],
            'company' => $validated['company'] ?? 'Not provided',
            'service' => $validated['service'] ?? 'Not specified',
            'message' => $validated['message'],
        ]);

        /*
        |-----------------------------------------------------------
        | TO SEND AN ACTUAL EMAIL, uncomment and configure:
        |-----------------------------------------------------------
        | Mail::to('admin@wedoinc.ph')->send(new \App\Mail\ContactInquiry($validated));
        |-----------------------------------------------------------
        | And create: app/Mail/ContactInquiry.php
        | with a mailable that formats the inquiry as an HTML email.
        |-----------------------------------------------------------
        */

        return redirect()
            ->route('home', ['#contact'])
            ->with('success', 'Thank you, ' . $validated['first_name'] . '! We\'ve received your inquiry and will get back to you within one business hour.');
    }
}
