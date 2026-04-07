<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ClientDashboardController extends Controller
{
    /**
     * Dashboard Data (API)
     */
    public function index(Request $request)
    {
        $userId = auth()->id();

        $query = Incident::where('user_id', $userId);

        // Optional filters
        if ($request->date) {
            $query->whereDate('date', $request->date);
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Summary
        $totalIncidents = (clone $query)->count();

        $activeIncidents = (clone $query)->count();

        $trashedIncidents = Incident::onlyTrashed()
            ->where('user_id', $userId)
            ->count();

        // Incidents by Category
        $incidentsByCategory = Category::withCount(['incidents' => function ($q) use ($userId) {
            $q->where('user_id', $userId);
        }])->get();

        // Incidents by Location
        $incidentsByLocation = (clone $query)
            ->select('location', DB::raw('COUNT(*) as total'))
            ->groupBy('location')
            ->orderByDesc('total')
            ->get();

        // Recent Incidents
        $recentIncidents = Incident::with('category')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'summary' => [
                'total' => $totalIncidents,
                'active' => $activeIncidents,
                'trashed' => $trashedIncidents,
            ],

            'incidents_by_category' => $incidentsByCategory,

            'incidents_by_location' => $incidentsByLocation,

            // ✅ Chart-ready format
            'charts' => [
                'category' => [
                    'labels' => $incidentsByCategory->pluck('name'),
                    'data' => $incidentsByCategory->pluck('incidents_count'),
                ],
                'location' => [
                    'labels' => $incidentsByLocation->pluck('location'),
                    'data' => $incidentsByLocation->pluck('total'),
                ],
            ],

            'recent_incidents' => $recentIncidents,
        ]);
    }

    /**
     * Export Dashboard as PDF
     */
    public function exportPdf(Request $request)
    {
        $userId = auth()->id();

        $query = Incident::where('user_id', $userId);

        // Filters
        if ($request->date) {
            $query->whereDate('date', $request->date);
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Summary
        $totalIncidents = (clone $query)->count();

        $trashedIncidents = Incident::onlyTrashed()
            ->where('user_id', $userId)
            ->count();

        // Category Data
        $incidentsByCategory = Category::withCount(['incidents' => function ($q) use ($userId) {
            $q->where('user_id', $userId);
        }])->get();

        // Location Data
        $incidentsByLocation = (clone $query)
            ->select('location', DB::raw('COUNT(*) as total'))
            ->groupBy('location')
            ->orderByDesc('total')
            ->get();

        // Recent
        $recentIncidents = (clone $query)
            ->latest()
            ->take(5)
            ->get();

        // Optional charts (from frontend as base64 images)
        $categoryChart = $request->category_chart;
        $locationChart = $request->location_chart;

        $pdf = Pdf::loadView('dashboard.pdf', [
            'total' => $totalIncidents,
            'trashed' => $trashedIncidents,
            'categories' => $incidentsByCategory,
            'locations' => $incidentsByLocation,
            'recent' => $recentIncidents,
            'categoryChart' => $categoryChart,
            'locationChart' => $locationChart,
        ]);

        return $pdf->download('dashboard_report.pdf');
    }
}