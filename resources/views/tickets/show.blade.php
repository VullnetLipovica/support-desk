@extends('layouts.app')

@section('title', $ticket->subject.' | Relay')

@section('content')
    <section class="ticket-detail-heading">
        <a class="back-link" href="{{ route('tickets.index') }}">← Back to workspace</a>
        <div class="detail-title-row"><div><p class="eyebrow">Ticket #{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }} <span class="detail-divider">/</span> {{ ucfirst($ticket->category) }}</p><h1>{{ $ticket->subject }}</h1></div><i class="status status-{{ $ticket->status }}">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</i></div>
        <p class="detail-subtitle">Opened by {{ $ticket->customer->name }} · {{ $ticket->created_at->format('F j, Y') }}@if ($ticket->assignee) · Assigned to {{ $ticket->assignee->name }}@endif</p>
    </section>
    <section class="detail-layout">
        <div class="conversation">
            <div class="conversation-bar"><span>THE CONVERSATION</span><span>{{ $ticket->messages->count() }} {{ $ticket->messages->count() === 1 ? 'message' : 'messages' }}</span></div>
            @foreach ($ticket->messages as $message)
                <article class="message {{ $message->user_id === $ticket->customer_id ? 'message-customer' : 'message-agent' }} {{ $message->is_internal ? 'message-internal' : '' }}">
                    <div class="message-meta"><span class="message-avatar">{{ substr($message->user->name, 0, 1) }}</span><span><strong>{{ $message->user->name }}</strong><small>{{ $message->user->role === 'customer' ? 'Customer' : 'Relay support' }} · {{ $message->created_at->format('M j, g:i A') }}</small></span>@if ($message->is_internal)<i class="internal-tag">Internal note</i>@endif</div>
                    <div class="message-body">{{ $message->body }}</div>
                </article>
            @endforeach
            @if ($ticket->status !== 'closed')
                <form method="POST" action="{{ route('tickets.reply', $ticket) }}" class="reply-form">
                    @csrf
                    <label for="message" class="reply-label">{{ $isAgent ? 'Reply to this conversation' : 'Add to the conversation' }}</label>
                    <textarea id="message" name="message" rows="5" maxlength="10000" placeholder="Write a thoughtful reply..." required>{{ old('message') }}</textarea>
                    @error('message')<small class="error">{{ $message }}</small>@enderror
                    @if ($isAgent)<label class="check-row internal-check"><input type="checkbox" name="is_internal" value="1" @checked(old('is_internal'))> Add as an internal note (only visible to the team)</label>@endif
                    <div class="reply-bottom"><span>Keep it clear and kind. Your message will be saved to this ticket.</span><button class="button button-small" type="submit">Send reply <span aria-hidden="true">↗</span></button></div>
                </form>
            @else
                <div class="closed-note">This ticket is closed. If you still need help, open a new ticket.</div>
            @endif
        </div>
        <aside class="ticket-sidebar">
            <div class="sidebar-card"><p class="eyebrow">Ticket details</p><div class="sidebar-detail"><span>Status</span><i class="status status-{{ $ticket->status }}">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</i></div><div class="sidebar-detail"><span>Priority</span><i class="priority priority-{{ $ticket->priority }}"><b></b>{{ ucfirst($ticket->priority) }}</i></div><div class="sidebar-detail"><span>Category</span><strong>{{ ucfirst($ticket->category) }}</strong></div><div class="sidebar-detail"><span>Requester</span><strong>{{ $ticket->customer->name }}</strong></div>@if ($ticket->assignee)<div class="sidebar-detail"><span>Assignee</span><strong>{{ $ticket->assignee->name }}</strong></div>@endif</div>
            @if ($isAgent)
                <div class="sidebar-card"><p class="eyebrow">Manage ticket</p><form method="POST" action="{{ route('tickets.update', $ticket) }}" class="form-stack compact-form">@csrf @method('PATCH')
                    <label>Status<select name="status">@foreach (['open' => 'Open', 'in_progress' => 'In progress', 'waiting' => 'Waiting on customer', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $value => $label)<option value="{{ $value }}" @selected($ticket->status === $value)>{{ $label }}</option>@endforeach</select></label>
                    <label>Priority<select name="priority">@foreach (['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'] as $value => $label)<option value="{{ $value }}" @selected($ticket->priority === $value)>{{ $label }}</option>@endforeach</select></label>
                    <label>Assign to<select name="assigned_to"><option value="">Unassigned</option>@foreach ($agents as $agent)<option value="{{ $agent->id }}" @selected($ticket->assigned_to === $agent->id)>{{ $agent->name }}</option>@endforeach</select></label>
                    @error('assigned_to')<small class="error">{{ $message }}</small>@enderror
                    <button class="button button-small" type="submit">Save changes</button>
                </form></div>
            @endif
        </aside>
    </section>
@endsection
