<?php

namespace App\Providers;

use App\Notifications\Channels\WhatsAppChannel;
use App\Services\WhatsAppService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\View;
use App\Models\Ticket;
use App\Models\User;
use App\Policies\TicketPolicy;
use App\Policies\UserPolicy;
use App\Models\ChatMessage;
use App\Models\NotificationTemplate;
use App\Models\QuickReplyTemplate;
use App\Models\SlaSetting;
use App\Models\Category;
use App\Policies\ChatMessagePolicy;
use App\Policies\NotificationTemplatePolicy;
use App\Policies\QuickReplyTemplatePolicy;
use App\Policies\SlaSettingPolicy;
use App\Policies\CategoryPolicy;
use App\Services\SiteSettings;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Ticket::class => TicketPolicy::class,
        ChatMessage::class => ChatMessagePolicy::class,
        NotificationTemplate::class => NotificationTemplatePolicy::class,
        SlaSetting::class => SlaSettingPolicy::class,
        QuickReplyTemplate::class => QuickReplyTemplatePolicy::class,
        Category::class => CategoryPolicy::class,
    ];

    public function register(): void
    {
        $this->app->singleton(WhatsAppService::class, function ($app) {
            $driver = config('whatsapp.driver', 'fonnte');
            $config = config('whatsapp.' . $driver, []);
            return new WhatsAppService($driver, $config);
        });
    }

    public function boot(): void
    {
        // Locale di-set di middleware SetLocale (setelah session dimuat)

        Gate::policy(Ticket::class, TicketPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(ChatMessage::class, ChatMessagePolicy::class);
        Gate::policy(NotificationTemplate::class, NotificationTemplatePolicy::class);
        Gate::policy(SlaSetting::class, SlaSettingPolicy::class);
        Gate::policy(QuickReplyTemplate::class, QuickReplyTemplatePolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);

        View::composer('layouts.app', function ($view) {
            $view->with('logoUrl', app(SiteSettings::class)->getLogoUrl());
            if (auth()->check()) {
                $view->with('notificationCount', auth()->user()->unreadNotifications()->count());
                $view->with('recentNotifications', auth()->user()->notifications()->latest()->limit(10)->get());
            }
        });

        View::composer('auth.login', function ($view) {
            $view->with('logoUrl', app(SiteSettings::class)->getLogoUrl());
        });

        Notification::extend('whatsapp', function ($app) {
            return new WhatsAppChannel($app->make(WhatsAppService::class));
        });
    }
}
