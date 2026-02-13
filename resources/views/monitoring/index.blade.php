@extends('layouts.app')

@section('title', __('Monitoring Teknisi'))
@section('page-title', __('Monitoring Teknisi'))

@section('content')
<div class="mon-page">
<div class="mon-grid">
    @forelse($technicians as $tech)
    <div class="card mon-card">
        <div class="card-header mon-card-header">
            <div class="card-title mon-card-title">{{ $tech->name }}</div>
            <div class="mon-badges">
                <span class="badge badge-warning">{{ $tech->open_count ?? 0 }} {{ __('Open') }}</span>
                <span class="badge badge-info">{{ $tech->in_progress_count ?? 0 }} {{ __('In Progress') }}</span>
            </div>
        </div>
        <div class="card-body">
            <div class="mon-meta">
                <i class="fas fa-clock"></i> {{ __('Last active') }}: {{ $tech->last_activity_at ? $tech->last_activity_at->diffForHumans() : __('Belum pernah') }}
            </div>
            <div class="mon-section-title">{{ __('Tickets in progress') }}:</div>
            @if($tech->assignedTickets && $tech->assignedTickets->count() > 0)
            <ul class="mon-ticket-list">
                @foreach($tech->assignedTickets as $ticket)
                <li class="mon-ticket-item">
                    <a href="{{ route('tickets.show', $ticket->id) }}" class="mon-ticket-link">{{ $ticket->ticket_number }}</a>
                    <span class="badge badge-{{ $ticket->status === 'in_progress' ? 'info' : 'warning' }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span>
                    <div class="mon-ticket-subject">{{ \Illuminate\Support\Str::limit($ticket->subject, 50) }}</div>
                    <div class="mon-ticket-meta">User: {{ $ticket->user->name }} · {{ $ticket->updated_at->diffForHumans() }}</div>
                </li>
                @endforeach
            </ul>
            @else
            <div class="mon-empty-inner">{{ __('No open/in progress tickets.') }}</div>
            @endif
        </div>
    </div>
    @empty
    <div class="card mon-card mon-card-empty">
        <div class="card-body mon-empty">{{ __('Belum ada teknisi.') }}</div>
    </div>
    @endforelse
</div>
</div>
@endsection
