<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Registration;

class RegistrationController extends Controller
{
    //sShow all registrations
    public function index()
    {
        $registrations = Registration::orderBy('created_at', 'desc')->get();
        return view('registrations.index', compact('registrations'));
    }

    //registration form
    public function create()
    {
        return view('registrations.create');
    }

    //save new registration
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'               => 'required|string|max:255',
            'age'                     => 'required|integer|min:7|max:100',
            'gender'                  => 'required|in:Male,Female,Prefer not to say',
            'phone'                   => 'required|string|max:20',
            'email'                   => 'required|email|unique:registrations,email',
            'address'                 => 'required|string',
            'marathon_category'       => 'required|in:3K,5K,10K,21K',
            'registration_date'       => 'required|date',
            'emergency_contact_phone' => 'required|string|max:20',
            'tshirt_size'             => 'required|in:XS,S,M,L,XL,XXL',
        ]);

        Registration::create($validated);

        return redirect()->route('registrations.index')
                         ->with('success', 'Registration successful! Welcome to the Milo Marathon!');
    }

    // search participants
    public function search(Request $request)
    {
        $query = $request->input('query', '');

        $registrations = Registration::where('full_name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('marathon_category', 'like', "%{$query}%")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('registrations.index', compact('registrations', 'query'));
    }
}
