<?php

namespace App\Models;

use App\Enums\AppointmentCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'child_id',
        'category',
        'title',
        'is_recurring',
        'day_of_week',
        'date',
        'ends_on',
        'time',
        'reminder_minutes',
        'location_or_professional',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => AppointmentCategory::class,
            'is_recurring' => 'boolean',
            'day_of_week' => 'integer',
            'date' => 'date',
            'ends_on' => 'date',
            'reminder_minutes' => 'integer',
        ];
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}
