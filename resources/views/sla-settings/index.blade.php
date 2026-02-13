@extends('layouts.app')

@section('title', __('SLA per Kategori/Prioritas'))
@section('page-title', __('SLA per Kategori/Prioritas'))

@section('content')
<div class="sla-page">
<div class="card sla-card">
    <div class="card-header sla-card-header">
        <div class="card-title sla-card-title">{{ __('Daftar SLA') }}</div>
        @can('create', App\Models\SlaSetting::class)
        <a href="{{ route('sla-settings.create') }}" class="btn btn-primary sla-btn-add">
            <i class="fas fa-plus"></i> {{ __('Tambah SLA') }}
        </a>
        @endcan
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('sla-settings.index') }}" class="sla-filter-form">
            <select name="category_id" class="form-control sla-filter-category">
                <option value="">{{ __('Semua Kategori') }}</option>
                @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <select name="priority" class="form-control sla-filter-priority">
                <option value="">{{ __('Semua Prioritas') }}</option>
                <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>{{ __('Low') }}</option>
                <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>{{ __('Medium') }}</option>
                <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>{{ __('High') }}</option>
                <option value="urgent" {{ request('priority') === 'urgent' ? 'selected' : '' }}>{{ __('Urgent') }}</option>
            </select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> {{ __('Filter') }}</button>
            <a href="{{ route('sla-settings.index') }}" class="btn btn-secondary"><i class="fas fa-redo"></i> {{ __('Reset') }}</a>
        </form>

        <div class="table-container sla-table-wrap">
            <table class="table sla-table">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Scope (Kategori / Prioritas)') }}</th>
                        <th>{{ __('Response (jam)') }}</th>
                        <th>{{ __('Resolution (jam)') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($slaSettings as $sla)
                    <tr>
                        <td>{{ $sla->name }}</td>
                        <td>{{ $sla->scope_description }}</td>
                        <td>{{ $sla->response_time_hours }}</td>
                        <td>{{ $sla->resolution_time_hours }}</td>
                        <td>
                            @if($sla->is_active)
                            <span class="badge badge-success">{{ __('Active') }}</span>
                            @else
                            <span class="badge badge-secondary">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td class="sla-cell-actions">
                            @can('update', $sla)
                            <a href="{{ route('sla-settings.edit', $sla) }}" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                            @endcan
                            @can('delete', $sla)
                            <form method="POST" action="{{ route('sla-settings.destroy', $sla) }}" class="sla-delete-form" onsubmit="return confirm('{{ __('Yakin hapus SLA ini?') }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="sla-empty text-center">{{ __('Belum ada SLA. Tambah minimal satu SLA default (tanpa kategori & prioritas).') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($slaSettings->hasPages())
        <div class="sla-pagination">{{ $slaSettings->links() }}</div>
        @endif
    </div>
</div>

<p class="sla-footer-note">
    {{ __('SLA dipilih otomatis saat tiket dibuat: rule yang paling spesifik (kategori + prioritas) diprioritaskan, lalu kategori saja, lalu prioritas saja, terakhir default (tanpa kategori & prioritas).') }}
</p>
</div>
@endsection
