<?php

namespace App\Http\Controllers\Auth;
use App\Models\User;
use App\Notifications\LoginAlert;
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

    $user = Auth::user();

if ($user instanceof User) {
    $user->update([
        'last_login_at' => now(),
        'login_ip' => $request->ip(),
        'login_device' => $request->header('User-Agent'),
    ]);

    $user->notify(new LoginAlert(
        $request->ip(),
        $request->header('User-Agent')
    ));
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

        return redirect('/');
    }
}
