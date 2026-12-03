<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAgent = in_array($user->role, ['agent', 'admin'], true);
        $filter = $request->validate(['status' => ['nullable', 'in:all,open,in_progress,waiting,resolved,closed']])['status'] ?? 'all';
        $query = Ticket::query()->with(['customer', 'assignee'])->withCount('messages')->orderByDesc('updated_at');

        if (! $isAgent) {
            $query->where('customer_id', $user->id);
        }

        if ($filter !== 'all') {
            $query->where('status', $filter);
        }

        $baseQuery = Ticket::query();
        if (! $isAgent) {
            $baseQuery->where('customer_id', $user->id);
        }

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'open' => (clone $baseQuery)->where('status', 'open')->count(),
            'in_progress' => (clone $baseQuery)->where('status', 'in_progress')->count(),
            'waiting' => (clone $baseQuery)->where('status', 'waiting')->count(),
            'resolved' => (clone $baseQuery)->where('status', 'resolved')->count(),
        ];

        return view('tickets.index', [
            'tickets' => $query->get(),
            'counts' => $counts,
            'filter' => $filter,
            'isAgent' => $isAgent,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->role === 'customer', 403);

        return view('tickets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->role === 'customer', 403);

        $validated = $request->validate([
            'subject' => ['required', 'string', 'min:5', 'max:160'],
            'category' => ['required', 'in:account,billing,technical,product,other'],
            'message' => ['required', 'string', 'min:10', 'max:10000'],
        ]);

        $ticket = DB::transaction(function () use ($validated, $request) {
            $ticket = Ticket::create([
                'customer_id' => $request->user()->id,
                'subject' => $validated['subject'],
                'category' => $validated['category'],
                'status' => 'open',
                'priority' => 'normal',
            ]);

            $ticket->messages()->create([
                'user_id' => $request->user()->id,
                'body' => $validated['message'],
            ]);

            return $ticket;
        });

        return redirect()->route('tickets.show', $ticket)->with('success', 'Your support request has been created.');
    }

    public function show(Request $request, Ticket $ticket): View
    {
        $this->authorizeTicket($request, $ticket);
        $isAgent = in_array($request->user()->role, ['agent', 'admin'], true);
        $ticket->load(['customer', 'assignee']);
        $ticket->setRelation('messages', $ticket->messages()
            ->with('user')
            ->when(! $isAgent, fn ($query) => $query->where('is_internal', false))
            ->orderBy('created_at')
            ->get());

        return view('tickets.show', [
            'ticket' => $ticket,
            'isAgent' => $isAgent,
            'agents' => $isAgent ? User::query()->whereIn('role', ['agent', 'admin'])->orderBy('name')->get() : collect(),
        ]);
    }

    public function reply(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorizeTicket($request, $ticket);
        $isAgent = in_array($request->user()->role, ['agent', 'admin'], true);

        if ($ticket->status === 'closed') {
            throw ValidationException::withMessages(['message' => 'This ticket is closed and can no longer receive replies.']);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:10000'],
            'is_internal' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $request, $ticket, $isAgent) {
            $ticket->messages()->create([
                'user_id' => $request->user()->id,
                'body' => $validated['message'],
                'is_internal' => $isAgent && $request->boolean('is_internal'),
            ]);

            if ($isAgent) {
                if (! $request->boolean('is_internal') && in_array($ticket->status, ['open', 'waiting'], true)) {
                    $ticket->status = 'in_progress';
                }
            } elseif ($ticket->status === 'resolved') {
                $ticket->status = 'open';
            }

            $ticket->save();
        });

        return back()->with('success', 'Your reply has been added.');
    }

    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['agent', 'admin'], true), 403);
        $validated = $request->validate([
            'status' => ['required', 'in:open,in_progress,waiting,resolved,closed'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        if ($validated['assigned_to'] !== null) {
            $agent = User::query()->findOrFail($validated['assigned_to']);
            if (! in_array($agent->role, ['agent', 'admin'], true)) {
                throw ValidationException::withMessages(['assigned_to' => 'Choose a support agent.']);
            }
        }

        $ticket->update($validated);

        return back()->with('success', 'Ticket details updated.');
    }

    private function authorizeTicket(Request $request, Ticket $ticket): void
    {
        $isAgent = in_array($request->user()->role, ['agent', 'admin'], true);
        abort_unless($isAgent || $ticket->customer_id === $request->user()->id, 404);
    }
}
