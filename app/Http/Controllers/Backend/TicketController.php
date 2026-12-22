<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Permission;
use App\Models\Priority;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Models\TicketHistory;
use App\Models\TicketStatus;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Ticket::class);

        $filters = $request->validate([
            'status' => ['nullable', Rule::exists('ticket_statuses', 'code')],
            'category' => ['nullable', Rule::exists('categories', 'name')],
            'priority' => ['nullable', Rule::exists('priorities', 'code')],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $tickets = Ticket::query()
            ->visibleTo($request->user())
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->when($filters['priority'] ?? null, fn ($query, $priority) => $query->where('priority', $priority))
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('subject', 'like', '%'.$search.'%')
                        ->orWhere('ticket_number', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->with(['user', 'assignee', 'priorityMaster', 'statusMaster'])
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('backend.tickets.index', [
            'tickets' => $tickets,
            'filters' => $filters,
            'ticketStatuses' => TicketStatus::query()->orderBy('sort_order')->orderBy('name')->get(),
            'priorities' => Priority::query()->orderBy('sort_order')->orderBy('name')->get(),
            'categories' => Category::query()->orderBy('name')->get(),
            'agents' => User::query()
                ->whereHas('role', fn ($query) => $query->where('slug', Role::TECHNICIAN))
                ->orderBy('name')
                ->get(),
            'newTicket' => new Ticket,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Ticket::class);

        return view('backend.tickets.create', [
            'ticket' => new Ticket,
            'categories' => Category::query()->orderBy('name')->get(),
            'priorities' => Priority::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        Gate::authorize('create', Ticket::class);

        $data = $this->validatedTicketData($request);
        $data['status'] = 'open';
        $data['priority'] = $data['priority'] ?? 'medium';

        $ticket = $request->user()->tickets()->create($data);
        $ticket->update([
            'ticket_number' => 'HD-'.now()->format('Y').'-'.str_pad((string) $ticket->id, 6, '0', STR_PAD_LEFT),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Tiket berhasil dibuat.',
                'redirect_url' => route('tickets.show', $ticket),
            ], 201);
        }

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Tiket berhasil dibuat.');
    }

    public function show(Request $request, Ticket $ticket): View
    {
        Gate::authorize('view', $ticket);

        $ticket->load([
            'user',
            'assignee',
            'comments' => function ($query) use ($request) {
                if (! $request->user()->hasPermissionTo(Permission::TICKETS_COMMENT_INTERNAL)) {
                    $query->where('is_internal', false);
                }

                $query->with('user');
            },
            'attachments.user',
            'histories.user',
            'priorityMaster.sla',
            'statusMaster',
        ]);

        return view('backend.tickets.show', [
            'ticket' => $ticket,
            'categories' => Category::query()->orderBy('name')->get(),
            'priorities' => Priority::query()->orderBy('sort_order')->orderBy('name')->get(),
            'ticketStatuses' => TicketStatus::query()->orderBy('sort_order')->orderBy('name')->get(),
            'agents' => User::query()
                ->whereHas('role', fn ($query) => $query->where('slug', Role::TECHNICIAN))
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function edit(Ticket $ticket): View
    {
        Gate::authorize('update', $ticket);

        return view('backend.tickets.edit', [
            'ticket' => $ticket,
            'categories' => Category::query()->orderBy('name')->get(),
            'priorities' => Priority::query()->orderBy('sort_order')->orderBy('name')->get(),
            'ticketStatuses' => TicketStatus::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Ticket $ticket): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $ticket);
        $data = $this->validatedTicketData($request);

        $assignmentRules = [];

        if ($request->user()->hasPermissionTo(Permission::TICKETS_ASSIGN)) {
            $technicianRoleId = Role::query()->where('slug', Role::TECHNICIAN)->firstOrFail()->id;
            $assignmentRules['assigned_agent_id'] = [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role_id', $technicianRoleId),
            ];
        } else {
            $assignmentRules['assigned_agent_id'] = ['prohibited'];
        }

        $assignment = $request->validate($assignmentRules);

        $before = $ticket->only(['subject', 'description', 'category', 'priority', 'status', 'assigned_agent_id']);
        $ticket->update($data);
        $ticket->update($assignment);
        $before = array_merge($before, [
            'assigned_agent_id' => $before['assigned_agent_id'] ?? null,
        ]);

        foreach (['subject', 'description', 'category', 'priority', 'status', 'assigned_agent_id'] as $field) {
            $old = $before[$field] ?? null;
            $new = $ticket->{$field};
            $new = $new instanceof \DateTimeInterface ? $new->format('Y-m-d H:i:s') : $new;
            $old = $old instanceof \DateTimeInterface ? $old->format('Y-m-d H:i:s') : $old;

            if ((string) $old !== (string) $new) {
                TicketHistory::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $request->user()->id,
                    'field' => $field,
                    'old_value' => $old === null ? null : (string) $old,
                    'new_value' => $new === null ? null : (string) $new,
                ]);
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Tiket berhasil diperbarui.',
                'redirect_url' => route('tickets.show', $ticket),
            ]);
        }

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Tiket berhasil diperbarui.');
    }

    public function destroy(Request $request, Ticket $ticket): RedirectResponse|JsonResponse
    {
        Gate::authorize('delete', $ticket);
        foreach ($ticket->attachments as $attachment) {
            Storage::disk('public')->delete($attachment->stored_path);
        }
        $ticket->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Tiket berhasil dihapus.',
                'redirect_url' => route('tickets.index'),
            ]);
        }

        return redirect()
            ->route('tickets.index')
            ->with('status', 'Tiket berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse|JsonResponse
    {
        Gate::authorize('deleteAny', Ticket::class);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:tickets,id'],
        ]);

        $tickets = Ticket::query()->whereIn('id', $validated['ids'])->get();

        foreach ($tickets as $ticket) {
            foreach ($ticket->attachments as $attachment) {
                Storage::disk('public')->delete($attachment->stored_path);
            }
            $ticket->delete();
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => count($tickets).' tiket berhasil dihapus.',
                'redirect_url' => route('tickets.index'),
            ]);
        }

        return redirect()
            ->route('tickets.index')
            ->with('status', count($tickets).' tiket berhasil dihapus.');
    }

    public function storeComment(Request $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('comment', $ticket);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $ticket->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
            'is_internal' => $request->user()->hasPermissionTo(Permission::TICKETS_COMMENT_INTERNAL)
                && $request->boolean('is_internal'),
        ]);

        return back()->with('status', 'Komentar berhasil ditambahkan.');
    }

    public function storeAttachment(Request $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('uploadAttachment', $ticket);

        $request->validate([
            'attachment' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,zip'],
        ]);

        $file = $request->file('attachment');
        $path = $file->store('ticket-attachments', 'public');

        $ticket->attachments()->create([
            'user_id' => $request->user()->id,
            'original_name' => $file->getClientOriginalName(),
            'stored_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);

        return back()->with('status', 'Lampiran berhasil diunggah.');
    }

    public function downloadAttachment(Ticket $ticket, TicketAttachment $attachment)
    {
        Gate::authorize('view', $ticket);

        abort_unless($attachment->ticket_id === $ticket->id, 404);

        return Storage::disk('public')->download(
            $attachment->stored_path,
            $attachment->original_name,
            ['Content-Type' => $attachment->mime_type ?: 'application/octet-stream']
        );
    }

    /**
     * @return array{subject: string, description: string, category: string, priority: string, status: string}
     */
    private function validatedTicketData(Request $request): array
    {
        return $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'category' => ['required', Rule::exists('categories', 'name')],
            'priority' => ['required', Rule::exists('priorities', 'code')],
            'status' => ['required', Rule::exists('ticket_statuses', 'code')],
        ]);
    }
}
