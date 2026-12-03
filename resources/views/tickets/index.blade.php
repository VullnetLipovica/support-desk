@extends('layouts.app')

@section('title', 'Support workspace | Relay')

@section('content')
    <section class="workspace">
        <div class="workspace-heading"><div><p class="eyebrow">{{ $isAgent ? 'Relay team desk' : 'Your support space' }}</p><h1>{{ $isAgent ? 'Support inbox.' : 'Your conversations.' }}</h1><p>{{ $isAgent ? 'A clear view of what needs a thoughtful response.' : 'Every question, update, and answer in one place.' }}</p></div>@if (! $isAgent)<a class="button" href="{{ route('tickets.create') }}">New ticket <span aria-hidden="true">+</span></a>@endif</div>
        @if ($isAgent)
            <div class="stats-grid">
                <article class="stat-card"><span>ALL REQUESTS</span><strong>{{ $counts['all'] }}</strong><small>Across your support queue</small></article>
                <article class="stat-card"><span>OPEN</span><strong>{{ $counts['open'] }}</strong><small>Waiting for a first response</small></article>
                <article class="stat-card"><span>IN PROGRESS</span><strong>{{ $counts['in_progress'] }}</strong><small>Currently being handled</small></article>
                <article class="stat-card"><span>WAITING</span><strong>{{ $counts['waiting'] }}</strong><small>Next step from the customer</small></article>
            </div>
        @endif
        <div class="ticket-toolbar">
            <div><p class="eyebrow">{{ $isAgent ? 'Queue' : 'Your ticket history' }}</p><h2>{{ $filter === 'all' ? 'All conversations' : str_replace('_', ' ', ucfirst($filter)) }}</h2></div>
            <nav class="filter-tabs" aria-label="Filter tickets">
                @foreach (['all' => 'All', 'open' => 'Open', 'in_progress' => 'In progress', 'waiting' => 'Waiting', 'resolved' => 'Resolved'] as $value => $label)
                    @if ($isAgent || $value === 'all' || $value === 'open' || $value === 'resolved')
                        <a class="{{ $filter === $value ? 'active' : '' }}" href="{{ route('tickets.index', ['status' => $value]) }}">{{ $label }} <span>{{ $counts[$value] ?? '' }}</span></a>
                    @endif
                @endforeach
            </nav>
        </div>
        @if ($tickets->isEmpty())
            <div class="empty-state"><span class="empty-icon">⌁</span><h2>It's quiet here.</h2><p>{{ $isAgent ? 'No tickets match this view right now.' : 'When you reach out, your conversations will show up here.' }}</p>@if (! $isAgent)<a class="text-link" href="{{ route('tickets.create') }}">Create your first ticket ↗</a>@endif</div>
        @else
            <div class="ticket-table">
                <div class="table-head"><span>CONVERSATION</span>@if ($isAgent)<span>REQUESTER</span>@endif<span>PRIORITY</span><span>STATUS</span><span>UPDATED</span></div>
                @foreach ($tickets as $ticket)
                    <a class="ticket-row" href="{{ route('tickets.show', $ticket) }}">
                        <span class="ticket-subject"><i class="ticket-mark">{{ substr(strtoupper($ticket->category), 0, 1) }}</i><span><strong>{{ $ticket->subject }}</strong><small>#{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }} · {{ ucfirst($ticket->category) }} · {{ $ticket->messages_count }} {{ $ticket->messages_count === 1 ? 'message' : 'messages' }}</small></span></span>
                        @if ($isAgent)<span class="requester">{{ $ticket->customer->name }}<small>{{ $ticket->assignee ? 'Assigned to '.$ticket->assignee->name : 'Unassigned' }}</small></span>@endif
                        <span><i class="priority priority-{{ $ticket->priority }}"><b></b>{{ ucfirst($ticket->priority) }}</i></span>
                        <span><i class="status status-{{ $ticket->status }}">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</i></span>
                        <span class="updated">{{ $ticket->updated_at->diffForHumans() }}<small>{{ $ticket->updated_at->format('M j, g:i A') }}</small></span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
