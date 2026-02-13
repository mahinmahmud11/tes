@extends('layouts.app')

@section('title', __('Tambah User'))
@section('page-title', __('Tambah User'))

@section('content')
<div class="um-page">
<div class="card um-form-card">
    <div class="card-header">
        <div class="card-title">{{ __('Form Tambah User') }}</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('Name') }} *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Email') }} *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Password') }} *</label>
                <input type="password" name="password" class="form-control" required minlength="8">
                <small class="um-hint">{{ __('Minimal 8 karakter') }}</small>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Konfirmasi Password') }} *</label>
                <input type="password" name="password_confirmation" class="form-control" required minlength="8">
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Role') }} *</label>
                <select name="role_id" class="form-control" required>
                    @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->display_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Phone') }}</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
            </div>
            <div class="form-group">
                <label class="um-check-label">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <span>{{ __('Active') }}</span>
                </label>
            </div>
            <div class="um-form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> {{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
