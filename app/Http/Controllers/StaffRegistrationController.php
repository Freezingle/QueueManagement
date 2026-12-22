<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StaffRegistrationController extends Controller
{
    /**
     * Show the form for registering another staff member.
     */
    public function create(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        return view('staff.register');
    }

    /**
     * Create a new staff account.
     */
    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('staff.dashboard')
            ->with('success', 'Staff account has been registered.');
    }
}
