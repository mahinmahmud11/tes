@extends('layouts.app')

@section('title', __('Pengaturan'))
@section('page-title', __('Pengaturan'))

@section('content')
<div class="set-page">
@if(session('success'))
<div class="alert alert-success set-alert">{{ session('success') }}</div>
@endif

<div class="card set-form-card">
    <div class="card-header">
        <div class="card-title">{{ __('Logo Aplikasi') }}</div>
    </div>
    <div class="card-body">
        <p class="set-desc">{{ __('Jika logo diunggah, logo akan ditampilkan di sidebar menggantikan teks "Helpzen". Jika tidak ada logo, teks default yang ditampilkan.') }}</p>

        <div class="set-logo-section">
            <label class="form-label">{{ __('Logo saat ini') }}</label>
            <div class="site-logo-preview set-logo-preview">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo" class="set-logo-img">
                    <form method="POST" action="{{ route('settings.logo.remove') }}" class="set-logo-remove-form" onsubmit="return confirm('{{ __('Hapus logo dan kembali ke teks default?') }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">{{ __('Hapus Logo') }}</button>
                    </form>
                @else
                    <span class="set-logo-placeholder">Helpzen</span>
                    <span class="set-logo-default-label">({{ __('teks default') }})</span>
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('settings.logo.update') }}" enctype="multipart/form-data" class="set-upload-form">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('Unggah logo baru') }}</label>
                <input type="file" name="logo" id="logo-input" accept="image/jpeg,image/png,image/gif,image/webp,image/svg+xml" class="form-control set-logo-input">
                <small class="set-hint">{{ __('JPG, PNG, GIF, WebP, SVG. Maks 2MB.') }}</small>
                @error('logo')<span class="invalid-feedback" style="display: block;">{{ $message }}</span>@enderror
            </div>
            <div class="set-form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> {{ __('Simpan Logo') }}
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card set-form-card" style="margin-top: 20px;">
    <div class="card-header">
        <div class="card-title">{{ __('Alamat Perusahaan') }}</div>
    </div>
    <div class="card-body">
        <p class="set-desc">{{ __('Alamat perusahaan akan ditampilkan di header laporan PDF. Kosongkan untuk menggunakan default.') }}</p>

        <form method="POST" action="{{ route('settings.address.update') }}" class="set-address-form">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">{{ __('Alamat Perusahaan') }}</label>
                <textarea name="company_address" class="form-control" rows="4" placeholder="{{ __('Contoh:') }}

{{ config('app.name') }}
Jl. Contoh No. 123
Jakarta 12345
Indonesia
Telp: +62 21 1234 5678
Email: info@example.com">{{ old('company_address', $companyAddress ?? '') }}</textarea>
                <small class="set-hint">{{ __('Alamat akan ditampilkan di header laporan PDF. Gunakan baris baru untuk format multi-line.') }}</small>
                @error('company_address')<span class="invalid-feedback" style="display: block;">{{ $message }}</span>@enderror
            </div>
            <div class="set-form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> {{ __('Simpan Alamat') }}
                </button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
