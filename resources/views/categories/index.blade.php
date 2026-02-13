@extends('layouts.app')

@section('title', __('Daftar Kategori'))
@section('page-title', __('Daftar Kategori'))

@section('content')
<div class="cat-page">
<div class="card cat-card">
    <div class="card-header cat-card-header">
        <div class="card-title cat-card-title">{{ __('Daftar Kategori') }}</div>
        @can('create', App\Models\Category::class)
        <a href="{{ route('categories.create') }}" class="btn btn-primary cat-btn-add">
            <i class="fas fa-plus"></i> {{ __('Tambah Kategori') }}
        </a>
        @endcan
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('categories.index') }}" class="cat-filter-form">
            <input type="text" name="search" class="form-control cat-filter-search" value="{{ request('search') }}" placeholder="{{ __('Cari nama/deskripsi...') }}">
            <select name="is_active" class="form-control cat-filter-status">
                <option value="">{{ __('Semua Status') }}</option>
                <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>{{ __('Aktif') }}</option>
                <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>{{ __('Nonaktif') }}</option>
            </select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i> {{ __('Cari') }}</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary"><i class="fas fa-redo"></i> {{ __('Reset') }}</a>
        </form>

        <div class="table-container cat-table-wrap">
            <table class="table cat-table">
                <thead>
                    <tr>
                        <th>{{ __('Nama Kategori') }}</th>
                        <th>{{ __('Deskripsi') }}</th>
                        <th>{{ __('Sub-kategori') }}</th>
                        <th>{{ __('Tiket') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ Str::limit($category->description, 50) ?: '—' }}</td>
                        <td>{{ $category->sub_categories_count ?? 0 }}</td>
                        <td>{{ $category->tickets_count ?? 0 }}</td>
                        <td>
                            @if($category->is_active)
                            <span class="badge badge-success">{{ __('Aktif') }}</span>
                            @else
                            <span class="badge badge-secondary">{{ __('Nonaktif') }}</span>
                            @endif
                        </td>
                        <td class="cat-cell-actions">
                            @can('update', $category)
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                            @endcan
                            @can('delete', $category)
                            <form method="POST" action="{{ route('categories.destroy', $category) }}" class="cat-delete-form" onsubmit="return confirm('{{ __('Yakin hapus kategori ini?') }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="cat-empty text-center">{{ __('Belum ada kategori.') }} @can('create', App\Models\Category::class) <a href="{{ route('categories.create') }}">{{ __('Tambah Kategori') }}</a> @endcan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
        <div class="cat-pagination">{{ $categories->links() }}</div>
        @endif
    </div>
</div>
</div>
@endsection
