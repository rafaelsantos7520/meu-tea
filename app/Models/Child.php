<?php

namespace App\Models;

use App\Enums\SupportLevel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Child extends Model
{
    use HasFactory;

    protected $table = 'children';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'photo_path',
        'birth_date',
        'age_years',
        'weight_kg',
        'height_cm',
        'support_level',
        'allergies',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'age_years' => 'integer',
            'weight_kg' => 'decimal:2',
            'height_cm' => 'decimal:1',
            'support_level' => SupportLevel::class,
            'allergies' => 'array',
        ];
    }

    protected function computedAgeYears(): Attribute
    {
        return Attribute::get(function (): ?int {
            if ($this->birth_date !== null) {
                return $this->birth_date->age;
            }

            return $this->age_years;
        });
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->photo_path) {
                return null;
            }

            return Storage::disk('public')->url($this->photo_path);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function medications(): HasMany
    {
        return $this->hasMany(Medication::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function growthRecords(): HasMany
    {
        return $this->hasMany(GrowthRecord::class);
    }

    public function diaryEntries(): HasMany
    {
        return $this->hasMany(DiaryEntry::class);
    }
}
