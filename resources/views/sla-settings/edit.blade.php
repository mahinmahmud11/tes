@extends('layouts.app')

@section('title', __('Edit SLA'))
@section('page-title', __('Edit SLA') . ': ' . $slaSetting->name)

@section('content')
<div class="sla-page">
<div class="card sla-form-card">
    <div class="card-header">
        <div class="card-title">{{ __('Form Edit SLA') }}</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('sla-settings.update', $slaSetting) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">{{ __('Name') }} *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $slaSetting->name) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Category') }}</label>
                <select name="category_id" class="form-control">
                    <option value="">{{ __('— Semua kategori (default) —') }}</option>
                    @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ old('category_id', $slaSetting->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Priority') }}</label>
                <select name="priority" class="form-control">
                    <option value="">{{ __('— Semua prioritas (default) —') }}</option>
                    <option value="low" {{ old('priority', $slaSetting->priority) === 'low' ? 'selected' : '' }}>{{ __('Low') }}</option>
                    <option value="medium" {{ old('priority', $slaSetting->priority) === 'medium' ? 'selected' : '' }}>{{ __('Medium') }}</option>
                    <option value="high" {{ old('priority', $slaSetting->priority) === 'high' ? 'selected' : '' }}>{{ __('High') }}</option>
                    <option value="urgent" {{ old('priority', $slaSetting->priority) === 'urgent' ? 'selected' : '' }}>{{ __('Urgent') }}</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Response time (jam)') }} *</label>
                <input type="number" name="response_time_hours" class="form-control" value="{{ old('response_time_hours', $slaSetting->response_time_hours) }}" min="1" max="8760" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Resolution time (jam)') }} *</label>
                <input type="number" name="resolution_time_hours" class="form-control" value="{{ old('resolution_time_hours', $slaSetting->resolution_time_hours) }}" min="1" max="8760" required>
            </div>
            <div class="form-group">
                <label class="sla-check-label">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slaSetting->is_active) ? 'checked' : '' }}>
                    <span>{{ __('Active') }}</span>
                </label>
            </div>
            <div class="sla-form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
                <a href="{{ route('sla-settings.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> {{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
