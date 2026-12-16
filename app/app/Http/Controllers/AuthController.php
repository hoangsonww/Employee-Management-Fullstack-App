<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $data['username'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['username' => ['Invalid username or password.']]);
        }
        if ($user->isSuspended()) {
            return response()->json('Error: User account is suspended', 403);
        }
        if (! $user->isApproved()) {
            return response()->json('Error: User account is waiting for admin approval', 403);
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'role' => $user->role,
            'status' => $user->status,
            'username' => $user->username,
        ]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'role' => 'WORKER',
            'status' => 'PENDING_APPROVAL',
        ]);

        return response()->json('User registered successfully. An admin must approve the account.');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logged out']);
    }

    public function me(Request $request)
    {
        $user = $request->user()->load('employee.homeSite');

        return response()->json([
            'id' => $user->id,
            'username' => $user->username,
            'role' => $user->role,
            'status' => $user->status,
            'employee' => $user->employee,
        ]);
    }
}