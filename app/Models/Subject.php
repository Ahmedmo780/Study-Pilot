<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'difficulty_level',
        'exam_date',
        'total_hours_needed',
        'hours_completed',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'difficulty_level' => 'integer',
        'total_hours_needed' => 'integer',
        'hours_completed' => 'integer',
    ];

    /**
     * Get the user that owns the subject.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the study plans for the subject.
     */
    public function studyPlans(): HasMany
    {
        return $this->hasMany(StudyPlan::class);
    }

    /**
     * Get the study sessions for the subject.
     */
    public function studySessions(): HasMany
    {
        return $this->hasMany(StudySession::class);
    }

    /**
     * Calculate remaining hours.
     */
    public function getRemainingHoursAttribute(): int
    {
        return max(0, $this->total_hours_needed - $this->hours_completed);
    }

    /**
     * Calculate days until exam.
     */
    public function getDaysUntilExamAttribute(): int
    {
        return now()->diffInDays($this->exam_date, false);
    }

    /**
     * Calculate priority score (higher = more urgent).
     */
    public function getPriorityScoreAttribute(): float
    {
        $daysUntilExam = $this->days_until_exam;
        if ($daysUntilExam <= 0) {
            return 100; // Exam passed, highest priority
        }
        
        // Higher difficulty = more weight
        $difficultyWeight = $this->difficulty_level * 2;
        
        // Less time until exam = higher priority
        $timeWeight = 100 / max(1, $daysUntilExam);
        
        return $difficultyWeight + $timeWeight;
    }
}
