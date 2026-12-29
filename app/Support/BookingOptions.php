<?php

namespace App\Support;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorWorkingHour;
use App\Models\Hospital;
use App\Models\Section;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class BookingOptions
{
    public static function governorates(): array
    {
        return [
            'القاهرة',
            'الجيزة',
            'الإسكندرية',
            'القليوبية',
            'الدقهلية',
            'الشرقية',
            'الغربية',
            'المنوفية',
            'البحيرة',
            'كفر الشيخ',
            'دمياط',
            'بورسعيد',
            'الإسماعيلية',
            'السويس',
            'الفيوم',
            'بني سويف',
            'المنيا',
            'أسيوط',
            'سوهاج',
            'قنا',
            'الأقصر',
            'أسوان',
            'البحر الأحمر',
            'الوادي الجديد',
            'مطروح',
            'شمال سيناء',
            'جنوب سيناء',
        ];
    }

    public static function activeHospitalGovernorates(): array
    {
        if (! Schema::hasTable('hospitals') || ! Schema::hasColumn('hospitals', 'governorate')) {
            return [];
        }

        return Hospital::query()
            ->where('status', 1)
            ->whereNotNull('governorate')
            ->where('governorate', '!=', '')
            ->distinct()
            ->orderBy('governorate')
            ->pluck('governorate')
            ->all();
    }

    public static function timeSlots(): array
    {
        return [
            '09:00' => '09:00 صباحاً',
            '09:30' => '09:30 صباحاً',
            '10:00' => '10:00 صباحاً',
            '10:30' => '10:30 صباحاً',
            '11:00' => '11:00 صباحاً',
            '11:30' => '11:30 صباحاً',
            '12:00' => '12:00 ظهراً',
            '12:30' => '12:30 ظهراً',
            '13:00' => '01:00 مساءً',
            '13:30' => '01:30 مساءً',
            '14:00' => '02:00 مساءً',
            '14:30' => '02:30 مساءً',
            '15:00' => '03:00 مساءً',
            '15:30' => '03:30 مساءً',
            '16:00' => '04:00 مساءً',
            '16:30' => '04:30 مساءً',
            '17:00' => '05:00 مساءً',
            '17:30' => '05:30 مساءً',
            '18:00' => '06:00 مساءً',
            '18:30' => '06:30 مساءً',
            '19:00' => '07:00 مساءً',
            '19:30' => '07:30 مساءً',
            '20:00' => '08:00 مساءً',
            '20:30' => '08:30 مساءً',
            '21:00' => '09:00 مساءً',
        ];
    }

    public static function formatTime(?string $time): string
    {
        if (! $time) {
            return 'غير محدد';
        }

        $slots = self::timeSlots();

        return $slots[$time] ?? $time;
    }

    public static function activeHospitals(): Collection
    {
        if (! Schema::hasTable('hospitals')) {
            return collect();
        }

        return Hospital::with('translations')
            ->where('status', 1)
            ->orderBy('id')
            ->get();
    }

    public static function hospitalsForGovernorate(?string $governorate): Collection
    {
        if (! $governorate || ! Schema::hasTable('hospitals')) {
            return collect();
        }

        if (! Schema::hasColumn('hospitals', 'governorate')) {
            return collect();
        }

        return Hospital::with('translations')
            ->where('status', 1)
            ->where('governorate', $governorate)
            ->orderBy('id')
            ->get();
    }

    public static function sectionsForHospital(?int $hospitalId): Collection
    {
        if (! $hospitalId || ! Schema::hasColumn('sections', 'hospital_id')) {
            return collect();
        }

        return Section::with('translations')
            ->where('hospital_id', $hospitalId)
            ->get();
    }

    public static function doctorsForSelection(?int $hospitalId, ?int $sectionId): Collection
    {
        if (! $hospitalId || ! $sectionId || ! Schema::hasColumn('doctors', 'hospital_id')) {
            return collect();
        }

        return Doctor::with('translations')
            ->where('section_id', $sectionId)
            ->where('hospital_id', $hospitalId)
            ->where('status', 1)
            ->get();
    }

    public static function availableDatesForDoctor(Doctor $doctor, int $days = 14): array
    {
        if (! Schema::hasTable('doctor_working_hours')) {
            return [];
        }

        $workingHours = $doctor->doctorWorkingHours()
            ->where('is_active', true)
            ->get();

        if ($workingHours->isEmpty()) {
            return [];
        }

        $dates = [];
        $today = Carbon::today();
        for ($offset = 0; $offset < $days; $offset++) {
            $date = $today->copy()->addDays($offset);
            if ($workingHours->contains(
                static fn (DoctorWorkingHour $hour) => self::dayMatches($hour->day_of_week, $date)
            )) {
                $dates[] = $date->toDateString();
            }
        }

        return $dates;
    }

    public static function availableTimeSlots(Doctor $doctor, string $date): array
    {
        $dateValue = Carbon::parse($date);
        $hours = self::workingHoursForDate($doctor, $dateValue);
        if ($hours->isEmpty()) {
            return ['available' => [], 'booked' => []];
        }

        $appointmentsQuery = Appointment::query()
            ->where('doctor_id', $doctor->id)
            ->whereDate('appointment_patient', $dateValue->toDateString())
            ->whereIn('type', ['غير مؤكد', 'مؤكد']);
        $bookedTimes = (clone $appointmentsQuery)
            ->whereNotNull('appointment_time')
            ->pluck('appointment_time')
            ->all();
        $bookedTimes = array_map(static fn ($time) => substr((string) $time, 0, 5), $bookedTimes);

        if ((int) $doctor->number_of_statements > 0
            && (clone $appointmentsQuery)
                ->count() >= (int) $doctor->number_of_statements) {
            return ['available' => [], 'booked' => []];
        }

        $slots = [];
        foreach (self::timeSlots() as $time => $label) {
            $slotStart = Carbon::createFromFormat('H:i', $time);
            $slotEnd = $slotStart->copy()->addMinutes(30);

            if ($dateValue->isToday() && $slotStart->lessThanOrEqualTo(Carbon::now())) {
                continue;
            }

            foreach ($hours as $hour) {
                $start = Carbon::parse($hour->start_time);
                $end = Carbon::parse($hour->end_time);
                if (! $slotStart->lessThan($start) && ! $slotEnd->greaterThan($end)) {
                    if (in_array($time, $bookedTimes, true)) {
                        $slots['booked'][$time] = $label;
                    } else {
                        $slots['available'][$time] = $label;
                    }
                    break;
                }
            }
        }

        return [
            'available' => $slots['available'] ?? [],
            'booked' => $slots['booked'] ?? [],
        ];
    }

    private static function workingHoursForDate(Doctor $doctor, CarbonInterface $date): Collection
    {
        if (! Schema::hasTable('doctor_working_hours')) {
            return collect();
        }

        return $doctor->doctorWorkingHours()
            ->where('is_active', true)
            ->get()
            ->filter(static fn (DoctorWorkingHour $hour) => self::dayMatches($hour->day_of_week, $date))
            ->values();
    }

    private static function dayMatches(string $scheduledDay, CarbonInterface $date): bool
    {
        return in_array(strtolower(trim($scheduledDay)), [
            strtolower($date->format('l')),
            strtolower($date->format('D')),
            (string) $date->dayOfWeek,
        ], true);
    }
}
