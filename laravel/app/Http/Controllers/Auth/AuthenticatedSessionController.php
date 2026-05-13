<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        if ($user?->isTravelAgency()) {
            $agency = $user->agencyProfile;
            $agency?->normalizeVerificationState();

            if (($agency?->verification_status ?? 'draft') === 'approved') {
                return redirect()->route('agency.dashboard');
            }

            if (! ($agency?->hasVerificationSubmission() ?? false)) {
                return redirect()
                    ->route('agency.registration')
                    ->with('status', 'Agency account created. Please complete your agency registration form to submit for verification.');
            }

            return redirect()->route('agency.verifying');
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
