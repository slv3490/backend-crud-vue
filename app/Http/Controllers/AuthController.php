<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(LoginRequest $request) {
        $credentials = $request->only("email", "password");

        if(!Auth::attempt($credentials)) {
            return response()->json(["message" => "Credenciales inválidas."]);
        }

        $token = $request->user()->createToken("BEARER_TOKEN")->plainTextToken;

        return response()->json([
            "status" => true,
            "message" => "Usuario autenticado.",
            "token" => $token
        ]);
    }

    public function register(RegisterRequest $request) {

        $user = User::create($request->validated());

        $token = $user->createToken("BEARER_TOKEN")->plainTextToken;

        return response()->json([
            "user" => $user,
            "status" => true,
            "message" => "Usuario creado.",
            "token" => $token
        ]);
    }

    public function getUser() {
        $user = Auth::user();

        return response()->json([
            "id" => $user->id,
            "name" => $user->name,
            "email" => $user->email
        ]);
    }

    public function logout() {
        Auth::user()->currentAccessToken()->delete();

        return response()->json([
            "message" => "Usuario deslogeado",
            "status" => true,
        ], 200);
    }
}
