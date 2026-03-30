<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subject_id',
        'planned_date',
        'planned_hours',
        'completed_hours',
        'status',
    ];

    protected $casts = [
        'planned_date' => 'date',
        'planned_hours' => 'decimal:2',
        'completed_hours' => 'decimal:2',
    ];

    /**
     * Get the user that owns the study plan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the subject that belongs to the study plan.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Calculate completion percentage.
     */
    public function getCompletionPercentageAttribute(): int
    {
        if ($this->planned_hours == 0) {
            return 0;
        }
        return min(100, round(($this->completed_hours / $this->planned_hours) * 100));
    }
}
