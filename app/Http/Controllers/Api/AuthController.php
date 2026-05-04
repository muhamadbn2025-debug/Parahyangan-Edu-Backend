<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username, // ← tambah ini
            'email' => $request->email,
            'phone' => $request->phone,       // ← tambah ini
            'password' => Hash::make($request->password),
        ]);

        // BUAT TOKEN
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            "message" => "Register success",
            "data" => [
                "user" => $user,
                "token" => $token
            ]
        ]);
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                "message" => "Wrong Email/ Password"
            ], 401);
        }

        // TOKEN SANCTUM
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            "message" => "Login success",
            "data" => [
                "user" => $user,
                "token" => $token
            ]
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            "message" => "success",
            "data" => $request->user()
        ]);
    }
}