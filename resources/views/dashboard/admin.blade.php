@extends('layouts.app')

@section('title', __('Dashboard Admin'))
@section('page-title', __('Dashboard Admin'))

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">{{ __('Total Tiket') }}</div>
            <div class="stat-card-icon" style="background-color: rgba(23, 162, 184, 0.2); color: var(--info);">
                <i class="fas fa-ticket-alt"></i>
            </div>
        </div>
        <div class="stat-card-value" id="stat-total_tickets">{{ $stats['total_tickets'] }}</div>
        <div class="stat-card-footer">{{ __('Semua tiket') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">{{ __('Tiket Open') }}</div>
            <div class="stat-card-icon" style="background-color: rgba(246, 168, 35, 0.2); color: var(--warning);">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        <div class="stat-card-value" id="stat-open_tickets">{{ $stats['open_tickets'] }}</div>
        <div class="stat-card-footer">{{ __('Menunggu penanganan') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">{{ __('In Progress') }}</div>
            <div class="stat-card-icon" style="background-color: rgba(23, 162, 184, 0.2); color: var(--info);">
                <i class="fas fa-spinner"></i>
            </div>
        </div>
        <div class="stat-card-value" id="stat-in_progress_tickets">{{ $stats['in_progress_tickets'] }}</div>
        <div class="stat-card-footer">{{ __('Sedang ditangani') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">{{ __('Solved') }}</div>
            <div class="stat-card-icon" style="background-color: rgba(14, 132, 32, 0.2); color: var(--success);">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="stat-card-value" id="stat-solved_tickets">{{ $stats['solved_tickets'] }}</div>
        <div class="stat-card-footer">{{ __('Tiket terselesaikan') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">{{ __('Overdue') }}</div>
            <div class="stat-card-icon" style="background-color: rgba(233, 84, 32, 0.2); color: var(--danger);">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
        <div class="stat-card-value" id="stat-overdue_tickets">{{ $stats['overdue_tickets'] }}</div>
        <div class="stat-card-footer">{{ __('Melewati batas waktu') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-title">{{ __('Rata-rata Waktu Selesai') }}</div>
            <div class="stat-card-icon" style="background-color: rgba(14, 132, 32, 0.2); color: var(--success);">
                <i class="fas fa-stopwatch"></i>
            </div>
        </div>
        <div class="stat-card-value">{{ isset($stats['avg_resolution_hours']) && $stats['avg_resolution_hours'] !== null ? round($stats['avg_resolution_hours']) . ' ' . __('jam') : '—' }}</div>
        <div class="stat-card-footer">{{ __('Dari buat sampai selesai (resolved/closed)') }}</div>
    </div>
</div>

{{-- Grafik tiket harian & tren bulanan (dibuat vs selesai) --}}
<div class="dashboard-grid dashboard-grid-2col">
    <div class="card">
        <div class="card-header card-header-wrap">
            <div class="card-title">{{ __('Grafik Tiket Harian (30 Hari Terakhir)') }}</div>
        </div>
        <div class="card-body dashboard-chart-wrap">
            <canvas id="chartDaily" height="220"></canvas>
        </div>
    </div>
    <div class="card">
        <div class="card-header card-header-wrap">
            <div class="card-title">{{ __('Tren Bulanan (12 Bulan) — Dibuat vs Selesai') }}</div>
        </div>
        <div class="card-body dashboard-chart-wrap">
            <canvas id="chartMonthly" height="220"></canvas>
        </div>
    </div>
</div>

{{-- Grafik performa teknisi --}}
<div class="card" style="margin-bottom: 30px;">
    <div class="card-header">
        <div class="card-title">{{ __('Performa Teknisi') }}</div>
        <span style="font-size: 13px; color: var(--text-muted);">{{ __('Tiket di-assign vs tiket selesai (solved/closed), rata-rata rating') }}</span>
    </div>
    <div class="card-body" id="chartTechnicianWrap">
        <canvas id="chartTechnician" height="260"></canvas>
    </div>
</div>

<div class="dashboard-grid dashboard-grid-2fr1fr">
    <div class="card">
        <div class="card-header card-header-wrap">
            <div class="card-title">{{ __('Tiket Terbaru') }}</div>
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
                            <th>{{ __('Tanggal') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTickets as $ticket)
                        <tr>
                            <td><a href="{{ route('tickets.show', $ticket->id) }}" style="color: var(--accent);">{{ $ticket->ticket_number }}</a></td>
                            <td>{{ $ticket->user->name }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($ticket->subject, 40) }}</td>
                            <td><span class="badge badge-{{ $ticket->status === 'open' ? 'warning' : ($ticket->status === 'solved' ? 'success' : 'info') }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></td>
                            <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">{{ __('Tidak ada tiket') }}</td>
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
            @forelse($overdueTickets as $ticket)
            <div style="padding: 12px; margin-bottom: 10px; background-color: var(--bg-tertiary); border-radius: 6px; border-left: 3px solid var(--danger);">
                <div style="font-weight: 600; margin-bottom: 5px;">
                    <a href="{{ route('tickets.show', $ticket->id) }}" style="color: var(--accent);">{{ $ticket->ticket_number }}</a>
                </div>
                <div style="font-size: 12px; color: var(--text-muted);">{{ Str::limit($ticket->subject, 50) }}</div>
            </div>
            @empty
            <div class="text-center" style="color: var(--text-muted);">{{ __('Tidak ada tiket overdue') }}</div>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dailyData = @json($dailyTickets);
    const monthlyData = @json($monthlyTickets);
    const monthlyResolvedData = @json($monthlyResolved);
    const technicianData = @json($technicianPerformance);

    const chartLabelCreated = @json(__('Tiket dibuat'));
    const chartLabelResolved = @json(__('Tiket selesai'));
    const chartLabelAssigned = @json(__('Tiket di-assign'));
    const chartLabelAvgRating = @json(__('Rata-rata rating'));
    const noTechnicianData = @json(__('Belum ada data teknisi.'));

    const monthNames = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    const last30Days = [];
    const dailyCounts = [];
    for (let i = 29; i >= 0; i--) {
        const d = new Date();
        d.setDate(d.getDate() - i);
        const dateStr = d.toISOString().slice(0, 10);
        last30Days.push(dateStr);
        const found = dailyData.find(x => x.date === dateStr);
        dailyCounts.push(found ? found.count : 0);
    }

    new Chart(document.getElementById('chartDaily'), {
        type: 'line',
        data: {
            labels: last30Days.map(d => d.slice(8, 10) + '/' + d.slice(5, 7)),
            datasets: [{
                label: chartLabelCreated,
                data: dailyCounts,
                borderColor: '#0e8420',
                backgroundColor: 'rgba(14, 132, 32, 0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.06)' }, ticks: { color: '#b0b0b0' } },
                x: { grid: { display: false }, ticks: { color: '#b0b0b0', maxRotation: 45 } }
            }
        }
    });

    const last12Months = [];
    const monthlyCounts = [];
    const monthlyResolvedCounts = [];
    for (let i = 11; i >= 0; i--) {
        const d = new Date();
        d.setMonth(d.getMonth() - i);
        const year = d.getFullYear();
        const month = d.getMonth() + 1;
        last12Months.push(monthNames[month - 1] + ' ' + year);
        const found = monthlyData.find(x => parseInt(x.year) === year && parseInt(x.month) === month);
        monthlyCounts.push(found ? found.count : 0);
        const foundRes = monthlyResolvedData.find(x => parseInt(x.year) === year && parseInt(x.month) === month);
        monthlyResolvedCounts.push(foundRes ? foundRes.count : 0);
    }

    new Chart(document.getElementById('chartMonthly'), {
        type: 'bar',
        data: {
            labels: last12Months,
            datasets: [
                {
                    label: chartLabelCreated,
                    data: monthlyCounts,
                    backgroundColor: 'rgba(23, 162, 184, 0.6)',
                    borderColor: '#17a2b8',
                    borderWidth: 1
                },
                {
                    label: chartLabelResolved,
                    data: monthlyResolvedCounts,
                    backgroundColor: 'rgba(14, 132, 32, 0.6)',
                    borderColor: '#0e8420',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: true, position: 'top' } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.06)' }, ticks: { color: '#b0b0b0' } },
                x: { grid: { display: false }, ticks: { color: '#b0b0b0', maxRotation: 45 } }
            }
        }
    });

    if (technicianData.length > 0) {
        new Chart(document.getElementById('chartTechnician'), {
            type: 'bar',
            data: {
                labels: technicianData.map(t => t.name),
                datasets: [
                    {
                        label: chartLabelAssigned,
                        data: technicianData.map(t => t.tickets_assigned),
                        backgroundColor: 'rgba(23, 162, 184, 0.5)',
                        borderColor: '#17a2b8',
                        borderWidth: 1
                    },
                    {
                        label: chartLabelResolved,
                        data: technicianData.map(t => t.tickets_resolved),
                        backgroundColor: 'rgba(14, 132, 32, 0.6)',
                        borderColor: '#0e8420',
                        borderWidth: 1
                    },
                    {
                        label: chartLabelAvgRating,
                        data: technicianData.map(t => t.avg_rating != null ? t.avg_rating : null),
                        backgroundColor: 'rgba(246, 168, 35, 0.6)',
                        borderColor: '#f6a823',
                        borderWidth: 1,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'top' } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.06)' }, ticks: { color: '#b0b0b0' } },
                    y1: { beginAtZero: true, max: 5, position: 'right', grid: { drawOnChartArea: false }, ticks: { color: '#b0b0b0' } },
                    x: { grid: { display: false }, ticks: { color: '#b0b0b0', maxRotation: 45 } }
                }
            }
        });
    } else {
        document.getElementById('chartTechnicianWrap').innerHTML = '<p style="color: var(--text-muted); padding: 20px;">' + noTechnicianData + '</p>';
    }

    // Dashboard admin realtime: subscribe ke channel dashboard.admin, refresh stats saat ada event
    function subscribeDashboardRefresh() {
        if (typeof window.Echo === 'undefined') {
            setTimeout(subscribeDashboardRefresh, 50);
            return;
        }
        try {
            window.Echo.private('dashboard.admin')
                .listen('.stats.refresh', function () {
                    fetch('/api/dashboard/stats', {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        ['total_tickets', 'open_tickets', 'in_progress_tickets', 'solved_tickets', 'overdue_tickets'].forEach(function (key) {
                            var el = document.getElementById('stat-' + key);
                            if (el && data[key] !== undefined) el.textContent = data[key];
                        });
                    })
                    .catch(function () {});
                });
        } catch (e) { console.warn('Dashboard Echo:', e); }
    }
    subscribeDashboardRefresh();
});
</script>
@endsection
