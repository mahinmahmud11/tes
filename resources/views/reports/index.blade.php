@extends('layouts.app')

@section('title', __('Reports'))
@section('page-title', __('Reports'))

@section('content')
<div class="report-page">
@if(session('success'))
<div class="alert alert-success report-alert">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger report-alert">{{ session('error') }}</div>
@endif

<div class="card report-export-card">
    <div class="card-header">
        <div class="card-title">{{ __('Export Laporan Tiket') }}</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('reports.export') }}" id="report-form" class="report-export-form">
            @csrf

            {{-- Filter lanjutan --}}
            <div class="report-filter-section">
                <strong class="form-label">{{ __('Filter') }}</strong>
            </div>
            <div class="report-filter-grid report-filter-grid-2">
                <div class="form-group">
                    <label class="form-label">{{ __('From date') }}</label>
                    <input type="date" name="date_from" class="form-control" value="{{ old('date_from', ($template->filters ?? [])['date_from'] ?? request('date_from')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('To date') }}</label>
                    <input type="date" name="date_to" class="form-control" value="{{ old('date_to', ($template->filters ?? [])['date_to'] ?? request('date_to')) }}">
                </div>
            </div>
            <div class="report-filter-grid report-filter-grid-3">
                <div class="form-group">
                    <label class="form-label">{{ __('Status') }}</label>
                    <select name="status" class="form-control">
                        <option value="">{{ __('All Status') }}</option>
                        @foreach(['open'=>'Open','in_progress'=>'In Progress','solved'=>'Solved','closed'=>'Closed'] as $v => $l)
                        <option value="{{ $v }}" {{ old('status', ($template->filters ?? [])['status'] ?? request('status')) == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('Technician') }}</label>
                    <select name="technician_id" class="form-control">
                        <option value="">{{ __('Semua Teknisi') }}</option>
                        @foreach($technicians as $technician)
                        <option value="{{ $technician->id }}" {{ old('technician_id', ($template->filters ?? [])['technician_id'] ?? request('technician_id')) == $technician->id ? 'selected' : '' }}>{{ $technician->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('Category') }}</label>
                    <select name="category_id" class="form-control">
                        <option value="">{{ __('Semua Kategori') }}</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', ($template->filters ?? [])['category_id'] ?? request('category_id')) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="report-filter-grid report-filter-grid-2">
                <div class="form-group">
                    <label class="form-label">{{ __('Priority') }}</label>
                    <select name="priority" class="form-control">
                        <option value="">{{ __('Semua Prioritas') }}</option>
                        @foreach(['low'=>'Low','medium'=>'Medium','high'=>'High','urgent'=>'Urgent'] as $v => $l)
                        <option value="{{ $v }}" {{ old('priority', ($template->filters ?? [])['priority'] ?? request('priority')) == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('Format Export') }}</label>
                    <select name="format" class="form-control" required>
                        <option value="excel" {{ old('format', request('format')) == 'excel' ? 'selected' : '' }}>{{ __('Excel') }} (.xlsx)</option>
                        <option value="pdf" {{ old('format', request('format')) == 'pdf' ? 'selected' : '' }}>{{ __('PDF') }}</option>
                    </select>
                </div>
            </div>

            {{-- Pilih kolom (kosong = semua) --}}
            <div class="form-group report-columns-section">
                <label class="form-label">{{ __('Kolom yang ditampilkan') }}</label>
                <p class="report-columns-hint">{{ __('Kosongkan = semua kolom. Centang untuk membatasi kolom.') }}</p>
                <div class="report-columns-list">
                    <label class="report-column-check"><input type="checkbox" id="columns-toggle-all"> {{ __('Pilih semua') }}</label>
                    @foreach($availableColumns as $key => $label)
                    <label class="report-column-check">
                        <input type="checkbox" name="columns[]" value="{{ $key }}" class="column-cb" {{ in_array($key, old('columns', $template ? ($template->columns ?? []) : [])) ? 'checked' : '' }}> {{ $label }}
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="report-export-actions">
                <button type="submit" class="btn btn-primary report-btn-export">
                    <i class="fas fa-download"></i> {{ __('Export Report') }}
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Simpan / muat template filter --}}
<div class="card report-template-card">
    <div class="card-header">
        <div class="card-title">{{ __('Template Filter') }}</div>
    </div>
    <div class="card-body">
        <p class="report-template-desc">{{ __('Simpan filter dan kolom saat ini sebagai template, atau muat template yang sudah disimpan.') }}</p>
        <div class="report-template-form-wrap">
            <form method="POST" action="{{ route('reports.template.store') }}" id="template-form" class="report-template-form">
                @csrf
                <input type="hidden" name="date_from" id="tpl-date_from">
                <input type="hidden" name="date_to" id="tpl-date_to">
                <input type="hidden" name="status" id="tpl-status">
                <input type="hidden" name="technician_id" id="tpl-technician_id">
                <input type="hidden" name="category_id" id="tpl-category_id">
                <input type="hidden" name="priority" id="tpl-priority">
                <div class="form-group report-template-name-wrap">
                    <label class="form-label">{{ __('Nama template') }}</label>
                    <input type="text" name="name" class="form-control" placeholder="{{ __('Contoh: Laporan bulanan open') }}" required>
                </div>
                <button type="submit" class="btn btn-secondary report-btn-save-tpl"><i class="fas fa-save"></i> {{ __('Simpan template') }}</button>
            </form>
        </div>
        @if($templates->count() > 0)
        <div class="report-template-list-wrap">
            <strong class="form-label">{{ __('Template tersimpan') }}</strong>
            <ul class="report-template-list">
                @foreach($templates as $t)
                <li class="report-template-item">
                    <span class="report-template-item-name">{{ $t->name }}</span>
                    <div class="report-template-item-actions">
                        <a href="{{ route('reports.index', ['template_id' => $t->id]) }}" class="btn btn-sm btn-primary">{{ __('Muat') }}</a>
                        <form method="POST" action="{{ route('reports.template.destroy', $t->id) }}" class="report-template-delete-form" onsubmit="return confirm('{{ __('Hapus template ini?') }}');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">{{ __('Delete') }}</button>
                        </form>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
        @else
        <p class="report-template-empty">{{ __('Belum ada template tersimpan.') }}</p>
        @endif
    </div>
</div>
</div>{{-- .report-page --}}

<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('report-form');
    var tplForm = document.getElementById('template-form');
    if (form && tplForm) {
        tplForm.addEventListener('submit', function() {
            ['date_from','date_to','status','technician_id','category_id','priority'].forEach(function(name) {
                var el = form.querySelector('[name="' + name + '"]');
                var tplEl = document.getElementById('tpl-' + name);
                if (el && tplEl) tplEl.value = el.value || '';
            });
            var cols = [];
            form.querySelectorAll('.column-cb:checked').forEach(function(cb) { cols.push(cb.value); });
            tplForm.querySelectorAll('input[name="columns[]"]').forEach(function(el) { el.remove(); });
            cols.forEach(function(v) {
                var i = document.createElement('input');
                i.type = 'hidden';
                i.name = 'columns[]';
                i.value = v;
                tplForm.appendChild(i);
            });
        });
    }
    var toggleAll = document.getElementById('columns-toggle-all');
    var checkboxes = document.querySelectorAll('.column-cb');
    if (toggleAll && checkboxes.length) {
        toggleAll.addEventListener('change', function() {
            checkboxes.forEach(function(cb) { cb.checked = toggleAll.checked; });
        });
    }
});
</script>
@endsection
