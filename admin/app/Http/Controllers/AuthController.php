<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return response()->json([
            'user' => $user
        ]);
    }

    public function clientLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $user = User::where('email', $request->email)->first();
        if(! $user || ! Hash::check($request->password, $user->password)){
            throw ValidationException::withMessages([
                'email' => ['Invalid Credentials']
            ]);
        }

        if($user->status !== 'approved'){
            throw ValidationException::withMessages([
                'email' => ['Waiting for Admin Approval']
            ]);
        }

        if($user->role !== 'client'){
            throw ValidationException::withMessages([
                'email' => ['Unauthorized']
            ]);
        }
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json([
            'token' => $token,
            'user' => $user
        ]);
        
    }

     public function adminLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $user = User::where('email', $request->email)->first();
        if(! $user || ! Hash::check($request->password, $user->password)){
            throw ValidationException::withMessages([
                'email' => ['Invalid Credentials']
            ]);
        }

        if($user->status !== 'approved'){
            throw ValidationException::withMessages([
                'email' => ['Waiting for Admin Approval']
            ]);
        }

        if($user->role !== 'admin'){
            throw ValidationException::withMessages([
                'email' => ['Unauthorized']
            ]);
        }
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json([
            'token' => $token,
            'user' => $user
        ]);
    }


    public function logout(Request $request)
    {
        if($request->user() && $request->user()->currentAccessToken()){
            $request->user()->currentAccessToken()->delete();
        }
        return response()->json([
            'message' => 'logout success'
        ]);
    }


    public function user(Request $request)
    {
        return response()->json([
            'user' => $request->user()
        ]);
    }
}
