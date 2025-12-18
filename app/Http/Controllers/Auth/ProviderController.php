<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProviderController extends Controller
{
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();

            // 1. Check if user already exists
            $user = User::where('email', $socialUser->getEmail())->first();

            if ($user) {
                // UPDATE EXISTING USER
                $updateData = [];
                
                // Only verify if logging in via Google and not already verified
                if ($provider === 'google' && !$user->email_verified_at) {
                    $updateData['email_verified_at'] = now();
                }

                $user->update($updateData);
            } else {
                // CREATE NEW USER
                $user = User::create([
                    'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                    'email' => $socialUser->getEmail(),
                    'password' => Hash::make(Str::random(24)),
                    'usertype' => 'Reader', // Default for new social users
                    'email_verified_at' => ($provider === 'google') ? now() : null,
                ]);
            }

            Auth::login($user);

            // 2. Redirect to dashboard (UserController@home will handle role-based redirection)
            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Authentication failed with ' . $provider);
        }
    }
}