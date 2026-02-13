@extends('layouts.app')

@section('title', __('Buat Tiket Baru'))
@section('page-title', __('Buat Tiket Baru'))

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">{{ __('Formulir Tiket Baru') }}</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label">{{ __('Category') }} *</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">{{ __('Pilih Kategori') }}</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('Sub Kategori') }}</label>
                <select name="sub_category_id" id="sub_category_id" class="form-control">
                    <option value="">{{ __('Pilih Sub Kategori') }}</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('Priority') }} *</label>
                <select name="priority" class="form-control" required>
                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>{{ __('Low') }}</option>
                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>{{ __('Medium') }}</option>
                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>{{ __('High') }}</option>
                    <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>{{ __('Urgent') }}</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('Subject') }} *</label>
                <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('Deskripsi') }} *</label>
                <textarea name="description" class="form-control" rows="6" required>{{ old('description') }}</textarea>
            </div>

            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px;">
                <i class="fas fa-info-circle"></i> {{ __('SLA (response & resolution time) is set automatically by category and priority. SLA is managed by Admin in SLA menu.') }}
            </p>

            <div class="form-group">
                <label class="form-label">{{ __('Lampiran') }}</label>
                <input type="file" name="attachments[]" class="form-control" multiple>
                <small style="color: var(--text-muted); font-size: 12px;">{{ __('Maksimal 10MB per file') }}</small>
            </div>

            <div class="ticket-form-actions" style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> {{ __('Simpan Tiket') }}
                </button>
                <a href="{{ route('tickets.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> {{ __('Cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>

<script>
const selectSubCategoryText = @json(__('Pilih Sub Kategori'));
document.getElementById('category_id').addEventListener('change', function() {
    const categoryId = this.value;
    const subCategorySelect = document.getElementById('sub_category_id');
    
    subCategorySelect.innerHTML = '<option value="">' + selectSubCategoryText + '</option>';
    
    if (categoryId) {
        fetch(`/api/categories/${categoryId}/sub-categories`)
            .then(response => response.json())
            .then(data => {
                data.forEach(subCategory => {
                    const option = document.createElement('option');
                    option.value = subCategory.id;
                    option.textContent = subCategory.name;
                    subCategorySelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error:', error));
    }
});
</script>
@endsection
