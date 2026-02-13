@extends('layouts.app')

@section('title', __('Tambah Kategori'))
@section('page-title', __('Tambah Kategori'))

@section('content')
<div class="cat-page">
<div class="card cat-form-card">
    <div class="card-header">
        <div class="card-title">{{ __('Form Tambah Kategori') }}</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('Nama Kategori') }} *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="{{ __('Contoh: Hardware, Software') }}">
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('Deskripsi') }}</label>
                <textarea name="description" class="form-control" rows="3" placeholder="{{ __('Deskripsi kategori (opsional)') }}">{{ old('description') }}</textarea>
            </div>
            <div class="form-group">
                <label class="cat-check-label">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <span>{{ __('Aktif') }}</span>
                </label>
            </div>
            <div class="cat-form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Simpan') }}</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> {{ __('Batal') }}</a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
