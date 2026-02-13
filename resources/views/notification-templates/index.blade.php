@extends('layouts.app')

@section('title', __('Template Notifikasi'))
@section('page-title', __('Template Notifikasi'))

@section('content')
<div class="nt-page">
<div class="card nt-card">
    <div class="card-header nt-card-header">
        <div class="card-title nt-card-title">{{ __('Daftar Template Email & WhatsApp') }}</div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('notification-templates.index') }}" class="nt-filter-form">
            <select name="channel" class="form-control nt-filter-channel">
                <option value="">{{ __('Semua Channel') }}</option>
                <option value="email" {{ request('channel') === 'email' ? 'selected' : '' }}>{{ __('Email') }}</option>
                <option value="whatsapp" {{ request('channel') === 'whatsapp' ? 'selected' : '' }}>{{ __('Notifikasi WhatsApp') }}</option>
            </select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> {{ __('Filter') }}</button>
            <a href="{{ route('notification-templates.index') }}" class="btn btn-secondary"><i class="fas fa-redo"></i> {{ __('Reset') }}</a>
        </form>

        <div class="table-container nt-table-wrap">
            <table class="table nt-table">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Slug') }}</th>
                        <th>{{ __('Channel') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($templates as $t)
                    <tr>
                        <td>{{ $t->name }}</td>
                        <td><code>{{ $t->slug }}</code></td>
                        <td><span class="badge badge-{{ $t->channel === 'email' ? 'info' : 'success' }}">{{ ucfirst($t->channel) }}</span></td>
                        <td>
                            @if($t->is_active)
                            <span class="badge badge-success">{{ __('Active') }}</span>
                            @else
                            <span class="badge badge-secondary">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('notification-templates.edit', $t) }}" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i> {{ __('Edit') }}</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="nt-empty text-center">{{ __('Belum ada template. Jalankan seeder: php artisan db:seed --class=NotificationTemplateSeeder') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($templates->hasPages())
        <div class="nt-pagination">{{ $templates->links() }}</div>
        @endif
    </div>
</div>

<p class="nt-footer-note">
    <strong>{{ __('Placeholder:') }}</strong> @{{ app_name }}, @{{ user_name }}, @{{ ticket_number }}, @{{ ticket_subject }}, @{{ message }}, @{{ url }}
</p>
</div>
@endsection
