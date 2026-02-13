<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SlaSetting extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'priority',
        'response_time_hours',
        'resolution_time_hours',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Resolve SLA yang berlaku untuk tiket (kategori + prioritas).
     * Prioritas: (category + priority) > (category only) > (priority only) > (default).
     */
    public static function resolveForTicket(?int $categoryId, string $priority): ?self
    {
        $query = static::where('is_active', true)
            ->where(function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId)->orWhereNull('category_id');
            })
            ->where(function ($q) use ($priority) {
                $q->where('priority', $priority)->orWhereNull('priority');
            });

        return $query->orderByRaw('category_id IS NOT NULL DESC')
            ->orderByRaw('priority IS NOT NULL DESC')
            ->first();
    }

    public function getScopeDescriptionAttribute(): string
    {
        $parts = [];
        if ($this->category_id) {
            $parts[] = 'Kategori: ' . ($this->category?->name ?? $this->category_id);
        } else {
            $parts[] = 'Semua kategori';
        }
        if ($this->priority) {
            $parts[] = 'Prioritas: ' . ucfirst($this->priority);
        } else {
            $parts[] = 'Semua prioritas';
        }
        return implode(', ', $parts);
    }
}
