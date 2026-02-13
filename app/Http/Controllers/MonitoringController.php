<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isSupervisor()) {
            abort(403);
        }

        $technicians = User::whereHas('role', fn ($q) => $q->where('name', 'technician'))
            ->where('is_active', true)
            ->withCount([
                'assignedTickets as open_count' => fn ($q) => $q->where('status', 'open'),
                'assignedTickets as in_progress_count' => fn ($q) => $q->where('status', 'in_progress'),
            ])
            ->with(['assignedTickets' => function ($q) {
                $q->whereIn('status', ['open', 'in_progress'])
                    ->with(['user', 'category'])
                    ->orderBy('updated_at', 'desc')
                    ->limit(10);
            }])
            ->orderBy('name')
            ->get();

        return view('monitoring.index', compact('technicians'));
    }
}
