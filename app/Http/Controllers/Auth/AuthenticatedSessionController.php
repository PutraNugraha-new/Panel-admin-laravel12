<?php

namespace App\Http\Controllers\Auth;

use Illuminate\View\View;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Auth\LoginRequest;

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
        try {
            $request->authenticate();

            $request->session()->regenerate();

            $user = $request->user();

            $tokenResult = $user->createToken('Personal Access Token');
            $accessToken = $tokenResult->accessToken;

            // Save token in session
            session(['api_token' => $accessToken]);

            // Create activity log for successful login
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'login',
                'model_type' => 'Authentication',
                'model_id' => null,
                'details' => json_encode([
                    'message' => 'User logged in successfully',
                    'email' => $user->email
                ]),
                'ip_address' => $request->ip(),
            ]);

            return redirect()
                ->intended(route('dashboard', absolute: false))
                ->with('status', 'Welcome back! You have successfully logged in.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Create activity log for failed login attempt
            ActivityLog::create([
                'user_id' => null,
                'action' => 'login_failed',
                'model_type' => null,
                'model_id' => null,
                'details' => json_encode([
                    'message' => 'Failed login attempt',
                    'email' => $request->email
                ]),
                'ip_address' => $request->ip(),
            ]);

            return redirect()
                ->back()
                ->withErrors(['email' => 'Email atau password tidak valid'])
                ->withInput()
                ->with('status', 'Login gagal. Silakan periksa kembali email dan password Anda.');
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
