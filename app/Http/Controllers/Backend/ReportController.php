<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Priority;
use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = Ticket::query();

        $filters = $request->validate([
            'period' => ['nullable', Rule::in(['week', 'month', 'year', 'custom'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'category' => ['nullable', 'string'],
            'priority' => ['nullable', Rule::exists('priorities', 'code')],
        ]);

        $period = $filters['period'] ?? 'month';
        $dateFrom = null;
        $dateTo = null;

        if ($period === 'week') {
            $dateFrom = now()->startOfWeek();
            $dateTo = now()->endOfWeek();
        } elseif ($period === 'month') {
            $dateFrom = now()->startOfMonth();
            $dateTo = now()->endOfMonth();
        } elseif ($period === 'year') {
            $dateFrom = now()->startOfYear();
            $dateTo = now()->endOfYear();
        } elseif ($period === 'custom' && ! empty($filters['date_from']) && ! empty($filters['date_to'])) {
            $dateFrom = CarbonImmutable::parse($filters['date_from'])->startOfDay();
            $dateTo = CarbonImmutable::parse($filters['date_to'])->endOfDay();
        }

        if ($dateFrom && $dateTo) {
            $tickets->whereBetween('created_at', [$dateFrom, $dateTo]);
        }

        if (! empty($filters['category'])) {
            $tickets->where('category', $filters['category']);
        }

        if (! empty($filters['priority'])) {
            $tickets->where('priority', $filters['priority']);
        }

        $ticketStatuses = TicketStatus::query()->orderBy('sort_order')->orderBy('name')->get();
        $priorities = Priority::query()->orderBy('sort_order')->orderBy('name')->get();
        $statusCounts = $ticketStatuses->mapWithKeys(
            fn (TicketStatus $status): array => [$status->code => 0]
        )->all();

        foreach ((clone $tickets)->select('status')->selectRaw('count(*) as total')->groupBy('status')->get() as $statusCount) {
            $statusCounts[$statusCount->status] = $statusCount->total;
        }

        $categoryCounts = (clone $tickets)
            ->select('category')
            ->selectRaw('count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $totalTickets = (clone $tickets)->count();
        $categoryReport = $categoryCounts->map(function ($count) use ($totalTickets) {
            return [
                'count' => $count,
                'percentage' => $totalTickets > 0
                    ? round(($count / $totalTickets) * 100, 1)
                    : 0,
            ];
        });

        $statusPercentages = [];
        foreach ($statusCounts as $status => $count) {
            $statusPercentages[$status] = $totalTickets > 0
                ? round(($count / $totalTickets) * 100, 1)
                : 0;
        }

        $resolvedTickets = (clone $tickets)->where('status', 'resolved')->get(['created_at', 'updated_at']);
        $resolutionMinutes = $resolvedTickets
            ->map(fn (Ticket $ticket) => $ticket->created_at && $ticket->updated_at
                ? $ticket->created_at->diffInMinutes($ticket->updated_at)
                : null)
            ->filter()
            ->values();
        $averageResolutionMinutes = $resolutionMinutes->count() > 0
            ? (int) round($resolutionMinutes->average())
            : 0;

        $agentReport = (clone $tickets)
            ->whereNotNull('assigned_agent_id')
            ->select('assigned_agent_id')
            ->selectRaw('count(*) as total')
            ->selectRaw("sum(case when status = 'resolved' then 1 else 0 end) as resolved")
            ->groupBy('assigned_agent_id')
            ->get()
            ->map(function ($row) {
                $agent = User::find($row->assigned_agent_id);

                return [
                    'name' => $agent?->name ?? 'Teknisi',
                    'total' => (int) $row->total,
                    'resolved' => (int) $row->resolved,
                ];
            })
            ->sortByDesc('total')
            ->values();

        $priorityCounts = $priorities->mapWithKeys(
            fn (Priority $priority): array => [$priority->code => 0]
        )->all();
        foreach ((clone $tickets)->select('priority')->selectRaw('count(*) as total')->groupBy('priority')->get() as $row) {
            $priorityCounts[$row->priority] = (int) $row->total;
        }

        $categories = $categoryCounts->keys()->sort()->values();

        return view('backend.reports.index', [
            'statusCounts' => $statusCounts,
            'ticketStatuses' => $ticketStatuses,
            'statusPercentages' => $statusPercentages,
            'totalTickets' => $totalTickets,
            'categoryCounts' => $categoryCounts,
            'categoryReport' => $categoryReport,
            'priorityCounts' => $priorityCounts,
            'priorities' => $priorities,
            'agentReport' => $agentReport,
            'averageResolutionMinutes' => $averageResolutionMinutes,
            'filters' => $filters,
            'period' => $period,
            'categories' => $categories,
        ]);
    }
}
