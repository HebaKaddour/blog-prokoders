<?php
namespace App\Services\V1;

use Illuminate\Support\Facades\Auth;

class AuthService
{
public function login(array $credentials): ?array
    {
        if (!Auth::attempt($credentials)) {
         return null;
        }
        $user = Auth::user();
        $token = $user->createToken('token')->plainTextToken;

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'token' => $token
        ];
    }
}
