@extends('layouts.app')

@section('title', __('Template Balas Cepat'))
@section('page-title', __('Template Balas Cepat'))

@section('content')
<div class="qrt-page">
<div class="card qrt-card">
    <div class="card-header qrt-card-header">
        <div class="card-title qrt-card-title">{{ __('Canned Response / Template Balasan') }}</div>
        @can('create', App\Models\QuickReplyTemplate::class)
        <a href="{{ route('quick-reply-templates.create') }}" class="btn btn-primary qrt-btn-add">
            <i class="fas fa-plus"></i> {{ __('Tambah Template') }}
        </a>
        @endcan
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('quick-reply-templates.index') }}" class="qrt-filter-form">
            <label class="qrt-filter-check">
                <input type="hidden" name="active_only" value="0">
                <input type="checkbox" name="active_only" value="1" {{ request('active_only') ? 'checked' : '' }}>
                <span>{{ __('Hanya aktif') }}</span>
            </label>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> {{ __('Filter') }}</button>
            <a href="{{ route('quick-reply-templates.index') }}" class="btn btn-secondary"><i class="fas fa-redo"></i> {{ __('Reset') }}</a>
        </form>

        <div class="table-container qrt-table-wrap">
            <table class="table qrt-table">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Isi (preview)') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($templates as $t)
                    <tr>
                        <td class="qrt-cell-name">{{ $t->name }}</td>
                        <td class="qrt-cell-preview" title="{{ Str::limit($t->content, 200) }}">{{ Str::limit($t->content, 80) }}</td>
                        <td class="qrt-cell-status">
                            @if($t->is_active)
                            <span class="badge badge-success">{{ __('Active') }}</span>
                            @else
                            <span class="badge badge-secondary">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td class="qrt-cell-actions">
                            @can('update', $t)
                            <a href="{{ route('quick-reply-templates.edit', $t) }}" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                            @endcan
                            @can('delete', $t)
                            <form method="POST" action="{{ route('quick-reply-templates.destroy', $t) }}" class="qrt-delete-form" onsubmit="return confirm('{{ __('Yakin hapus template ini?') }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="qrt-empty">{{ __('Belum ada template. Tambah template untuk balas cepat di chat tiket.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($templates->hasPages())
        <div class="qrt-pagination">{{ $templates->links() }}</div>
        @endif
    </div>
</div>
</div>
@endsection
