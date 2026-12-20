<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;
    use Translatable;

    public $translatedAttributes = ['name'];
    public bool $useTranslationFallback = true;

    // protected $fillable = [];
    protected $fillable = [
        'doctor_id',
        'section_id',
        'name',
        'email',
        'phone',
        'notes',
        'type',
        'appointment',
    ];

    public function setBaseName(string $name): void
    {
        parent::setAttribute('name', $name);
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
