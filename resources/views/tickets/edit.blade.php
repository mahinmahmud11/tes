@extends('layouts.app')

@section('title', __('Edit Tiket'))
@section('page-title', __('Edit Tiket') . ': ' . $ticket->ticket_number)

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">{{ __('Formulir Edit Tiket') }}</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('tickets.update', $ticket->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">{{ __('Category') }} *</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">{{ __('Pilih Kategori') }}</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $ticket->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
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
                    <option value="low" {{ old('priority', $ticket->priority) == 'low' ? 'selected' : '' }}>{{ __('Low') }}</option>
                    <option value="medium" {{ old('priority', $ticket->priority) == 'medium' ? 'selected' : '' }}>{{ __('Medium') }}</option>
                    <option value="high" {{ old('priority', $ticket->priority) == 'high' ? 'selected' : '' }}>{{ __('High') }}</option>
                    <option value="urgent" {{ old('priority', $ticket->priority) == 'urgent' ? 'selected' : '' }}>{{ __('Urgent') }}</option>
                </select>
            </div>

            @can('update', $ticket)
            @if(auth()->user()->isAdmin() || auth()->user()->isTechnician())
            <div class="form-group">
                <label class="form-label">{{ __('Status') }} *</label>
                <select name="status" class="form-control" required>
                    <option value="open" {{ old('status', $ticket->status) == 'open' ? 'selected' : '' }}>{{ __('Open') }}</option>
                    <option value="in_progress" {{ old('status', $ticket->status) == 'in_progress' ? 'selected' : '' }}>{{ __('In Progress') }}</option>
                    <option value="solved" {{ old('status', $ticket->status) == 'solved' ? 'selected' : '' }}>{{ __('Solved') }}</option>
                    <option value="closed" {{ old('status', $ticket->status) == 'closed' ? 'selected' : '' }}>{{ __('Closed') }}</option>
                </select>
            </div>
            @endif
            @endcan

            <div class="form-group">
                <label class="form-label">{{ __('Subject') }} *</label>
                <input type="text" name="subject" class="form-control" value="{{ old('subject', $ticket->subject) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('Deskripsi') }} *</label>
                <textarea name="description" class="form-control" rows="6" required>{{ old('description', $ticket->description) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('Additional attachments') }}</label>
                <input type="file" name="attachments[]" class="form-control" multiple>
                <small style="color: var(--text-muted); font-size: 12px;">{{ __('Maksimal 10MB per file') }}</small>
            </div>

            @if($ticket->attachments->count() > 0)
            <div class="form-group">
                <label class="form-label">{{ __('Current attachments') }}</label>
                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                    @foreach($ticket->attachments as $attachment)
                    <a href="{{ Storage::url($attachment->file_path) }}" target="_blank" class="btn btn-sm btn-secondary">
                        <i class="fas fa-file"></i> {{ $attachment->file_name }}
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="ticket-form-actions" style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> {{ __('Simpan Perubahan') }}
                </button>
                <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> {{ __('Cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>

<script>
const selectSubCategoryText = @json(__('Pilih Sub Kategori'));
// Load sub categories on page load
document.addEventListener('DOMContentLoaded', function() {
    const categoryId = {{ $ticket->category_id }};
    if (categoryId) {
        loadSubCategories(categoryId);
    }
});

document.getElementById('category_id').addEventListener('change', function() {
    const categoryId = this.value;
    loadSubCategories(categoryId);
});

function loadSubCategories(categoryId) {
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
                    if (subCategory.id == {{ $ticket->sub_category_id ?? 'null' }}) {
                        option.selected = true;
                    }
                    subCategorySelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error:', error));
    }
}
</script>
@endsection
