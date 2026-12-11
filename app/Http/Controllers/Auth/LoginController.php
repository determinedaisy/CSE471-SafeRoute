<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

public function store(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        /** @var \App\Models\User&\Laravel\Sanctum\HasApiTokens $user */
        $user = Auth::user();

        // Create a Sanctum token for API requests
        $token = $user->createToken('SafeRoute Web Token')->plainTextToken;

        // Store token in authenticated session
        $request->session()->put('api_token', $token);

        return redirect()->route('dashboard');
    }

    return back()->withErrors([
        'email' => 'The provided email or password is incorrect.',
    ])->onlyInput('email');
}

   

    
public function destroy(Request $request)
{
    /** @var \App\Models\User&\Laravel\Sanctum\HasApiTokens $user */
    $user = Auth::user();

    if ($user) {
        $user->tokens()
            ->where('name', 'SafeRoute Web Token')
            ->delete();
    }

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
}

}

