@extends('layouts.app')

@section('title', __('Edit User'))
@section('page-title', __('Edit User') . ': ' . $user->name)

@section('content')
<div class="um-page">
<div class="card um-form-card">
    <div class="card-header">
        <div class="card-title">{{ __('Form Edit User') }}</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('users.update', $user->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">{{ __('Name') }} *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Email') }} *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Password Baru') }}</label>
                <input type="password" name="password" class="form-control" minlength="8">
                <small class="um-hint">{{ __('Kosongkan jika tidak ingin mengubah') }}</small>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Konfirmasi Password Baru') }}</label>
                <input type="password" name="password_confirmation" class="form-control" minlength="8">
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Role') }} *</label>
                <select name="role_id" class="form-control" required>
                    @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>{{ $role->display_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Phone') }}</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
            </div>
            <div class="form-group">
                <label class="um-check-label">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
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
