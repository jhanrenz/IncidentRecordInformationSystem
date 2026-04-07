<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class ClientVerificationController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
        $query->where('role', '!=', 'admin');

        if($request->search){
            $search = $request->search;
            $query->where(function ($q) use ($search){
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if($request->status){
            $query->where('status', $request->status);
        }

        $users = $query->latest()->get();
        return response()->json([
            'users' => $users
        ]);
    }

    public function verify(Request $request, User $client)
    {
        $request->validate([
            'status' => 'required|string'
        ]);
        $client->update([
            'status' => $request->status
        ]);
        return response()->json([
            'user' => $client
        ]);
    }
}
