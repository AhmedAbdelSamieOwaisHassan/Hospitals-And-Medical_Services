@php
    $hospitalOptions = $hospitals->map(function ($hospital) {
        return [
            'id' => (int) $hospital->id,
            'governorate' => (string) ($hospital->governorate ?? ''),
            'name' => (string) $hospital->name,
        ];
    })->values();

    $sectionOptions = $sections->map(function ($section) {
        return [
            'id' => (int) $section->id,
            'hospital_id' => (int) ($section->hospital_id ?? 0),
            'name' => (string) $section->name,
            'doctors' => $section->doctors
                ->where('status', 1)
                ->map(function ($doctor) {
                    return [
                        'id' => (int) $doctor->id,
                        'hospital_id' => (int) ($doctor->hospital_id ?? 0),
                        'name' => (string) $doctor->name,
                    ];
                })->values(),
        ];
    })->values();
@endphp

<script>
(function () {
    'use strict';

    const hospitals = @json($hospitalOptions);
    const sections = @json($sectionOptions);

    function getSelect(selector) {
        if (!selector) {
            return null;
        }

        try {
            return document.querySelector(selector);
        } catch (error) {
            return null;
        }
    }

    function fillSelect(select, items, placeholder, selectedValue) {
        if (!select) {
            return;
        }

        select.innerHTML = '';

        const firstOption = document.createElement('option');
        firstOption.value = '';
        firstOption.textContent = placeholder;
        select.appendChild(firstOption);

        items.forEach(function (item) {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name;

            if (String(item.id) === String(selectedValue)) {
                option.selected = true;
            }

            select.appendChild(option);
        });

        if (
            selectedValue &&
            !items.some(function (item) {
                return String(item.id) === String(selectedValue);
            })
        ) {
            select.value = '';
        }
    }

    function getGovernorateForHospital(hospitalSelect) {
        const hospitalTarget = '#' + hospitalSelect.id;

        const governorateSelect = Array.from(
            document.querySelectorAll('.js-governorate-hospital-source')
        ).find(function (select) {
            return select.dataset.hospitalTarget === hospitalTarget;
        });

        return governorateSelect ? governorateSelect.value : '';
    }

    function refreshDoctors(sectionSelect, doctorSelect, hospitalId) {
        if (!sectionSelect || !doctorSelect) {
            return;
        }

        const sectionId = Number(sectionSelect.value);
        const section = sections.find(function (item) {
            return item.id === sectionId &&
                item.hospital_id === Number(hospitalId);
        });

        const doctors = section
            ? section.doctors.filter(function (doctor) {
                return doctor.hospital_id === Number(hospitalId);
            })
            : [];

        const currentDoctorId = doctorSelect.value;

        fillSelect(
            doctorSelect,
            doctors,
            '-- اختر الطبيب --',
            currentDoctorId
        );
    }

    function refreshSections(hospitalSelect, sectionSelect, doctorSelect) {
        if (!hospitalSelect || !sectionSelect) {
            return;
        }

        const hospitalId = Number(hospitalSelect.value);

        const hospitalSections = hospitalId
            ? sections.filter(function (section) {
                return section.hospital_id === hospitalId;
            })
            : [];

        const currentSectionId = sectionSelect.value;

        fillSelect(
            sectionSelect,
            hospitalSections,
            '-- اختر القسم --',
            currentSectionId
        );

        if (doctorSelect) {
            refreshDoctors(sectionSelect, doctorSelect, hospitalId);
        }
    }

    function refreshHospitalGroup(governorateSelect) {
        const hospitalSelect = getSelect(
            governorateSelect.dataset.hospitalTarget
        );

        const sectionSelect = getSelect(
            governorateSelect.dataset.sectionTarget
        );

        const doctorSelect = getSelect(
            governorateSelect.dataset.doctorTarget
        );

        if (!hospitalSelect) {
            return;
        }

        const governorate = governorateSelect.value;
        const currentHospitalId = hospitalSelect.value;

        const filteredHospitals = governorate
            ? hospitals.filter(function (hospital) {
                return hospital.governorate === governorate;
            })
            : hospitals;

        fillSelect(
            hospitalSelect,
            filteredHospitals,
            '-- اختر المستشفى --',
            currentHospitalId
        );

        refreshSections(hospitalSelect, sectionSelect, doctorSelect);
    }

    function refreshHospitalSelect(hospitalSelect) {
        const sectionSelect = getSelect(
            hospitalSelect.dataset.sectionTarget
        );

        const doctorSelect = getSelect(
            hospitalSelect.dataset.doctorTarget
        );

        const governorate = getGovernorateForHospital(hospitalSelect);

        if (governorate) {
            const validHospital = hospitals.some(function (hospital) {
                return String(hospital.id) === String(hospitalSelect.value) &&
                    hospital.governorate === governorate;
            });

            if (!validHospital) {
                hospitalSelect.value = '';
            }
        }

        refreshSections(hospitalSelect, sectionSelect, doctorSelect);
    }

    // تغيير المحافظة.
    document.addEventListener('change', function (event) {
        const governorateSelect = event.target.closest(
            '.js-governorate-hospital-source'
        );

        if (governorateSelect) {
            refreshHospitalGroup(governorateSelect);
            return;
        }

        // تغيير المستشفى.
        const hospitalSelect = event.target.closest(
            '.js-hospital-section-source'
        );

        if (hospitalSelect) {
            refreshHospitalSelect(hospitalSelect);
            return;
        }

        // تغيير القسم.
        const sectionSelect = event.target.closest(
            '.js-section-doctor-source'
        );

        if (sectionSelect) {
            const doctorSelect = getSelect(sectionSelect.dataset.target);
            const hospitalSelect = getSelect(
                sectionSelect.dataset.hospitalSource
            );

            if (hospitalSelect && doctorSelect) {
                refreshDoctors(
                    sectionSelect,
                    doctorSelect,
                    hospitalSelect.value
                );
            }
        }
    });

    // تجهيز القوائم عند فتح الصفحة، مع الاحتفاظ بالاختيارات الحالية.
    document.querySelectorAll('.js-governorate-hospital-source')
        .forEach(refreshHospitalGroup);

    document.querySelectorAll('.js-hospital-section-source')
        .forEach(refreshHospitalSelect);

    document.querySelectorAll('.js-section-doctor-source')
        .forEach(function (sectionSelect) {
            const doctorSelect = getSelect(sectionSelect.dataset.target);
            const hospitalSelect = getSelect(
                sectionSelect.dataset.hospitalSource
            );

            if (hospitalSelect && doctorSelect) {
                refreshDoctors(
                    sectionSelect,
                    doctorSelect,
                    hospitalSelect.value
                );
            }
        });

})();
</script>