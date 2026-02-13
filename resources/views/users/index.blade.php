@extends('layouts.app')

@section('title', __('Management User'))
@section('page-title', __('Management User'))

@section('content')
<div class="um-page">
<div class="card um-card">
    <div class="card-header um-card-header">
        <div class="card-title um-card-title">{{ __('User List') }}</div>
        @can('create', App\Models\User::class)
        <a href="{{ route('users.create') }}" class="btn btn-primary um-btn-add">
            <i class="fas fa-plus"></i> {{ __('Add User') }}
        </a>
        @endcan
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('users.index') }}" class="um-filter-form">
            <input type="text" name="search" class="form-control um-filter-search" placeholder="{{ __('Search name or email...') }}" value="{{ request('search') }}">
            <select name="role_id" class="form-control um-filter-role">
                <option value="">{{ __('All Roles') }}</option>
                @foreach($roles as $role)
                <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>{{ $role->display_name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i> {{ __('Filter') }}</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary"><i class="fas fa-redo"></i> {{ __('Reset') }}</a>
        </form>

        <div class="table-container um-table-wrap">
            <table class="table um-table">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th>{{ __('Role') }}</th>
                        <th>{{ __('Phone') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Last active') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge badge-info">{{ $u->role->display_name }}</span></td>
                        <td>{{ $u->phone ?? '-' }}</td>
                        <td>
                            @if($u->is_active)
                            <span class="badge badge-success">{{ __('Active') }}</span>
                            @else
                            <span class="badge badge-danger">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td>{{ $u->last_activity_at ? $u->last_activity_at->diffForHumans() : '-' }}</td>
                        <td class="um-cell-actions">
                            <a href="{{ route('users.edit', $u->id) }}" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                            @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $u->id) }}" class="um-delete-form" onsubmit="return confirm('{{ __('Yakin hapus user ini?') }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="um-empty text-center">{{ __('Tidak ada user.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="um-pagination">{{ $users->links() }}</div>
    </div>
</div>
</div>
@endsection
