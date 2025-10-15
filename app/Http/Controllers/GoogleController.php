<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class GoogleController extends Controller
{
    public function redirecToGoogle(Request $request)
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleCallback(Request $request)
    {
        $user = Socialite::driver('google')->user();
        $findUser = User::where('google_id', $user->id)->first();
        if ($findUser) {
            Auth::login($findUser);
            return redirect()->route('dashboard');
        } else {
            $findUser = User::create([
                'name' => $user->name,
                'email' => $user->email,
                'password' => Hash::make('f' . rand(0, 54000)),
                'google_id' => $user->id
            ]);

            Auth::login($findUser);
            return redirect()->route('dashboard');
        }
    }
}
