<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Progress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'total_planned',
        'total_completed',
        'completion_percentage',
    ];

    protected $casts = [
        'date' => 'date',
        'total_planned' => 'decimal:2',
        'total_completed' => 'decimal:2',
        'completion_percentage' => 'integer',
    ];

    /**
     * Get the user that owns the progress record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
