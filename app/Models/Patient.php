<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Schema;

class Patient extends Authenticatable
{
    use Translatable;
    use HasFactory;

    public $translatedAttributes = ['name', 'Address'];
    public bool $useTranslationFallback = true;

    protected $fillable = [
        'email',
        'password',
        'Date_Birth',
        'Phone',
        'Gender',
        'Blood_Group',
    ];

    protected $hidden = [
        'password',
    ];

    public function image(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'patient_id');
    }

    public function receiptAccounts()
    {
        return $this->hasMany(ReceiptAccount::class, 'patient_id');
    }

    public function patientAccounts()
    {
        return $this->hasMany(PatientAccount::class, 'patient_id');
    }

    public function rays()
    {
        return $this->hasMany(Ray::class, 'patient_id');
    }

    public function laboratories()
    {
        return $this->hasMany(Laboratorie::class, 'patient_id');
    }

    public function diagnostics()
    {
        return $this->hasMany(Diagnostic::class, 'patient_id');
    }

    public function appointmentsQuery()
    {
        $hasPatientId = Schema::hasColumn('appointments', 'patient_id');

        return Appointment::query()->where(function ($query) use ($hasPatientId) {
            $hasCondition = false;

            if ($hasPatientId) {
                $query->where('patient_id', $this->id);
                $hasCondition = true;
            }

            if ($this->email) {
                $hasCondition ? $query->orWhere('email', $this->email) : $query->where('email', $this->email);
                $hasCondition = true;
            }

            if ($this->Phone) {
                $hasCondition ? $query->orWhere('phone', $this->Phone) : $query->where('phone', $this->Phone);
            }
        });
    }

    public function doctor()
    {
        return $this->belongsTo(Invoice::class, 'doctor_id');
    }

    public function service()
    {
        return $this->belongsTo(Invoice::class, 'Service_id');
    }
}
