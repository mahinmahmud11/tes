@extends('layouts.app')

@section('title', __('Change Password'))
@section('page-title', __('Change Password'))

@section('content')
<div class="cp-page">
@if(session('success'))
<div class="alert alert-success cp-alert">{{ session('success') }}</div>
@endif

<div class="card cp-form-card">
    <div class="card-header">
        <div class="card-title">{{ __('Change Password') }}</div>
    </div>
    <div class="card-body">
        <p class="cp-desc">{{ __('Ubah password akun Anda. Pastikan password baru minimal 8 karakter.') }}</p>

        <form method="POST" action="{{ route('change-password') }}" id="changePasswordForm">
            @csrf

            <div class="form-group">
                <label class="form-label">{{ __('Current password') }}</label>
                <div class="password-wrap">
                    <input type="password" name="current_password" id="current_password" class="form-control" required autocomplete="current-password">
                    <button type="button" class="toggle-password" data-target="current_password" aria-label="{{ __('Tampilkan/sembunyikan password') }}">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('current_password')<span class="invalid-feedback" style="display: block;">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('New Password') }}</label>
                <div class="password-wrap">
                    <input type="password" name="password" id="password" class="form-control" required minlength="8" autocomplete="new-password">
                    <button type="button" class="toggle-password" data-target="password" aria-label="{{ __('Tampilkan/sembunyikan password') }}">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <small class="cp-hint">{{ __('Minimal 8 karakter') }}</small>
                @error('password')<span class="invalid-feedback" style="display: block;">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('Confirm Password') }}</label>
                <div class="password-wrap">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password">
                    <button type="button" class="toggle-password" data-target="password_confirmation" aria-label="{{ __('Tampilkan/sembunyikan password') }}">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="cp-form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> {{ __('Save') }}
                </button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> {{ __('Cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>
</div>

<script>
document.querySelectorAll('.toggle-password').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var targetId = this.getAttribute('data-target');
        var input = document.getElementById(targetId);
        var icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
});
</script>
@endsection
