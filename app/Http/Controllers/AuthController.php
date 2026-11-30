<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthFormRequest;
use App\Http\Requests\SignupFormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Profile;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request, AuthFormRequest $formRequest) {
        $credentials = $formRequest->validated();
        if(Auth::attempt($credentials) && Auth::user()->is_active == 1 && Auth::user()->role == 'user') {
            $request->session()->regenerate();
            return to_route('home');
        }else{
            return back()->withErrors(['login' => 'Password or email is incorrect'])->onlyInput('login');
        }
    }

    public function showSignupForm()
    {
        return view('auth.signup');

    }

    public function signup(Request $request, SignupFormRequest $formRequest) {
        $validatedData = $formRequest->validated();
        $validatedData['password'] = bcrypt($validatedData['password']);
        $user = Profile::create($validatedData);
        Auth::login($user);

        return to_route('loginForm')->with('success', 'Account created successfully. Please log in.');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return to_route('loginForm');
    }
}
