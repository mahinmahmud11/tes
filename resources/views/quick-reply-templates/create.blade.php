@extends('layouts.app')

@section('title', __('Tambah Template Balas Cepat'))
@section('page-title', __('Tambah Template Balas Cepat'))

@section('content')
<div class="qrt-page">
<div class="card qrt-form-card">
    <div class="card-header">
        <div class="card-title">{{ __('Form Tambah Template') }}</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('quick-reply-templates.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('Name') }} *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="{{ __('Contoh: Konfirmasi diterima, Menunggu spare part') }}">
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Isi template') }} *</label>
                <textarea name="content" class="form-control" rows="6" required placeholder="{{ __('Teks yang akan dimasukkan ke kolom chat saat dipilih...') }}">{{ old('content') }}</textarea>
                <small class="qrt-hint">{{ __('Teks ini akan dimasukkan ke kolom pesan chat saat Teknisi/Admin memilih template di halaman detail tiket.') }}</small>
            </div>
            <div class="form-group">
                <label class="qrt-check-label">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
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
