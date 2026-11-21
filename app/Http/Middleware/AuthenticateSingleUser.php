<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateSingleUser
{
    /**
     * Ensure the single app user exists and is logged in on every request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            $user = User::first() ?? User::create([
                'name' => 'Anjelo',
                'email' => 'anjelo@gymni.local',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'height_cm' => 175,
                'goal' => 'Slim physique with visible muscle definition',
            ]);

            Auth::login($user);
        }

        return $next($request);
    }
}
