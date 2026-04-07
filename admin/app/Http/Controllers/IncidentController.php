<?php

namespace App\Http\Controllers;
use App\Models\Incident;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $query = Incident::with('category')
        ->where('user_id', auth()->id());
        
        if($request->filter === 'trashed'){
            $query->onlyTrashed();
        }else if($request->filter === 'all'){
            $query->withTrashed();
        }

        if($request->search){
            $search = $request->search;
            $query->where(function ($q) use ($search){
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if($request->date){
            $query->where('date', $request->date);
        }

        $incidents = $query->latest()->get();
        return response()->json([
            'incidents' => $incidents
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:50',
            'description' => 'required|string|max:255',
            'cause' => 'required|string|max:100',
            'location' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|string',
            'image' => 'required|image|mimes:jpg,png,jpeg,svg|max:2048'
        ]);
        $imagePath = $request->file('image')->store('incidents', 'public');

        $incident = Incident::create([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'cause' => $request->cause,
            'date' => $request->date,
            'time' => $request->time,
            'image' => $imagePath,
            'user_id' => auth()->id()
        ]);

        return response()->json([
            'incident' => $incident
        ]);
    }

    public function getbyId(Incident $incident)
    {
        return response()->json([
            'incident' => $incident
        ]);
    }

    public function update(Request $request, Incident $incident)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:50',
            'description' => 'required|string|max:255',
            'cause' => 'required|string|max:100',
            'location' => 'required|string|max|255',
            'date' => 'required|date',
            'time' => 'required|string',
        ]);

        $incident->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'cause' => $request->cause,
            'date' => $request->date,
            'time' => $request->time,
        ]);

        return response()->json([
            'incident' => $incident
        ]);
    }


    public function destroy(Incident $incident)
    {
        $incident->delete();
        return response()->json([
            'message' => 'incident removed'
        ]);
    }

    public function restore($incident_id)
    {
        $incident = Incident::onlyTrashed()
        ->where('user_id', auth()->id())
        ->findOrFail($incident_id);

        $incident->restore();
        return response()->json([
            'message' => 'incident restored'
        ]);
    }

    public function forceDelete($incident_id)
    {
        $incident = Incident::onlyTrashed()
        ->where('user_id', auth()->id())
        ->findOrFail($incident_id);

        $incident->forceDelete();
        return response()->json([
            'message' => 'incident deleted permanent'
        ]);
    }

    public function exportPdf(Request $request)
{
    $query = Incident::with('category')
        ->where('user_id', auth()->id());

    if ($request->search) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%");
        });
    }

    if ($request->date) {
        $query->where('date', $request->date);
    }

    $incidents = $query->latest()->get();

    $pdf = Pdf::loadView('incidents.pdf', compact('incidents'));

    return $pdf->download('incident_report.pdf');
}
    }
