<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Doctor extends Authenticatable
{
    use Translatable;
    use HasFactory;

    public $translatedAttributes = ['name', 'bio', 'availability'];

    public bool $useTranslationFallback = true;

    protected $fillable = [
        'email',
        'email_verified_at',
        'password',
        'phone',
        'name',
        'section_id',
        'status',
        'number_of_statements',
    ];

    public function image(): MorphOne
    {
        // imageable  class in image Models
        return $this->morphOne(Image::class, 'imageable');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    // Keep the old relationship name for compatibility.
    public function doctorappointments(): BelongsToMany
    {
        return $this->belongsToMany(
            Appointment::class,
            'appointment_doctor'
        );
    }

    // New relationship name.
    public function appointments(): BelongsToMany
    {
        return $this->belongsToMany(
            Appointment::class,
            'appointment_doctor'
        );
    }

    public function doctorWorkingHours(): HasMany
    {
        return $this->hasMany(DoctorWorkingHour::class);
    }

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }
}
