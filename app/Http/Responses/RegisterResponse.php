<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Illuminate\Support\Facades\Log;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();
        
        // Log untuk debugging
        Log::info('User registered', [
            'user_id' => $user->id,
            'role' => $user->role ?? 'no role column',
        ]);

        // Default role untuk user baru adalah 'user'
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.dashboard');
    }
}