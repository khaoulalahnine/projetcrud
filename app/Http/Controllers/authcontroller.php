<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\Mime\Message;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class authcontroller extends Controller
{
public function register(RegisterRequest $request)
{
    $data = $request->validated();

    $data["password"] = Hash::make($data["password"]);

    $user = User::create($data);

    return response()->json([
        "message" => "Account created successfully",
        "user" => $user
    ], 201);
}

public function login(Request $request)
{
    $credentials = $request->validate([
        "email" => "required|email",
        "password" => "required"
    ]);

    if (!Auth::attempt($credentials)) {
        return response()->json([
            "message" => "Invalid credentials"
        ], 401);
    }

    $user = Auth::user();

    $token = $user->createToken("api-token")->plainTextToken;

    return response()->json([
        "message" => "Login successful",
        "token" => $token,
        "user" => $user
    ]);
}
public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        "message" => "Logged out successfully"
    ]);
}
}

