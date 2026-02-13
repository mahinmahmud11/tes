@extends('layouts.app')

@section('title', __('Edit Template Balas Cepat'))
@section('page-title', __('Edit Template') . ': ' . $template->name)

@section('content')
<div class="qrt-page">
<div class="card qrt-form-card">
    <div class="card-header">
        <div class="card-title">{{ __('Form Edit Template') }}</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('quick-reply-templates.update', $template) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">{{ __('Name') }} *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $template->name) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Isi template') }} *</label>
                <textarea name="content" class="form-control" rows="6" required>{{ old('content', $template->content) }}</textarea>
            </div>
            <div class="form-group">
                <label class="qrt-check-label">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $template->is_active) ? 'checked' : '' }}>
                    <span>{{ __('Active') }}</span>
                </label>
            </div>
            <div class="qrt-form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
                <a href="{{ route('quick-reply-templates.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> {{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
