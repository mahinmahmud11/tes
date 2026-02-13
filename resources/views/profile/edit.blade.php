@extends('layouts.app')

@section('title', __('Edit Profil'))
@section('page-title', __('Edit Profil'))

@section('content')
<div class="prof-page">
<div class="card prof-form-card">
    <div class="card-header">
        <div class="card-title">{{ __('Profil & Foto') }}</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group prof-avatar-section">
                <label class="form-label">{{ __('Foto profil') }}</label>
                <div class="prof-avatar-wrap">
                    <div class="user-avatar prof-avatar" id="avatar-preview">
                        @if($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="" id="avatar-img">
                        <span id="avatar-initial" style="display: none;">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        @else
                        <span id="avatar-initial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        <img src="" alt="" style="display: none;" id="avatar-img">
                        @endif
                    </div>
                    <div class="prof-avatar-upload">
                        <input type="file" name="avatar" id="avatar-input" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
                        <small class="prof-hint">{{ __('JPG, PNG, GIF, WebP. Maks 2MB. Kosongkan untuk tidak mengubah.') }}</small>
                    </div>
                </div>
                @error('avatar')<span class="invalid-feedback" style="display: block;">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('Name') }} *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                @error('name')<span class="invalid-feedback" style="display: block;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Email') }} *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                @error('email')<span class="invalid-feedback" style="display: block;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Phone') }}</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="{{ __('Contoh: 6281234567890') }}">
                @error('phone')<span class="invalid-feedback" style="display: block;">{{ $message }}</span>@enderror
            </div>

            <div class="prof-password-section">
                <label class="form-label">{{ __('Ganti password (opsional)') }}</label>
                <p class="prof-hint">{{ __('Kosongkan jika tidak ingin mengubah password.') }}</p>
                <div class="form-group">
                    <label class="form-label">{{ __('Password baru') }}</label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password">
                    @error('password')<span class="invalid-feedback" style="display: block;">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('Konfirmasi password') }}</label>
                    <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                </div>
            </div>

            <div class="prof-form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary"><i class="fas fa-times"></i> {{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
</div>

<script>
document.getElementById('avatar-input')?.addEventListener('change', function() {
    var file = this.files && this.files[0];
    var img = document.getElementById('avatar-img');
    var initial = document.getElementById('avatar-initial');
    if (file && file.type.indexOf('image') !== -1) {
        var url = URL.createObjectURL(file);
        img.src = url;
        img.style.display = 'block';
        if (initial) initial.style.display = 'none';
    } else if (!file) {
        img.src = '';
        img.style.display = 'none';
        if (initial) initial.style.display = 'block';
    }
});
</script>
@endsection
