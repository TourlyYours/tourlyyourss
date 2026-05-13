<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\TravelerProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:traveler,travel_agency'],
            'agency_name' => ['nullable', 'string', 'max:255', 'required_if:role,travel_agency'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        if ($user->role === UserRole::Traveler) {
            TravelerProfile::create([
                'user_id' => $user->id,
                'questionnaire_answers' => [],
            ]);
        }

        if ($user->role === UserRole::TravelAgency) {
            AgencyProfile::create([
                'user_id' => $user->id,
                'agency_name' => $request->agency_name,
                'slug' => Str::slug($request->agency_name).'-'.$user->id,
                'verification_status' => 'draft',
            ]);
        }

        event(new Registered($user));

        if ($request->string('role')->value() === UserRole::TravelAgency->value) {
            Auth::login($user);

            return redirect()
                ->route('agency.registration')
                ->with('status', 'Agency account created. Please complete your agency registration form to submit for verification.');
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
