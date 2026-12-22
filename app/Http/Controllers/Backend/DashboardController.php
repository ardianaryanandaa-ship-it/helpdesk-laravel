<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $tickets = Ticket::query()->visibleTo($user);
        $statusTicketCounts = (clone $tickets)
            ->select('status')
            ->selectRaw('count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $counts = [
            'total' => (clone $tickets)->count(),
            'open' => $statusTicketCounts['open'] ?? 0,
            'in_progress' => $statusTicketCounts['in_progress'] ?? 0,
            'resolved' => $statusTicketCounts['resolved'] ?? 0,
        ];

        $ticketStatuses = TicketStatus::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (TicketStatus $status): array => [
                'code' => $status->code,
                'name' => $status->name,
                'count' => $statusTicketCounts[$status->code] ?? 0,
            ]);

        return view('backend.layouts.dashboard', [
            'counts' => $counts,
            'ticketStatuses' => $ticketStatuses,
            'tickets' => (clone $tickets)
                ->with(['user', 'priorityMaster', 'statusMaster'])
                ->latest('id')
                ->limit(10)
                ->get(),
        ]);
    }
}
