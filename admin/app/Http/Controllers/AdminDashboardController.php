<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminDashboardController extends Controller
{
    /**
     * Admin Dashboard Data
     */
    public function index(Request $request)
    {
        $query = Incident::with(['category', 'user']);

        // Filters
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->date) {
            $query->whereDate('date', $request->date);
        }

        // ======================
        // SUMMARY
        // ======================
        $totalIncidents = (clone $query)->count();

        $totalUsers = User::where('role', '!=', 'admin')->count();

        $pendingUsers = User::where('status', 'pending')->count();
        $approvedUsers = User::where('status', 'approved')->count();
        $rejectedUsers = User::where('status', 'reject')->count();

        // ======================
        // INCIDENT ANALYTICS
        // ======================

        // By Category
        $incidentsByCategory = Category::withCount('incidents')->get();

        // By Location
        $incidentsByLocation = (clone $query)
            ->select('location', DB::raw('COUNT(*) as total'))
            ->groupBy('location')
            ->orderByDesc('total')
            ->get();

        // By User
        $incidentsByUser = Incident::select('user_id', DB::raw('COUNT(*) as total'))
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->get();

        // ======================
        // RECENT DATA
        // ======================
        $recentIncidents = (clone $query)
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::where('role', '!=', 'admin')
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'summary' => [
                'total_incidents' => $totalIncidents,
                'total_users' => $totalUsers,
                'pending_users' => $pendingUsers,
                'approved_users' => $approvedUsers,
                'rejected_users' => $rejectedUsers,
            ],

            'incidents_by_category' => $incidentsByCategory,
            'incidents_by_location' => $incidentsByLocation,
            'incidents_by_user' => $incidentsByUser,

            // ✅ Chart-ready
            'charts' => [
                'category' => [
                    'labels' => $incidentsByCategory->pluck('name'),
                    'data' => $incidentsByCategory->pluck('incidents_count'),
                ],
                'location' => [
                    'labels' => $incidentsByLocation->pluck('location'),
                    'data' => $incidentsByLocation->pluck('total'),
                ],
                'users' => [
                    'labels' => $incidentsByUser->pluck('user.name'),
                    'data' => $incidentsByUser->pluck('total'),
                ],
            ],

            'recent_incidents' => $recentIncidents,
            'recent_users' => $recentUsers,
        ]);
    }

    /**
     * Export Admin Dashboard PDF
     */
    public function exportPdf(Request $request)
    {
        // Summary
        $totalIncidents = Incident::count();
        $totalUsers = User::where('role', '!=', 'admin')->count();

        $pendingUsers = User::where('status', 'pending')->count();
        $approvedUsers = User::where('status', 'approved')->count();

        // Category
        $categories = Category::withCount('incidents')->get();

        // Location
        $locations = Incident::select('location', DB::raw('COUNT(*) as total'))
            ->groupBy('location')
            ->get();

        // Recent
        $recentIncidents = Incident::latest()->take(5)->get();

        // Charts (optional)
        $categoryChart = $request->category_chart;
        $locationChart = $request->location_chart;

        $pdf = Pdf::loadView('admin_dashboard', [
            'totalIncidents' => $totalIncidents,
            'totalUsers' => $totalUsers,
            'pendingUsers' => $pendingUsers,
            'approvedUsers' => $approvedUsers,
            'categories' => $categories,
            'locations' => $locations,
            'recent' => $recentIncidents,
            'categoryChart' => $categoryChart,
            'locationChart' => $locationChart,
        ]);

        return $pdf->download('admin_dashboard_report.pdf');
    }
}