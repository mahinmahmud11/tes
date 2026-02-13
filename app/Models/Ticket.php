<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $fillable = [
        'parent_id',
        'ticket_number',
        'user_id',
        'assigned_to',
        'category_id',
        'sub_category_id',
        'priority',
        'status',
        'subject',
        'description',
        'sla_setting_id',
        'response_due_at',
        'resolution_due_at',
        'responded_at',
        'resolved_at',
        'closed_at',
        'is_overdue',
        'reopen_count',
        'rating',
        'feedback_comment',
        'feedback_at',
    ];

    protected function casts(): array
    {
        return [
            'response_due_at' => 'datetime',
            'resolution_due_at' => 'datetime',
            'responded_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
            'is_overdue' => 'boolean',
            'feedback_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignedTechnician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function slaSetting(): BelongsTo
    {
        return $this->belongsTo(SlaSetting::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function timelines(): HasMany
    {
        return $this->hasMany(TicketTimeline::class);
    }

    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Ticket::class, 'parent_id');
    }

    /** Related tickets (bidirectional): where this ticket is ticket_id or related_ticket_id */
    public function relatedAsFirst(): BelongsToMany
    {
        return $this->belongsToMany(Ticket::class, 'ticket_relations', 'ticket_id', 'related_ticket_id')
            ->withTimestamps();
    }

    public function relatedAsSecond(): BelongsToMany
    {
        return $this->belongsToMany(Ticket::class, 'ticket_relations', 'related_ticket_id', 'ticket_id')
            ->withTimestamps();
    }

    /** All related tickets (merged from both directions) */
    public function getRelatedTicketsAttribute(): \Illuminate\Database\Eloquent\Collection
    {
        if (!isset($this->relations['relatedAsFirst'])) {
            $this->load(['relatedAsFirst', 'relatedAsSecond']);
        }
        return $this->relatedAsFirst->merge($this->relatedAsSecond)->unique('id');
    }

    public function checkSlaOverdue(): void
    {
        $now = now();
        $isOverdue = false;

        if ($this->status === 'open' && $this->response_due_at && $now->gt($this->response_due_at)) {
            $isOverdue = true;
        }

        if (in_array($this->status, ['open', 'in_progress']) && $this->resolution_due_at && $now->gt($this->resolution_due_at)) {
            $isOverdue = true;
        }

        if ($this->is_overdue !== $isOverdue) {
            $this->update(['is_overdue' => $isOverdue]);
        }
    }

    public function canReopen(): bool
    {
        return in_array($this->status, ['solved', 'closed']);
    }
}
