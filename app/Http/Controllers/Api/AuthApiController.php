<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthApiController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'device_name' => 'sometimes|string',
        ]);
        if (!Auth::attempt(['email'=>$data['email'],'password'=>$data['password']])) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }
        $user  = User::firstWhere('email', $data['email']);
        $token = $user->createToken($data['device_name'] ?? 'api')->plainTextToken;
        return response()->json(['user' => new UserResource($user), 'token' => $token]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['message' => 'Logged out.']);
    }

    public function me(Request $request) { return new UserResource($request->user()); }
}
