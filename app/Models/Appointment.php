<?php

namespace App\Models;

use App\Support\BookingOptions;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;
    use Translatable;

    public const STATUS_UNCONFIRMED = 'غير مؤكد';
    public const STATUS_CONFIRMED = 'مؤكد';
    public const STATUS_FINISHED = 'منتهي';

    public $translatedAttributes = ['name'];
    public bool $useTranslationFallback = true;

    protected $fillable = [
        'patient_id',
        'hospital_id',
        'doctor_id',
        'section_id',
        'governorate',
        'name',
        'email',
        'phone',
        'notes',
        'type',
        'appointment',
        'appointment_patient',
        'appointment_time',
    ];

    public function setBaseName(string $name): void
    {
        parent::setAttribute('name', $name);
    }

    public function getFormattedTimeAttribute(): string
    {
        return BookingOptions::formatTime($this->appointment_time);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class, 'hospital_id');
    }

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'appointment_doctor');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }
}
