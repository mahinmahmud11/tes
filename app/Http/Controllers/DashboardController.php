<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * API stats untuk dashboard admin (realtime refresh).
     */
    public function statsApi(Request $request)
    {
        $user = auth()->user();
        if (! $user->isAdmin() && ! $user->isSupervisor()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $stats = [
            'total_tickets' => Ticket::count(),
            'open_tickets' => Ticket::where('status', 'open')->count(),
            'in_progress_tickets' => Ticket::where('status', 'in_progress')->count(),
            'solved_tickets' => Ticket::where('status', 'solved')->count(),
            'closed_tickets' => Ticket::where('status', 'closed')->count(),
            'overdue_tickets' => Ticket::where('is_overdue', true)->count(),
        ];

        return response()->json($stats);
    }

    public function index()
    {
        $user = auth()->user();

        return match($user->role->name) {
            'admin' => $this->adminDashboard(),
            'supervisor' => $this->adminDashboard(),
            'technician' => $this->technicianDashboard(),
            'user' => $this->userDashboard(),
            default => redirect()->route('login'),
        };
    }

    private function adminDashboard()
    {
        $stats = [
            'total_tickets' => Ticket::count(),
            'open_tickets' => Ticket::where('status', 'open')->count(),
            'in_progress_tickets' => Ticket::where('status', 'in_progress')->count(),
            'solved_tickets' => Ticket::where('status', 'solved')->count(),
            'closed_tickets' => Ticket::where('status', 'closed')->count(),
            'overdue_tickets' => Ticket::where('is_overdue', true)->count(),
        ];

        // Grafik tiket harian (30 hari terakhir)
        $dailyTickets = Ticket::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', now()->subDays(30))
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        // Grafik tiket bulanan (12 bulan terakhir)
        $monthlyTickets = Ticket::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', now()->subMonths(12))
        ->groupBy('year', 'month')
        ->orderBy('year')
        ->orderBy('month')
        ->get();

        // Tiket terbaru
        $recentTickets = Ticket::with(['user', 'assignedTechnician', 'category'])
            ->latest()
            ->limit(10)
            ->get();

        // Overdue tickets
        $overdueTickets = Ticket::with(['user', 'assignedTechnician', 'category'])
            ->where('is_overdue', true)
            ->latest()
            ->limit(10)
            ->get();

        // Rata-rata waktu selesai (jam): dari created_at sampai resolved_at/closed_at
        $avgResolutionHours = Ticket::where(function ($q) {
            $q->whereNotNull('resolved_at')->orWhereNotNull('closed_at');
        })
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, COALESCE(resolved_at, closed_at))) as avg_hours')
            ->value('avg_hours');
        $stats['avg_resolution_hours'] = $avgResolutionHours !== null ? round((float) $avgResolutionHours, 1) : null;

        // Performa teknisi: nama, total assign, selesai (solved/closed), rata-rata rating
        $technicians = User::whereHas('role', fn ($q) => $q->where('name', 'technician'))
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        $technicianPerformance = $technicians->map(function ($tech) {
            $assigned = Ticket::where('assigned_to', $tech->id)->count();
            $resolved = Ticket::where('assigned_to', $tech->id)->whereIn('status', ['solved', 'closed'])->count();
            $avgRating = Ticket::where('assigned_to', $tech->id)->whereNotNull('rating')->avg('rating');
            return [
                'name' => $tech->name,
                'tickets_assigned' => $assigned,
                'tickets_resolved' => $resolved,
                'avg_rating' => $avgRating !== null ? round((float) $avgRating, 1) : null,
            ];
        })->toArray();

        // Tren bulanan: tiket selesai per bulan (12 bulan terakhir)
        $monthlyResolved = Ticket::select(
            DB::raw('YEAR(COALESCE(resolved_at, closed_at)) as year'),
            DB::raw('MONTH(COALESCE(resolved_at, closed_at)) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->where(function ($q) {
                $q->whereNotNull('resolved_at')->orWhereNotNull('closed_at');
            })
            ->where(function ($q) {
                $q->where('resolved_at', '>=', now()->subMonths(12))
                    ->orWhere('closed_at', '>=', now()->subMonths(12));
            })
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('dashboard.admin', compact(
            'stats',
            'dailyTickets',
            'monthlyTickets',
            'monthlyResolved',
            'recentTickets',
            'overdueTickets',
            'technicianPerformance'
        ));
    }

    private function technicianDashboard()
    {
        $user = auth()->user();

        $stats = [
            'my_tickets' => Ticket::where('assigned_to', $user->id)->count(),
            'open_tickets' => Ticket::where('assigned_to', $user->id)->where('status', 'open')->count(),
            'in_progress_tickets' => Ticket::where('assigned_to', $user->id)->where('status', 'in_progress')->count(),
            'solved_tickets' => Ticket::where('assigned_to', $user->id)->where('status', 'solved')->count(),
            'overdue_tickets' => Ticket::where('assigned_to', $user->id)->where('is_overdue', true)->count(),
        ];

        // My tickets
        $myTickets = Ticket::with(['user', 'category'])
            ->where('assigned_to', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        // Overdue my tickets
        $overdueMyTickets = Ticket::with(['user', 'category'])
            ->where('assigned_to', $user->id)
            ->where('is_overdue', true)
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.technician', compact('stats', 'myTickets', 'overdueMyTickets'));
    }

    private function userDashboard()
    {
        $user = auth()->user();

        $stats = [
            'my_tickets' => Ticket::where('user_id', $user->id)->count(),
            'open_tickets' => Ticket::where('user_id', $user->id)->where('status', 'open')->count(),
            'in_progress_tickets' => Ticket::where('user_id', $user->id)->where('status', 'in_progress')->count(),
            'solved_tickets' => Ticket::where('user_id', $user->id)->where('status', 'solved')->count(),
            'closed_tickets' => Ticket::where('user_id', $user->id)->where('status', 'closed')->count(),
        ];

        // My tickets
        $myTickets = Ticket::with(['assignedTechnician', 'category'])
            ->where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.user', compact('stats', 'myTickets'));
    }
}
