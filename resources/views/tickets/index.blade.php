@extends('layouts.app')

@section('title', __('My Tickets'))
@section('page-title', __('My Tickets'))

@section('content')
<div class="card">
    <div class="card-header ticket-card-header">
        <div class="card-title">{{ __('Daftar Tiket') }}</div>
        @can('create', App\Models\Ticket::class)
        <a href="{{ route('tickets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> {{ __('Buat Tiket Baru') }}
        </a>
        @endcan
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('tickets.index') }}" class="ticket-filter-form" style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="search" class="form-control" placeholder="{{ __('Search tickets...') }}" value="{{ request('search') }}" style="max-width: 300px;">
            <select name="status" class="form-control" style="max-width: 200px;">
                <option value="">{{ __('All Status') }}</option>
                <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>{{ __('Open') }}</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>{{ __('In Progress') }}</option>
                <option value="solved" {{ request('status') === 'solved' ? 'selected' : '' }}>{{ __('Solved') }}</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>{{ __('Closed') }}</option>
            </select>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" style="max-width: 150px;">
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" style="max-width: 150px;">
            <button type="submit" class="btn btn-secondary">
                <i class="fas fa-search"></i> {{ __('Filter') }}
            </button>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">
                <i class="fas fa-redo"></i> {{ __('Reset') }}
            </a>
        </form>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Ticket No.') }}</th>
                        <th>{{ __('Subject') }}</th>
                        <th>{{ __('Category') }}</th>
                        <th>{{ __('Priority') }}</th>
                        <th>{{ __('Status') }}</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->isTechnician())
                        <th>{{ __('User') }}</th>
                        <th>{{ __('Technician') }}</th>
                        @endif
                        <th>{{ __('Tanggal') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                    <tr>
                        <td><a href="{{ route('tickets.show', $ticket->id) }}" style="color: var(--accent); font-weight: 600;">{{ $ticket->ticket_number }}</a></td>
                        <td>{{ \Illuminate\Support\Str::limit($ticket->subject, 50) }}</td>
                        <td>{{ $ticket->category->name }}</td>
                        <td><span class="badge badge-{{ $ticket->priority === 'urgent' ? 'danger' : ($ticket->priority === 'high' ? 'warning' : 'info') }}">{{ ucfirst($ticket->priority) }}</span></td>
                        <td>
                            <span class="badge badge-{{ $ticket->status === 'open' ? 'warning' : ($ticket->status === 'solved' ? 'success' : ($ticket->status === 'closed' ? 'secondary' : 'info')) }}">
                                {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                            </span>
                            @if($ticket->is_overdue)
                            <span class="badge badge-danger" style="margin-left: 5px;">{{ __('Overdue') }}</span>
                            @endif
                        </td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isTechnician())
                        <td>{{ $ticket->user->name }}</td>
                        <td>{{ $ticket->assignedTechnician?->name ?? '-' }}</td>
                        @endif
                        <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() || auth()->user()->isTechnician() ? '9' : '7' }}" class="text-center">{{ __('No tickets') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            {{ $tickets->links() }}
        </div>
    </div>
</div>
@endsection
