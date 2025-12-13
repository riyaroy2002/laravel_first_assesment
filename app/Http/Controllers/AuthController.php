<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
            $request->validate([
                'email'    => 'required|email|exists:users,email',
                'password' => ['required',Password::min(8)->mixedCase()->numbers()->symbols()],
            ]);

            try {
                    $user = User::where('email',$request->email)->first();
                    if (!$user){
                        return back()->withErrors(['email' => "User does not exist!"])->withInput();
                    }
                    if (!Hash::check($request->password, $user->password)){
                        return back()->withErrors(['password' => "Invalid password!"])->withInput();
                    }
                    if(!Auth::attempt($request->only('email','password'))) {
                        return back()->withErrors(['email' => "Authentication failed!"])->withInput();
                    }
                    return redirect()->route('index')->with('success',"Login successful!");
            } catch (\Exception $e){
                    return back()->withErrors(['email' => "Something went wrong. Please try again later."])->withInput();
            }

        
    }

   
    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    }
}
