<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\NotificationTemplateController;
use App\Http\Controllers\NotificationPreferencesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SlaSettingController;
use App\Http\Controllers\QuickReplyTemplateController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Locale switch (en/id)
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch')->where('locale', 'en|id');

// Auth Routes (throttle login: 5 attempts per minute to prevent brute force)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Change Password
    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('change-password');
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    // Preferensi Notifikasi (semua user login)
    Route::get('/notification-preferences', [NotificationPreferencesController::class, 'edit'])->name('notification-preferences.edit');
    Route::put('/notification-preferences', [NotificationPreferencesController::class, 'update'])->name('notification-preferences.update');

    // Profile & avatar (edit profil, upload foto)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Tickets
    Route::resource('tickets', TicketController::class);
    Route::get('/tickets/{parent}/sub-ticket/create', [TicketController::class, 'createSubTicket'])->name('tickets.sub-ticket.create');
    Route::post('/tickets/{parent}/sub-ticket', [TicketController::class, 'storeSubTicket'])->name('tickets.sub-ticket.store');
    Route::post('/tickets/{ticket}/related', [TicketController::class, 'storeRelated'])->name('tickets.related.store');
    Route::delete('/tickets/{ticket}/related/{related}', [TicketController::class, 'destroyRelated'])->name('tickets.related.destroy');
    Route::post('/tickets/{ticket}/feedback', [TicketController::class, 'storeFeedback'])->name('tickets.feedback.store');
    Route::post('/tickets/{ticket}/assign', [TicketController::class, 'assign'])->name('tickets.assign');
    Route::post('/tickets/{ticket}/reopen', [TicketController::class, 'reopen'])->name('tickets.reopen');
    Route::post('/tickets/{ticket}/close', [TicketController::class, 'close'])->name('tickets.close');
    
    // Chat
    Route::get('/tickets/{ticket}/chat', [ChatController::class, 'index'])->name('tickets.chat');
    Route::post('/tickets/{ticket}/chat', [ChatController::class, 'store'])->name('tickets.chat.store');
    Route::post('/tickets/{ticket}/typing', [ChatController::class, 'typing'])->name('tickets.typing');
    Route::post('/chat/{chatMessage}/read', [ChatController::class, 'markAsRead'])->name('chat.read');
    
    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::post('/reports/template', [ReportController::class, 'storeTemplate'])->name('reports.template.store');
    Route::delete('/reports/template/{template}', [ReportController::class, 'destroyTemplate'])->name('reports.template.destroy');

    // Management User (Admin only - Policy)
    Route::resource('users', UserController::class)->except(['show']);

    // Monitoring Teknisi (Admin only)
    Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');

    // Kategori (Admin only - Policy)
    Route::resource('categories', CategoryController::class)->except(['show']);

    // SLA per Kategori/Prioritas (Admin only - Policy)
    Route::resource('sla-settings', SlaSettingController::class)->except(['show']);

    // Template Balas Cepat (Admin & Teknisi - Policy)
    Route::resource('quick-reply-templates', QuickReplyTemplateController::class)->except(['show']);

    // Template Notifikasi (Admin only - Policy)
    Route::get('/notification-templates', [NotificationTemplateController::class, 'index'])->name('notification-templates.index');
    Route::get('/notification-templates/{notification_template}/edit', [NotificationTemplateController::class, 'edit'])->name('notification-templates.edit');
    Route::put('/notification-templates/{notification_template}', [NotificationTemplateController::class, 'update'])->name('notification-templates.update');

    // Notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Pengaturan (Admin only - logo)
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/logo', [SettingsController::class, 'updateLogo'])->name('settings.logo.update');
    Route::delete('/settings/logo', [SettingsController::class, 'removeLogo'])->name('settings.logo.remove');
    Route::put('/settings/address', [SettingsController::class, 'updateAddress'])->name('settings.address.update');
});

// API Routes for AJAX
Route::middleware('auth')->prefix('api')->group(function () {
    Route::get('/dashboard/stats', [DashboardController::class, 'statsApi'])->name('api.dashboard.stats');

    Route::get('/categories/{category}/sub-categories', function ($category) {
        $subCategories = \App\Models\SubCategory::where('category_id', $category)
            ->where('is_active', true)
            ->get(['id', 'name']);
        return response()->json($subCategories);
    });
});
