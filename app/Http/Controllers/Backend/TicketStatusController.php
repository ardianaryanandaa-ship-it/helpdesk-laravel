<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\TicketStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketStatusController extends Controller
{
    public function index(): View
    {
        return view('backend.ticket-statuses.index', [
            'ticketStatuses' => TicketStatus::query()
                ->withCount('tickets')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'alpha_dash', Rule::unique('ticket_statuses', 'code')],
            'name' => ['required', 'string', 'max:100', Rule::unique('ticket_statuses', 'name')],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        ], [
            'code.unique' => 'Kode status sudah digunakan.',
            'name.unique' => 'Nama status sudah digunakan.',
        ]);

        TicketStatus::create($validated);

        return redirect()
            ->route('ticket-statuses.index')
            ->with('status', 'Status tiket berhasil ditambahkan.');
    }

    public function update(Request $request, TicketStatus $ticketStatus): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('ticket_statuses', 'name')->ignore($ticketStatus)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        ], [
            'name.unique' => 'Nama status sudah digunakan.',
        ]);

        $ticketStatus->update($validated);

        return redirect()
            ->route('ticket-statuses.index')
            ->with('status', 'Status tiket berhasil diperbarui.');
    }

    public function destroy(TicketStatus $ticketStatus): RedirectResponse
    {
        if (in_array($ticketStatus->code, TicketStatus::SYSTEM_CODES, true) || $ticketStatus->tickets()->exists()) {
            return back()->withErrors([
                'ticket_status' => 'Status sistem atau yang masih digunakan oleh tiket tidak dapat dihapus.',
            ]);
        }

        $ticketStatus->delete();

        return redirect()
            ->route('ticket-statuses.index')
            ->with('status', 'Status tiket berhasil dihapus.');
    }
}
