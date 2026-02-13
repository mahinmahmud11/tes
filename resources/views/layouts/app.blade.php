<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark" id="html-theme">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-id" content="{{ auth()->id() }}">
    <title>@yield('title', 'Helpzen Helpdesk')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            @if(!empty($logoUrl))
                <a href="{{ route('dashboard') }}" class="sidebar-logo-link">
                    <img src="{{ $logoUrl }}" alt="Logo" class="sidebar-logo-img">
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="sidebar-logo-text">Helpzen</a>
            @endif
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') || request()->routeIs('*.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>{{ __('Dashboard') }}</span>
                </a>
            </li>
            @can('create', App\Models\Ticket::class)
            <li>
                <a href="{{ route('tickets.create') }}" class="{{ request()->routeIs('tickets.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle"></i>
                    <span>{{ __('Create Ticket') }}</span>
                </a>
            </li>
            @endcan
            <li>
                <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') && !request()->routeIs('tickets.create') ? 'active' : '' }}">
                    <i class="fas fa-ticket-alt"></i>
                    <span>{{ __('My Tickets') }}</span>
                </a>
            </li>
            @if(auth()->user()->isAdmin() || auth()->user()->isTechnician() || auth()->user()->isSupervisor())
            <li>
                <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>{{ __('Reports') }}</span>
                </a>
            </li>
            <li>
                <a href="{{ route('quick-reply-templates.index') }}" class="{{ request()->routeIs('quick-reply-templates.*') ? 'active' : '' }}">
                    <i class="fas fa-reply"></i>
                    <span>{{ __('Template Balas Cepat') }}</span>
                </a>
            </li>
            @endif
            @if(auth()->user()->isAdmin() || auth()->user()->isSupervisor())
            <li>
                <a href="{{ route('monitoring.index') }}" class="{{ request()->routeIs('monitoring.*') ? 'active' : '' }}">
                    <i class="fas fa-desktop"></i>
                    <span>{{ __('Monitoring') }}</span>
                </a>
            </li>
            <li>
                <a href="{{ route('sla-settings.index') }}" class="{{ request()->routeIs('sla-settings.*') ? 'active' : '' }}">
                    <i class="fas fa-clock"></i>
                    <span>{{ __('SLA per Kategori/Prioritas') }}</span>
                </a>
            </li>
            @endif
            @if(auth()->user()->isAdmin())
            <li>
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i>
                    <span>{{ __('Management User') }}</span>
                </a>
            </li>
            <li>
                <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i>
                    <span>{{ __('Kategori') }}</span>
                </a>
            </li>
            @endif
            <li class="sidebar-menu-parent {{ request()->routeIs('profile.*', 'change-password', 'notification-preferences.*', 'notification-templates.*', 'settings.*') ? 'open' : '' }}">
                <a href="#" class="sidebar-parent-link" data-toggle="submenu" aria-expanded="{{ request()->routeIs('profile.*', 'change-password', 'notification-preferences.*', 'notification-templates.*', 'settings.*') ? 'true' : 'false' }}">
                    <i class="fas fa-cog"></i>
                    <span>{{ __('Pengaturan') }}</span>
                    <i class="fas fa-chevron-down sidebar-submenu-arrow"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <i class="fas fa-user"></i>
                            <span>{{ __('Profil') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('change-password') }}" class="{{ request()->routeIs('change-password') ? 'active' : '' }}">
                            <i class="fas fa-key"></i>
                            <span>{{ __('Change Password') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('notification-preferences.edit') }}" class="{{ request()->routeIs('notification-preferences.*') ? 'active' : '' }}">
                            <i class="fas fa-bell"></i>
                            <span>{{ __('Preferensi Notifikasi') }}</span>
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                    <li>
                        <a href="{{ route('notification-templates.index') }}" class="{{ request()->routeIs('notification-templates.*') ? 'active' : '' }}">
                            <i class="fas fa-file-alt"></i>
                            <span>{{ __('Template Notifikasi') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <i class="fas fa-image"></i>
                            <span>{{ __('Logo Aplikasi') }}</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
            <li>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>{{ __('Logout') }}</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

    <div class="main-content">
        <div class="topbar">
            <button type="button" class="btn-sidebar-toggle" id="btnSidebarToggle" aria-label="{{ __('Menu') }}" title="{{ __('Menu') }}">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-left">
                <h1>@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="topbar-right" style="display: flex; align-items: center; gap: 16px;">
                {{-- Theme toggle (dark/light) --}}
                <button type="button" class="btn-theme-toggle" id="btnThemeToggle" aria-label="{{ __('Tema') }}" title="{{ __('Ganti tema') }}">
                    <i class="fas fa-moon" id="theme-icon-dark"></i>
                    <i class="fas fa-sun" id="theme-icon-light" style="display: none;"></i>
                </button>
                {{-- Language switch (en/id) --}}
                <div class="lang-switch">
                    <a href="{{ route('locale.switch', 'id') }}" class="lang-btn {{ app()->getLocale() === 'id' ? 'active' : '' }}" title="Bahasa Indonesia">ID</a>
                    <span class="lang-sep">|</span>
                    <a href="{{ route('locale.switch', 'en') }}" class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}" title="English">EN</a>
                </div>
                {{-- Notifikasi (badge + dropdown) --}}
                <div class="notification-dropdown" style="position: relative;">
                    <button type="button" class="btn-notification" id="btnNotification" aria-label="{{ __('Notifications') }}" title="{{ __('Notifications') }}">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge" id="notificationBadge" style="{{ (isset($notificationCount) && $notificationCount > 0) ? '' : 'display: none;' }}">{{ isset($notificationCount) && $notificationCount > 0 ? ($notificationCount > 99 ? '99+' : $notificationCount) : '' }}</span>
                    </button>
                    <div class="notification-backdrop" id="notificationBackdrop"></div>
                    <div class="notification-panel" id="notificationPanel" style="display: none;">
                        <div class="notification-panel-header">
                            <span>{{ __('Notifications') }}</span>
                            <form method="POST" action="{{ route('notifications.read-all') }}" style="margin: 0;" id="notificationReadAllForm">
                                @csrf
                                <button type="submit" class="btn-link-sm" id="notificationMarkAllReadBtn">{{ __('Mark all as read') }}</button>
                            </form>
                        </div>
                        <div class="notification-panel-body" id="notificationPanelBody">
                            @forelse(isset($recentNotifications) ? $recentNotifications : [] as $notif)
                            @php $data = is_array($notif->data) ? $notif->data : json_decode($notif->data, true); @endphp
                            <a href="{{ $data['url'] ?? '#' }}" class="notification-item {{ $notif->read_at ? '' : 'unread' }}" data-id="{{ $notif->id }}">
                                <div class="notification-item-text">{{ $data['message'] ?? __('Notifications') }}</div>
                                <div class="notification-item-time">{{ $notif->created_at->diffForHumans() }}</div>
                            </a>
                            @empty
                            <div class="notification-empty" id="notificationEmpty">{{ __('No notifications') }}</div>
                            @endforelse
                        </div>
                        <div class="notification-panel-footer">
                            <a href="{{ route('tickets.index') }}">{{ __('View all tickets') }}</a>
                        </div>
                    </div>
                </div>
                <a href="{{ route('profile.edit') }}" class="user-menu" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: inherit; border-radius: 8px; padding: 4px 8px; transition: background 0.2s;" title="{{ __('Profil') }}">
                    <div class="user-avatar" style="width: 40px; height: 40px; border-radius: 50%; background: var(--accent); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 16px; overflow: hidden; flex-shrink: 0;">
                        @if(auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <div style="font-weight: 600; font-size: 14px;">{{ auth()->user()->name }}</div>
                        <div style="font-size: 12px; color: var(--text-muted);">{{ auth()->user()->role->display_name }}</div>
                    </div>
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')

        <footer class="app-footer">
            <div class="app-footer-inner">
                <span class="app-footer-app">{{ config('app.name') }} v{{ config('app.version') }}</span>
                <span class="app-footer-sep">|</span>
                <span class="app-footer-browser">{{ __('Browser') }}: <span id="footer-browser">—</span></span>
                <span class="app-footer-sep">|</span>
                <span class="app-footer-ip">{{ __('IP Jaringan') }}: {{ request()->ip() ?: '—' }}</span>
                <span class="app-footer-sep">|</span>
                <span class="app-footer-timezone">{{ __('Timezone') }}: <span id="footer-timezone">—</span></span>
                <span class="app-footer-sep">|</span>
                <span class="app-footer-date">{{ __('Tanggal') }}: <span id="footer-date">—</span></span>
            </div>
        </footer>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Notification Button & Badge */
        .btn-notification { position: relative; width: 40px; height: 40px; border-radius: 8px; border: 1px solid var(--border); background: var(--bg-tertiary); color: var(--text-secondary); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
        .btn-notification:hover { background: var(--bg-hover); color: var(--text-primary); }
        .btn-notification:active { transform: scale(0.95); }
        .notification-badge { position: absolute; top: -4px; right: -4px; min-width: 18px; height: 18px; padding: 0 5px; border-radius: 9px; background: var(--danger); color: #fff; font-size: 11px; font-weight: 600; display: flex; align-items: center; justify-content: center; }
        
        /* Notification Panel - Desktop */
        .notification-panel { position: absolute; top: 100%; right: 0; margin-top: 8px; width: 360px; max-height: 400px; background: var(--bg-secondary); border: 1px solid var(--border); border-radius: 8px; box-shadow: 0 8px 24px var(--shadow-lg); z-index: 1000; overflow: hidden; }
        .notification-panel-header { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; border-bottom: 1px solid var(--border); font-weight: 600; font-size: 14px; }
        .btn-link-sm { background: none; border: none; color: var(--accent); cursor: pointer; font-size: 12px; padding: 0; transition: opacity 0.2s; }
        .btn-link-sm:hover { opacity: 0.8; }
        .btn-link-sm:active { opacity: 0.6; }
        .notification-panel-body { max-height: 320px; overflow-y: auto; }
        .notification-item { display: block; padding: 12px 16px; border-bottom: 1px solid var(--border); color: var(--text-secondary); text-decoration: none; transition: background 0.2s; }
        .notification-item:hover { background: var(--bg-hover); }
        .notification-item:active { background: var(--bg-hover); }
        .notification-item.unread { background: rgba(14, 132, 32, 0.08); }
        .notification-item-text { font-size: 13px; margin-bottom: 4px; line-height: 1.4; }
        .notification-item-time { font-size: 11px; color: var(--text-muted); }
        .notification-empty { padding: 24px; text-align: center; color: var(--text-muted); font-size: 14px; }
        .notification-panel-footer { padding: 10px 16px; border-top: 1px solid var(--border); text-align: center; }
        .notification-panel-footer a { color: var(--accent); font-size: 13px; text-decoration: none; transition: opacity 0.2s; }
        .notification-panel-footer a:hover { opacity: 0.8; }
        .notification-panel-footer a:active { opacity: 0.6; }
        
        /* Notification Backdrop (untuk mobile) */
        .notification-backdrop { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 999; }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            /* Notification Button - lebih besar untuk touch */
            .btn-notification { width: 44px; height: 44px; }
            .notification-badge { min-width: 20px; height: 20px; font-size: 12px; top: -6px; right: -6px; }
            
            /* Notification Panel - Mobile */
            .notification-panel { 
                position: fixed; 
                top: auto; 
                bottom: 0; 
                left: 0; 
                right: 0; 
                width: 100%; 
                max-width: 100%; 
                max-height: 85vh; 
                margin: 0; 
                border-radius: 16px 16px 0 0; 
                box-shadow: 0 -4px 24px var(--shadow-lg);
                transform: translateY(100%);
                transition: transform 0.3s ease-out;
            }
            .notification-panel.show { transform: translateY(0); }
            
            /* Backdrop untuk mobile */
            .notification-backdrop.show { display: block; }
            
            /* Header - lebih besar untuk mobile */
            .notification-panel-header { 
                padding: 16px 20px; 
                font-size: 16px; 
            }
            .btn-link-sm { font-size: 14px; padding: 4px 8px; }
            
            /* Body - lebih besar untuk mobile */
            .notification-panel-body { 
                max-height: calc(85vh - 120px); 
                -webkit-overflow-scrolling: touch; 
            }
            .notification-item { 
                padding: 16px 20px; 
                min-height: 60px; 
            }
            .notification-item-text { 
                font-size: 15px; 
                margin-bottom: 6px; 
                line-height: 1.5; 
            }
            .notification-item-time { 
                font-size: 13px; 
            }
            .notification-empty { 
                padding: 32px 20px; 
                font-size: 15px; 
            }
            
            /* Footer - lebih besar untuk mobile */
            .notification-panel-footer { 
                padding: 14px 20px; 
            }
            .notification-panel-footer a { 
                font-size: 15px; 
                font-weight: 500; 
                padding: 8px 16px; 
                display: inline-block; 
            }
        }
        
        /* Tablet Responsive */
        @media (min-width: 769px) and (max-width: 1024px) {
            .notification-panel { width: 400px; }
        }
        
        /* User Menu & Theme Toggle */
        .user-menu:hover { background: var(--bg-hover); }
        .btn-theme-toggle { width: 40px; height: 40px; border-radius: 8px; border: 1px solid var(--border); background: var(--bg-tertiary); color: var(--text-secondary); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px; transition: background 0.2s, color 0.2s; }
        .btn-theme-toggle:hover { background: var(--bg-hover); color: var(--text-primary); }
        .btn-theme-toggle:active { transform: scale(0.95); }
        
        /* Footer */
        .app-footer { margin-top: 24px; padding: 12px 0; border-top: 1px solid var(--border); font-size: 12px; color: var(--text-muted); }
        .app-footer-inner { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .app-footer-sep { color: var(--border); user-select: none; }
        .app-footer-app { font-weight: 500; color: var(--text-secondary); }
    </style>
    <script>
        // Notification Panel Toggle - Responsive
        (function() {
            var btn = document.getElementById('btnNotification');
            var panel = document.getElementById('notificationPanel');
            var backdrop = document.getElementById('notificationBackdrop');
            var isMobile = window.innerWidth <= 768;
            
            function updateMobileState() {
                isMobile = window.innerWidth <= 768;
            }
            
            window.addEventListener('resize', updateMobileState);
            
            function openPanel() {
                if (isMobile) {
                    panel.style.display = 'block';
                    backdrop.classList.add('show');
                    panel.classList.add('show');
                    document.body.style.overflow = 'hidden';
                } else {
                    panel.style.display = 'block';
                }
            }
            
            function closePanel() {
                if (isMobile) {
                    panel.classList.remove('show');
                    backdrop.classList.remove('show');
                    setTimeout(function() {
                        panel.style.display = 'none';
                        document.body.style.overflow = '';
                    }, 300);
                } else {
                    panel.style.display = 'none';
                }
            }
            
            function togglePanel(e) {
                if (e) e.stopPropagation();
                if (panel.style.display === 'none' || !panel.style.display) {
                    openPanel();
                } else {
                    closePanel();
                }
            }
            
            btn?.addEventListener('click', togglePanel);
            
            // Close on backdrop click (mobile)
            backdrop?.addEventListener('click', function(e) {
                e.stopPropagation();
                closePanel();
            });
            
            // Close on outside click (desktop)
            document.addEventListener('click', function(e) {
                if (!isMobile) {
                    if (panel && panel.style.display === 'block') {
                        if (!panel.contains(e.target) && !btn.contains(e.target)) {
                            closePanel();
                        }
                    }
                }
            });
            
            // Close on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && panel && panel.style.display === 'block') {
                    closePanel();
                }
            });
            
            // Close panel when notification item is clicked (mobile only)
            var notificationItems = document.querySelectorAll('.notification-item');
            notificationItems.forEach(function(item) {
                item.addEventListener('click', function() {
                    if (isMobile) {
                        setTimeout(function() {
                            closePanel();
                        }, 200);
                    }
                });
            });
            
            // Expose closePanel function globally for other scripts
            window.closeNotificationPanel = closePanel;
        })();
        (function() {
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebarOverlay');
            var btnToggle = document.getElementById('btnSidebarToggle');
            function closeSidebar() {
                if (sidebar) sidebar.classList.remove('open');
                if (overlay) overlay.classList.remove('open');
                document.body.classList.remove('sidebar-open');
            }
            function openSidebar() {
                if (sidebar) sidebar.classList.add('open');
                if (overlay) overlay.classList.add('open');
                document.body.classList.add('sidebar-open');
            }
            function toggleSidebar() {
                if (sidebar && sidebar.classList.contains('open')) closeSidebar();
                else openSidebar();
            }
            if (btnToggle) btnToggle.addEventListener('click', toggleSidebar);
            if (overlay) overlay.addEventListener('click', closeSidebar);
            document.querySelectorAll('.sidebar-menu a:not(.sidebar-parent-link)').forEach(function(a) {
                a.addEventListener('click', function() { closeSidebar(); });
            });
            document.querySelectorAll('.sidebar-parent-link[data-toggle="submenu"]').forEach(function(a) {
                a.addEventListener('click', function(e) {
                    e.preventDefault();
                    var parent = this.closest('.sidebar-menu-parent');
                    if (parent) parent.classList.toggle('open');
                });
            });
        })();
        (function() {
            var el = document.getElementById('footer-browser');
            if (!el) return;
            var ua = navigator.userAgent;
            var name = 'Browser';
            if (ua.indexOf('Firefox') > -1) name = 'Firefox';
            else if (ua.indexOf('Edg') > -1) name = 'Edge';
            else if (ua.indexOf('Chrome') > -1 && ua.indexOf('Edg') === -1) name = 'Chrome';
            else if (ua.indexOf('Safari') > -1 && ua.indexOf('Chrome') === -1) name = 'Safari';
            else if (ua.indexOf('Opera') > -1 || ua.indexOf('OPR') > -1) name = 'Opera';
            el.textContent = name;
        })();
        (function() {
            var el = document.getElementById('footer-timezone');
            if (!el) return;
            try {
                var tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
                el.textContent = tz || '—';
            } catch (e) {
                el.textContent = '—';
            }
        })();
        (function() {
            var THEME_KEY = 'helpzen_theme';
            var html = document.documentElement;
            var btn = document.getElementById('btnThemeToggle');
            var iconDark = document.getElementById('theme-icon-dark');
            var iconLight = document.getElementById('theme-icon-light');
            function getTheme() { return localStorage.getItem(THEME_KEY) || 'dark'; }
            function setTheme(theme) {
                theme = theme || (html.getAttribute('data-theme') === 'light' ? 'dark' : 'light');
                html.setAttribute('data-theme', theme);
                localStorage.setItem(THEME_KEY, theme);
                if (iconDark && iconLight) {
                    iconDark.style.display = theme === 'dark' ? 'inline-block' : 'none';
                    iconLight.style.display = theme === 'light' ? 'inline-block' : 'none';
                }
            }
            var saved = getTheme();
            html.setAttribute('data-theme', saved);
            if (iconDark && iconLight) {
                iconDark.style.display = saved === 'dark' ? 'inline-block' : 'none';
                iconLight.style.display = saved === 'light' ? 'inline-block' : 'none';
            }
            if (btn) btn.addEventListener('click', function() { setTheme(html.getAttribute('data-theme') === 'light' ? 'dark' : 'light'); });
        })();
        (function() {
            var el = document.getElementById('footer-date');
            if (!el) return;
            try {
                var now = new Date();
                var lang = (document.documentElement.getAttribute('lang') || 'id').split('-')[0];
                var locale = lang === 'id' ? 'id-ID' : 'en-US';
                el.textContent = now.toLocaleDateString(locale, { day: '2-digit', month: 'long', year: 'numeric' });
            } catch (e) {
                el.textContent = new Date().toLocaleDateString();
            }
        })();
        // Prevent panel click from closing (handled by new responsive script)
        document.getElementById('notificationPanel')?.addEventListener('click', function(e) { 
            // Only stop propagation on desktop, allow on mobile for backdrop
            if (window.innerWidth > 768) {
                e.stopPropagation(); 
            }
        });

        // Notifikasi realtime: subscribe ke channel user (App.Models.User.{id}), update badge & dropdown
        // Penting: jalankan "php artisan queue:work" agar broadcast notifikasi terkirim ke Pusher
        (function subscribeNotifications(retries) {
            retries = retries || 0;
            if (typeof window.Echo === 'undefined') {
                if (retries < 150) setTimeout(function() { subscribeNotifications(retries + 1); }, 100);
                return;
            }
            var meta = document.querySelector('meta[name="user-id"]');
            var userId = meta ? meta.getAttribute('content') : null;
            if (!userId) return;
            function updateNotificationUI(payload) {
                var data = payload && (payload.data || payload);
                if (!data) return;
                var msg = (data.message != null ? data.message : data.body) || 'Notifikasi baru';
                var url = (data.url != null ? data.url : data.link) || '#';
                var badge = document.getElementById('notificationBadge');
                if (badge) {
                    var n = parseInt(badge.textContent, 10) || 0;
                    badge.textContent = n + 1 > 99 ? '99+' : n + 1;
                    badge.style.display = '';
                }
                var body = document.getElementById('notificationPanelBody');
                if (body) {
                    var empty = document.getElementById('notificationEmpty');
                    if (empty) empty.style.display = 'none';
                    var a = document.createElement('a');
                    a.href = url;
                    a.className = 'notification-item unread';
                    a.innerHTML = '<div class="notification-item-text">' + (String(msg).replace(/</g, '&lt;').replace(/>/g, '&gt;')) + '</div><div class="notification-item-time">Baru saja</div>';
                    body.insertBefore(a, body.firstChild);
                    
                    // Add click handler untuk close panel di mobile
                    if (window.innerWidth <= 768) {
                        a.addEventListener('click', function() {
                            setTimeout(function() {
                                if (window.closeNotificationPanel) {
                                    window.closeNotificationPanel();
                                }
                            }, 200);
                        });
                    }
                }
            }
            try {
                window.Echo.private('App.Models.User.' + userId).notification(updateNotificationUI);
            } catch (e) { console.warn('Notification Echo:', e); }
        })();

        // Mark all as read: submit via AJAX lalu update badge & panel agar tidak reload
        document.getElementById('notificationReadAllForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            var form = this;
            var btn = document.getElementById('notificationMarkAllReadBtn');
            if (btn) btn.disabled = true;
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '' }
            }).then(function(r) { return r.json(); }).then(function() {
                var badge = document.getElementById('notificationBadge');
                if (badge) { badge.style.display = 'none'; badge.textContent = ''; }
                document.querySelectorAll('#notificationPanelBody .notification-item.unread').forEach(function(el) { el.classList.remove('unread'); });
            }).finally(function() { if (btn) btn.disabled = false; });
        });
    </script>
</body>
</html>
