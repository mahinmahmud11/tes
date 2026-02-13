<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'phone',
        'avatar',
        'is_active',
        'last_activity_at',
        'notify_in_app',
        'notify_email',
        'notify_whatsapp',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = ['avatar_url'];

    public function getAvatarUrlAttribute(): ?string
    {
        if (empty($this->avatar)) {
            return null;
        }
        return \Illuminate\Support\Facades\Storage::disk('public')->url($this->avatar);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_activity_at' => 'datetime',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'user_id');
    }

    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_to');
    }

    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function hasRole(string $roleName): bool
    {
        return $this->role && $this->role->name === $roleName;
    }

    public function hasPermission(string $permission): bool
    {
        return $this->role && $this->role->hasPermission($permission);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isTechnician(): bool
    {
        return $this->hasRole('technician');
    }

    public function isSupervisor(): bool
    {
        return $this->hasRole('supervisor');
    }

    public function isUser(): bool
    {
        return $this->hasRole('user');
    }

    /**
     * Channel untuk broadcast notifikasi (harus sama dengan Echo.private('App.Models.User.{id}')).
     */
    public function receivesBroadcastNotificationsOn(): string
    {
        return 'App.Models.User.' . $this->getKey();
    }

    /**
     * Nomor untuk notifikasi WhatsApp (routeNotificationFor).
     */
    public function routeNotificationForWhatsApp(): ?string
    {
        return $this->phone ? trim($this->phone) : null;
    }

    /**
     * Apakah user ingin menerima notifikasi via channel ini? (default true jika null).
     */
    public function wantsNotification(string $channel): bool
    {
        return match ($channel) {
            'in_app' => (bool) ($this->notify_in_app ?? true),
            'email' => (bool) ($this->notify_email ?? true),
            'whatsapp' => (bool) ($this->notify_whatsapp ?? true),
            default => true,
        };
    }
}
