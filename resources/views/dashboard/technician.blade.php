@extends('layouts.app')

@section('title', __('Dashboard Teknisi'))
@section('page-title', __('Dashboard Teknisi'))

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">{{ __('My Tickets') }}</div>
            <div class="stat-card-icon" style="background-color: rgba(23, 162, 184, 0.2); color: var(--info);">
                <i class="fas fa-ticket-alt"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ $stats['my_tickets'] }}</div>
        <div class="stat-card-footer">{{ __('Total tiket yang di-assign') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">{{ __('Open') }}</div>
            <div class="stat-card-icon" style="background-color: rgba(246, 168, 35, 0.2); color: var(--warning);">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ $stats['open_tickets'] }}</div>
        <div class="stat-card-footer">{{ __('Menunggu penanganan') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">{{ __('In Progress') }}</div>
            <div class="stat-card-icon" style="background-color: rgba(23, 162, 184, 0.2); color: var(--info);">
                <i class="fas fa-spinner"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ $stats['in_progress_tickets'] }}</div>
        <div class="stat-card-footer">{{ __('Sedang ditangani') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">{{ __('Solved') }}</div>
            <div class="stat-card-icon" style="background-color: rgba(14, 132, 32, 0.2); color: var(--success);">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ $stats['solved_tickets'] }}</div>
        <div class="stat-card-footer">{{ __('Tiket terselesaikan') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">{{ __('Overdue') }}</div>
            <div class="stat-card-icon" style="background-color: rgba(233, 84, 32, 0.2); color: var(--danger);">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ $stats['overdue_tickets'] }}</div>
        <div class="stat-card-footer">{{ __('Melewati batas waktu') }}</div>
    </div>
</div>

<div class="dashboard-grid dashboard-grid-2col">
    <div class="card">
        <div class="card-header card-header-wrap">
            <div class="card-title">{{ __('My Tickets') }}</div>
            <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-secondary">{{ __('Lihat Semua') }}</a>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('Ticket No.') }}</th>
                            <th>{{ __('User') }}</th>
                            <th>{{ __('Subject') }}</th>
                            <th>{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myTickets as $ticket)
                        <tr>
                            <td><a href="{{ route('tickets.show', $ticket->id) }}" style="color: var(--accent);">{{ $ticket->ticket_number }}</a></td>
                            <td>{{ $ticket->user->name }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($ticket->subject, 40) }}</td>
                            <td><span class="badge badge-{{ $ticket->status === 'open' ? 'warning' : ($ticket->status === 'solved' ? 'success' : 'info') }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">{{ __('Tidak ada tiket') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">{{ __('Tiket Overdue') }}</div>
        </div>
        <div class="card-body">
            @forelse($overdueMyTickets as $ticket)
            <div style="padding: 12px; margin-bottom: 10px; background-color: var(--bg-tertiary); border-radius: 6px; border-left: 3px solid var(--danger);">
                <div style="font-weight: 600; margin-bottom: 5px;">
                    <a href="{{ route('tickets.show', $ticket->id) }}" style="color: var(--accent);">{{ $ticket->ticket_number }}</a>
                </div>
                <div style="font-size: 12px; color: var(--text-muted);">{{ \Illuminate\Support\Str::limit($ticket->subject, 50) }}</div>
            </div>
            @empty
            <div class="text-center" style="color: var(--text-muted);">{{ __('Tidak ada tiket overdue') }}</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
