@extends('layouts.app')

@section('title', __('Preferensi Notifikasi'))
@section('page-title', __('Preferensi Notifikasi'))

@section('content')
<div class="np-page">
<div class="card np-form-card">
    <div class="card-header">
        <div class="card-title">{{ __('Notification preferences') }}</div>
    </div>
    <div class="card-body">
        <p class="np-desc">{{ __('Pilih channel notifikasi yang ingin Anda terima untuk update tiket (tiket baru, assign, status berubah, pesan chat).') }}</p>

        <form method="POST" action="{{ route('notification-preferences.update') }}">
            @csrf
            <div class="form-group">
                <label class="np-option-row">
                    <input type="hidden" name="notify_in_app" value="0">
                    <input type="checkbox" name="notify_in_app" value="1" {{ old('notify_in_app', $user->notify_in_app) ? 'checked' : '' }}>
                    <div class="np-option-content">
                        <strong>{{ __('Notifikasi in-app (lonceng)') }}</strong>
                        <div class="np-option-hint">{{ __('Notifikasi di ikon lonceng di atas dan dropdown daftar notifikasi.') }}</div>
                    </div>
                </label>
            </div>
            <div class="form-group">
                <label class="np-option-row">
                    <input type="hidden" name="notify_email" value="0">
                    <input type="checkbox" name="notify_email" value="1" {{ old('notify_email', $user->notify_email) ? 'checked' : '' }}>
                    <div class="np-option-content">
                        <strong>{{ __('Notifikasi email') }}</strong>
                        <div class="np-option-hint">{{ __('Kirim notifikasi ke :email.', ['email' => $user->email]) }}</div>
                    </div>
                </label>
            </div>
            <div class="form-group">
                <label class="np-option-row">
                    <input type="hidden" name="notify_whatsapp" value="0">
                    <input type="checkbox" name="notify_whatsapp" value="1" {{ old('notify_whatsapp', $user->notify_whatsapp) ? 'checked' : '' }}>
                    <div class="np-option-content">
                        <strong>{{ __('Notifikasi WhatsApp') }}</strong>
                        <div class="np-option-hint">
                            {{ __('Kirim notifikasi ke nomor WhatsApp.') }} @if(empty($user->phone))<span class="np-warning">{{ __('Isi nomor telepon di profil (Management User oleh Admin) agar WA terkirim.') }}</span>@else {{ __('Nomor:') }} {{ $user->phone }}@endif
                        </div>
                    </div>
                </label>
            </div>

            <div class="np-form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary"><i class="fas fa-times"></i> {{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
