<?php

namespace App\Http\Controllers;
use App\Models\Incident;
use Illuminate\Http\Request;

class AdminIncidentController extends Controller
{
    public function index(Request $request)
    {
        $query = Incident::with('user');
        
        if($request->search){
            $search = $request->search;
            $query->where(function ($q) use ($search){
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if($request->user_id){
            $query->where('user_id', $request->user_id);
        }

        if($request->date){
            $query->whereDate('date', $request->date);
        }
        
        $incidents = $query->latest()->get();
        return response()->json([
            'incidents' => $incidents
        ]);
    }
}
