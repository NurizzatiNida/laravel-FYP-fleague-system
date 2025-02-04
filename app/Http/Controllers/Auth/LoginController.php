<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;


class LoginController extends Controller
{
/*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

        /**
     * Handle the login process with Remember Me functionality.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */

    public function login(Request $request)
{   
    $input = $request->all();

    $this->validate($request, [
        'email' => ['required', 'email', 'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/'],
        'password' => 'required',
    ]);


    $throttleKey = hash('sha256', strtolower($input['email']) . '|' . $request->ip());
    $maxAttempts = 3;

    if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
        return redirect()
            ->route('password.request')
            ->with('error', 'Too many login attempts. Please reset your password.');
    }

    $remember = $request->has('remember');

    if (auth()->attempt(['email' => $input['email'], 'password' => $input['password']], $remember)) {
        if (auth()->user()->role == 'admin') {
            return redirect()->route('admin.index');
        } elseif (auth()->user()->role == 'player') {
            return redirect()->route('player.home');
        } else {
            return redirect()->route('userindex');
        }
    } else {
        RateLimiter::hit($throttleKey);
        $attemptsLeft = RateLimiter::retriesLeft($throttleKey, $maxAttempts);

        if ($attemptsLeft <= 0) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Too many login attempts. Please reset your password.');
        }

        return redirect()
            ->route('login')
            ->with('error', "Invalid credentials. You have $attemptsLeft attempt(s) left.");
    }
}

}
