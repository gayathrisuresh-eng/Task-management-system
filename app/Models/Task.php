<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    public const PRIORITIES = [
        'low'    => 'Low',
        'medium' => 'Medium',
        'high'   => 'High',
    ];

    public const STATUSES = [
        'todo'        => 'To Do',
        'in_progress' => 'In Progress',
        'done'        => 'Done',
    ];

    public const DUE_FILTERS = [
        'overdue' => 'Overdue',
        'today'   => 'Due today',
        'week'    => 'Next 7 days',
        'none'    => 'No due date',
    ];

    public const SORTS = [
        'smart'    => 'Smart order',
        'newest'   => 'Newest first',
        'oldest'   => 'Oldest first',
        'due'      => 'Due date',
        'priority' => 'Priority',
        'title'    => 'Title A-Z',
    ];

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'priority',
        'status',
        'due_date',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'due_date'     => 'date',
            'completed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Task $task) {
            if ($task->status === 'done') {
                $task->completed_at ??= now();
            } else {
                $task->completed_at = null;
            }
        });
    }

    /* ---------- Relations ---------- */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /* ---------- Query scopes ---------- */

    public function scopeSearch(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        // % and _ ellaam literal characters-ah treat pannum
        $like = '%' . addcslashes($term, '%_\\') . '%';

        // Group pannirukkom: user_id AND (title LIKE .. OR description LIKE ..)
        $query->where(function (Builder $q) use ($like) {
            $q->where('title', 'like', $like)
              ->orWhere('description', 'like', $like);
        });
    }

    public function scopeWithStatus(Builder $query, ?string $status): void
    {
        if ($status !== null && isset(self::STATUSES[$status])) {
            $query->where('status', $status);
        }
    }

    public function scopeWithPriority(Builder $query, ?string $priority): void
    {
        if ($priority !== null && isset(self::PRIORITIES[$priority])) {
            $query->where('priority', $priority);
        }
    }

    public function scopeInCategory(Builder $query, ?string $value): void
    {
        if ($value === 'none') {
            $query->whereNull('category_id');
        } elseif ($value !== null && ctype_digit($value)) {
            $query->where('category_id', (int) $value);
        }
    }

    public function scopeDueFilter(Builder $query, ?string $value): void
    {
        $today = today()->toDateString();

        match ($value) {
            'overdue' => $query->whereNotNull('due_date')
                               ->where('due_date', '<', $today)
                               ->where('status', '!=', 'done'),
            'today'   => $query->where('due_date', $today),
            'week'    => $query->whereBetween('due_date', [$today, today()->addDays(6)->toDateString()])
                               ->where('status', '!=', 'done'),
            'none'    => $query->whereNull('due_date'),
            default   => null,
        };
    }

    public function scopeOrderedBy(Builder $query, ?string $sort): void
    {
        match ($sort) {
            'newest'   => $query->latest(),
            'oldest'   => $query->oldest(),
            'due'      => $query->orderByRaw('due_date IS NULL')->orderBy('due_date'),
            'priority' => $query->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
                                ->orderByRaw('due_date IS NULL')
                                ->orderBy('due_date'),
            'title'    => $query->orderBy('title'),
            default    => $query->orderByRaw("CASE WHEN status = 'done' THEN 1 ELSE 0 END")
                                ->orderByRaw('due_date IS NULL')
                                ->orderBy('due_date')
                                ->latest(),
        };

        // Tiebreaker: same value irundhaalum order stable-ah irukkum
        $query->orderByDesc('id');
    }

    /* ---------- Helpers ---------- */

    public function isOverdue(): bool
    {
        return $this->due_date !== null
            && $this->status !== 'done'
            && $this->due_date->isBefore(today());
    }

    public function dueLabel(): ?string
    {
        if (! $this->due_date) {
            return null;
        }
        if ($this->due_date->isToday()) {
            return 'Today';
        }
        if ($this->due_date->isTomorrow()) {
            return 'Tomorrow';
        }

        return $this->due_date->format('d M Y');
    }

    public function priorityBadge(): string
    {
        return match ($this->priority) {
            'high'   => 'badge-danger',
            'medium' => 'badge-warning',
            default  => 'badge-success',
        };
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'done'        => 'badge-success',
            'in_progress' => 'badge-info',
            default       => 'badge-neutral',
        };
    }
}