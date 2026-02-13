@extends('layouts.app')

@section('title', __('Edit Template Notifikasi'))
@section('page-title', __('Edit Template') . ': ' . $template->name)

@section('content')
<div class="nt-page">
<div class="card nt-form-card">
    <div class="card-header nt-form-card-header">
        <div class="card-title">{{ $template->name }}</div>
        <span class="badge badge-{{ $template->channel === 'email' ? 'info' : 'success' }}">{{ ucfirst($template->channel) }}</span>
    </div>
    <div class="card-body">
        <p class="nt-form-hint">{{ __('Slug') }}: <code>{{ $template->slug }}</code> — {{ __('Placeholder:') }} {!! '{{ app_name }}, {{ user_name }}, {{ ticket_number }}, {{ ticket_subject }}, {{ message }}, {{ url }}' !!}</p>

        <form method="POST" action="{{ route('notification-templates.update', $template) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">{{ __('Name') }} *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $template->name) }}" required>
            </div>
            @if($template->channel === 'email')
            <div class="form-group">
                <label class="form-label">{{ __('Subject (Email)') }}</label>
                <input type="text" name="subject" class="form-control" value="{{ old('subject', $template->subject) }}" placeholder="[{{ config('app.name') }}] ...">
            </div>
            @endif
            <div class="form-group">
                <label class="form-label">{{ __('Body / Isi Pesan') }} *</label>
                <textarea name="body" class="form-control" rows="10" required>{{ old('body', $template->body) }}</textarea>
                <small class="nt-hint">{!! __('Gunakan placeholder {{ app_name }}, {{ user_name }}, {{ ticket_number }}, {{ ticket_subject }}, {{ message }}, {{ url }}') !!}</small>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Bantuan Placeholder (opsional)') }}</label>
                <textarea name="variables_help" class="form-control" rows="2">{{ old('variables_help', $template->variables_help) }}</textarea>
            </div>
            <div class="form-group">
                <label class="nt-check-label">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $template->is_active) ? 'checked' : '' }}>
                    <span>{{ __('Aktif (template ini dipakai untuk kirim notifikasi)') }}</span>
                </label>
            </div>
            <div class="nt-form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
                <a href="{{ route('notification-templates.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> {{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
