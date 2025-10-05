<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact; // Don't forget to import the Contact model

class ContactController extends Controller
{
    /**
     * Display the contact form and a list of saved contacts.
     */
    public function index()
    {
        // Fetch all contacts from the database, ordered by creation date
        $contacts = Contact::latest()->get();

        return view('contact', compact('contacts'));
    }

    /**
     * Store a new contact message in the database.
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255', // Subject is now nullable as per migration
            'message' => 'required|string',
        ]);

        // Create a new Contact record in the database
        Contact::create($validatedData);

        // Redirect back to the contact page with a success message
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}
