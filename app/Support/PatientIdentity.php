<?php

namespace App\Support;

use App\Models\Patient;

class PatientIdentity
{
    public static function resolve(): array
    {
        /** @var Patient|null $patient */
        $patient = auth('patient')->user();
        if ($patient) {
            return [
                'user' => $patient,
                'patient' => $patient,
                'patientId' => $patient->id,
                'email' => $patient->email,
                'phone' => $patient->Phone,
            ];
        }

        $user = auth('web')->user() ?? auth()->user();
        $patient = $user?->email
            ? Patient::with('translations')->where('email', $user->email)->first()
            : null;

        return [
            'user' => $user,
            'patient' => $patient,
            'patientId' => $patient?->id,
            'email' => $user?->email,
            'phone' => $patient?->Phone,
        ];
    }
}
