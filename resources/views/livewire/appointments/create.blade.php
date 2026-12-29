<div dir="rtl">
    <style>
        .appointment-success-popover[popover] {
            position: fixed;
            inset: 50% auto auto 50%;
            width: min(32rem, calc(100vw - 2rem));
            max-width: calc(100vw - 2rem);
            max-height: calc(100vh - 2rem);
            overflow-y: auto;
            margin: 0;
            padding: 0;
            transform: translate(-50%, -50%);
            border: 0;
            border-radius: 1.25rem;
            background: #fff;
            color: #1f2937;
            box-shadow: 0 1.5rem 4rem rgba(15, 23, 42, 0.24);
            text-align: center;
            direction: rtl;
        }

        .appointment-success-popover::backdrop {
            background: rgba(15, 23, 42, 0.34);
        }

        .appointment-success-card {
            padding: clamp(1.25rem, 4vw, 2rem);
        }

        .appointment-success-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.5rem;
            height: 3.5rem;
            margin-bottom: 1rem;
            border-radius: 50%;
            background: #dcfce7;
            color: #15803d;
            font-size: 1.5rem;
        }

        .appointment-success-title {
            margin: 0 0 0.5rem;
            color: #111827;
            font-size: 1.35rem;
            font-weight: 700;
        }

        .appointment-success-message {
            margin: 0;
            color: #64748b;
        }

        .appointment-success-summary {
            display: grid;
            gap: 0.5rem;
            margin: 1.25rem 0;
            text-align: right;
        }

        .appointment-success-summary-row {
            display: grid;
            grid-template-columns: minmax(5rem, 0.65fr) minmax(0, 1.35fr);
            gap: 0.75rem;
            align-items: start;
            padding: 0.7rem 0.85rem;
            border-radius: 0.7rem;
            background: #f8fafc;
        }

        .appointment-success-summary-row dt {
            margin: 0;
            color: #64748b;
            font-weight: 600;
        }

        .appointment-success-summary-row dd {
            min-width: 0;
            margin: 0;
            color: #1f2937;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .appointment-success-actions {
            display: flex;
            justify-content: center;
            margin-top: 1.25rem;
        }

        .appointment-success-button {
            min-width: 7rem;
            padding: 0.75rem 2rem;
            border-radius: 0.65rem;
        }

        .booking-success-banner {
            margin-bottom: 1.5rem;
            padding: 1rem 1.25rem;
            border: 1px solid #bbf7d0;
            border-radius: 1rem;
            background: #f0fdf4;
            color: #166534;
            direction: rtl;
            text-align: right;
        }

        .booking-success-banner-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .booking-success-banner .appointment-success-icon {
            flex: 0 0 2.5rem;
            width: 2.5rem;
            height: 2.5rem;
            margin: 0;
            font-size: 1rem;
        }

        .booking-success-banner-title {
            margin: 0;
            color: #166534;
            font-weight: 700;
        }

        .booking-success-banner-message {
            margin: 0.2rem 0 0;
            color: #4b5563;
        }

        .booking-success-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin-bottom: 0;
        }

        .booking-success-summary .appointment-success-summary-row {
            background: rgba(255, 255, 255, 0.82);
        }

        @media (max-width: 575.98px) {
            .appointment-success-card {
                padding: 1rem;
            }

            .appointment-success-icon {
                width: 3rem;
                height: 3rem;
                margin-bottom: 0.75rem;
                font-size: 1.25rem;
            }

            .appointment-success-title {
                font-size: 1.2rem;
            }

            .appointment-success-summary {
                gap: 0.375rem;
                margin: 0.9rem 0;
            }

            .appointment-success-summary-row {
                grid-template-columns: minmax(4.5rem, 0.65fr) minmax(0, 1.35fr);
                gap: 0.5rem;
                padding: 0.5rem 0.65rem;
            }

            .appointment-success-actions {
                margin-top: 0.75rem;
            }

            .booking-success-summary {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>

    @if($showManageTab)
        <div class="d-flex justify-content-center flex-wrap mb-4 appointment-tabs">
            <button
                type="button"
                wire:click="switchTab('book')"
                class="btn mx-1 mb-2 {{ $activeTab === 'book' ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="fas fa-calendar-plus ml-1"></i> حجز موعد جديد
            </button>
            <button
                type="button"
                wire:click="switchTab('manage')"
                class="btn mx-1 mb-2 {{ $activeTab === 'manage' ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="fas fa-search ml-1"></i> متابعة / تعديل / إلغاء موعد
            </button>
            @if($hasAuthenticatedPatient)
                <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-success mx-1 mb-2">
                    <i class="fas fa-user-circle ml-1"></i> مواعيدي في لوحة المريض
                </a>
            @endif
        </div>
    @endif

    <div x-data x-on:appointment-created.window="$refs.appointmentSuccess.showPopover()">
        <div
            id="appointment-success"
            x-ref="appointmentSuccess"
            class="appointment-success-popover"
            popover="auto"
            role="dialog"
            aria-labelledby="appointment-success-title"
        >
            <div class="appointment-success-card">
                <span class="appointment-success-icon" aria-hidden="true"><i class="fas fa-check"></i></span>
                <h2 id="appointment-success-title" class="appointment-success-title">تم تأكيد طلب الموعد</h2>
                <p class="appointment-success-message">تم إرسال تفاصيل الحجز إلى المستشفى.</p>
                @if($lastBookedSummary)
                    <dl class="appointment-success-summary">
                        <div class="appointment-success-summary-row"><dt>المريض</dt><dd>{{ $lastBookedSummary['name'] }}</dd></div>
                        <div class="appointment-success-summary-row"><dt>المحافظة</dt><dd>{{ $lastBookedSummary['governorate'] }}</dd></div>
                        <div class="appointment-success-summary-row"><dt>المستشفى</dt><dd>{{ $lastBookedSummary['hospital'] }}</dd></div>
                        <div class="appointment-success-summary-row"><dt>القسم</dt><dd>{{ $lastBookedSummary['section'] }}</dd></div>
                        <div class="appointment-success-summary-row"><dt>الطبيب</dt><dd>{{ $lastBookedSummary['doctor'] }}</dd></div>
                        <div class="appointment-success-summary-row"><dt>التاريخ</dt><dd>{{ $lastBookedSummary['date'] }}</dd></div>
                        <div class="appointment-success-summary-row"><dt>الميعاد</dt><dd>{{ $lastBookedSummary['time'] }}</dd></div>
                    </dl>
                @endif
                <div class="appointment-success-actions">
                    <button type="button" class="btn btn-primary appointment-success-button" popovertarget="appointment-success" popovertargetaction="hide">
                        تم
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if($activeTab === 'book')
        @if($bookingSuccess && $lastBookedSummary)
            <div class="booking-success-banner" role="status">
                <div class="booking-success-banner-header">
                    <span class="appointment-success-icon" aria-hidden="true"><i class="fas fa-check"></i></span>
                    <div>
                        <p class="booking-success-banner-title">تم إرسال طلب الموعد وتسجيله في لوحة التحكم بنجاح!</p>
                        <p class="booking-success-banner-message">يمكنك مراجعة تفاصيل الحجز في ملخص الموعد.</p>
                    </div>
                </div>
                <dl class="appointment-success-summary booking-success-summary">
                    <div class="appointment-success-summary-row"><dt>المريض</dt><dd>{{ $lastBookedSummary['name'] }}</dd></div>
                    <div class="appointment-success-summary-row"><dt>المحافظة</dt><dd>{{ $lastBookedSummary['governorate'] }}</dd></div>
                    <div class="appointment-success-summary-row"><dt>المستشفى</dt><dd>{{ $lastBookedSummary['hospital'] }}</dd></div>
                    <div class="appointment-success-summary-row"><dt>القسم</dt><dd>{{ $lastBookedSummary['section'] }}</dd></div>
                    <div class="appointment-success-summary-row"><dt>الطبيب</dt><dd>{{ $lastBookedSummary['doctor'] }}</dd></div>
                    <div class="appointment-success-summary-row"><dt>التاريخ</dt><dd>{{ $lastBookedSummary['date'] }}</dd></div>
                    <div class="appointment-success-summary-row"><dt>الميعاد</dt><dd>{{ $lastBookedSummary['time'] }}</dd></div>
                </dl>
            </div>
        @endif

        @if($messages2 === true)
            <div class="alert alert-danger text-center mb-4" role="alert">
                لا توجد مواعيد متاحة لهذا الطبيب في هذا اليوم، برجاء اختيار يوم آخر.
            </div>
        @endif

        <form wire:submit.prevent="store" @if(! $showManageTab) id="patient-appointment-booking-form" @endif>
            <div class="row booking-grid">
                @if(! $hasAuthenticatedPatient)
                    <div class="col-12 col-md-6 form-group booking-field">
                        <label for="appointment-name" class="d-block mb-2">الاسم</label>
                        <input id="appointment-name" type="text" class="form-control booking-control" name="username" wire:model="name" placeholder="اكتب اسمك الكامل" autocomplete="name" required>
                        @error('name')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                    </div>

                    <div class="col-12 col-md-6 form-group booking-field">
                        <label for="appointment-email" class="d-block mb-2">البريد الإلكتروني</label>
                        <input id="appointment-email" type="email" class="form-control booking-control" name="email" wire:model="email" placeholder="name@example.com" autocomplete="email" required>
                        @error('email')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                    </div>

                    <div class="col-12 col-md-6 form-group booking-field">
                        <label for="appointment-phone" class="d-block mb-2">رقم الهاتف</label>
                        <input id="appointment-phone" type="tel" class="form-control booking-control" name="phone" wire:model="phone" placeholder="أدخل رقم هاتفك" autocomplete="tel" required>
                        @error('phone')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                    </div>
                @endif

                <div class="col-12 col-md-6 form-group booking-field">
                    <label for="appointment-governorate" class="d-block mb-2">المحافظة</label>
                    <select id="appointment-governorate" name="governorate" wire:model.live="governorate" class="form-control booking-control">
                        <option value="">{{ $governorates ? 'اختر المحافظة' : 'لا توجد محافظات بها مستشفيات نشطة' }}</option>
                        @foreach($governorates as $gov)
                            <option value="{{ $gov }}">{{ $gov }}</option>
                        @endforeach
                    </select>
                    @error('governorate')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                </div>

                <div class="col-12 col-md-6 form-group booking-field">
                    <label for="appointment-hospital" class="d-block mb-2">المستشفى</label>
                    <select id="appointment-hospital" name="hospital" wire:model.live="hospital" class="form-control booking-control" @disabled(! $governorate || $hospitals->isEmpty())>
                        <option value="">{{ $governorate ? ($hospitals->isEmpty() ? 'لا توجد مستشفيات في هذه المحافظة' : 'اختر المستشفى') : 'اختر المحافظة أولاً' }}</option>
                        @foreach($hospitals as $availableHospital)
                            <option value="{{ $availableHospital->id }}">{{ $availableHospital->name }} — {{ $availableHospital->address ?: 'العنوان غير متوفر' }}</option>
                        @endforeach
                    </select>
                    @error('hospital')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                </div>

                <div class="col-12 col-md-6 form-group booking-field">
                    <label for="appointment-section" class="d-block mb-2">القسم (التخصص)</label>
                    <select id="appointment-section" name="section" wire:model.live="section" class="form-control booking-control" required @disabled(! $hospital)>
                        <option value="">{{ ! $hospital ? 'اختر المستشفى أولاً' : ($sections->isEmpty() ? 'لا توجد أقسام في هذا المستشفى' : 'اختر القسم') }}</option>
                        @foreach($sections as $availableSection)
                            <option value="{{ $availableSection->id }}">{{ $availableSection->name }}</option>
                        @endforeach
                    </select>
                    @error('section')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                </div>

                <div class="col-12 col-md-6 form-group booking-field">
                    <label for="appointment-doctor" class="d-block mb-2">اسم الدكتور</label>
                    <select id="appointment-doctor" name="doctor" wire:model.live="doctor" class="form-control booking-control" required @disabled($doctors->isEmpty())>
                        <option value="">{{ ! $section ? 'اختر القسم أولاً' : ($doctors->isEmpty() ? 'لا يوجد أطباء متاحون في هذا القسم' : 'اختر الطبيب') }}</option>
                        @foreach($doctors as $availableDoctor)
                            <option value="{{ $availableDoctor->id }}">{{ $availableDoctor->name }}</option>
                        @endforeach
                    </select>
                    @error('doctor')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                </div>

                <div class="col-12 col-md-6 form-group booking-field">
                    <label for="appointment_patient" class="d-block mb-2">التاريخ</label>
                    <select id="appointment_patient" class="form-control booking-control" name="appointment_patient" wire:model.live="appointment_patient" required @disabled(! $doctor || empty($availableDates))>
                        <option value="">{{ ! $doctor ? 'اختر الطبيب أولاً' : (empty($availableDates) ? 'لا توجد مواعيد متاحة خلال الأربعة عشر يومًا القادمة' : 'اختر يومًا متاحًا') }}</option>
                        @foreach($availableDates as $availableDate)
                            <option value="{{ $availableDate }}">{{ $availableDate }}</option>
                        @endforeach
                    </select>
                    @error('appointment_patient')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                </div>

                <div class="col-12 col-md-6 form-group booking-field">
                    <label for="appointment-time" class="d-block mb-2">الميعاد (الوقت)</label>
                    <select id="appointment-time" name="appointment_time" wire:model.live="appointment_time" class="form-control booking-control" required @disabled(! $appointment_patient)>
                        <option value="">{{ ! $appointment_patient ? 'اختر اليوم أولاً' : (empty($availableTimeSlots) ? 'لا توجد مواعيد متاحة في هذا اليوم' : 'اختر موعدًا متاحًا') }}</option>
                        @foreach($availableTimeSlots as $slotValue => $slotLabel)
                            <option value="{{ $slotValue }}">{{ $slotLabel }}</option>
                        @endforeach
                        @foreach($bookedTimeSlots as $slotValue => $slotLabel)
                            <option value="{{ $slotValue }}" disabled>{{ $slotLabel }} — محجوز</option>
                        @endforeach
                    </select>
                    @error('appointment_time')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                </div>

                <div class="col-12 form-group booking-field booking-field-wide">
                    <label for="appointment-notes" class="d-block mb-2">ملاحظات إضافية <span>(اختياري)</span></label>
                    <textarea id="appointment-notes" name="notes" wire:model="notes" class="form-control" rows="3" placeholder="اكتب أي تفاصيل تساعدنا في خدمتك"></textarea>
                    @error('notes')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                </div>

                @if($showManageTab)
                    <div class="col-12 booking-field booking-field-wide">
                        <div class="booking-actions d-flex flex-wrap align-items-center">
                            <button class="btn btn-primary booking-action-button" type="submit" name="submit-form" wire:loading.attr="disabled">
                                تأكيد الحجز
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </form>
    @else
        <form wire:submit.prevent="searchAppointments" class="mb-4">
            <div class="row clearfix align-items-end">
                <div class="col-lg-5 col-md-5 col-sm-12 form-group">
                    <label for="lookup-email">البريد الإلكتروني</label>
                    <input id="lookup-email" type="email" wire:model="lookupEmail" placeholder="name@example.com" required>
                    <span class="icon fa fa-envelope"></span>
                    @error('lookupEmail')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                </div>
                <div class="col-lg-5 col-md-5 col-sm-12 form-group">
                    <label for="lookup-phone">رقم الهاتف</label>
                    <input id="lookup-phone" type="tel" wire:model="lookupPhone" placeholder="رقم الهاتف المستخدم عند الحجز" required>
                    <span class="icon fas fa-phone"></span>
                    @error('lookupPhone')<small class="text-danger d-block mt-1">{{ $message }}</small>@enderror
                </div>
                <div class="col-lg-2 col-md-2 col-sm-12 form-group text-center">
                    <button type="submit" class="btn btn-primary w-100" style="min-height: 52px;">
                        <i class="fas fa-search ml-1"></i> بحث
                    </button>
                </div>
            </div>
        </form>

        @if($manageFeedback)
            <div class="alert alert-success text-center mb-3">{{ $manageFeedback }}</div>
        @endif

        @if($hasSearched)
            @if($matchedAppointments->isEmpty())
                <div class="alert alert-warning text-center">
                    لا توجد مواعيد مطابقة لهذا البريد الإلكتروني ورقم الهاتف.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>المحافظة</th>
                                <th>المستشفى</th>
                                <th>القسم</th>
                                <th>الطبيب</th>
                                <th>التاريخ</th>
                                <th>الميعاد</th>
                                <th>موعد التأكيد</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($matchedAppointments as $matched)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $matched->governorate ?: 'غير محدد' }}</td>
                                    <td>{{ $matched->hospital?->name ?? 'غير محدد' }}</td>
                                    <td>{{ $matched->section?->name ?? 'غير محدد' }}</td>
                                    <td>{{ $matched->doctor?->name ?? 'غير محدد' }}</td>
                                    <td>{{ $matched->appointment_patient ?: 'غير محدد' }}</td>
                                    <td>{{ $matched->formatted_time }}</td>
                                    <td>{{ $matched->appointment ? \Carbon\Carbon::parse($matched->appointment)->format('Y-m-d h:i A') : 'بانتظار التأكيد' }}</td>
                                    <td>
                                        <span class="badge {{ $matched->type === 'مؤكد' ? 'badge-success' : ($matched->type === 'منتهي' ? 'badge-secondary' : 'badge-warning') }}">
                                            {{ $matched->type }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($matched->type === 'غير مؤكد')
                                            <button type="button" wire:click="startEdit({{ $matched->id }})" class="btn btn-sm btn-info">تعديل</button>
                                            <button type="button" wire:click="deleteAppointment({{ $matched->id }})" class="btn btn-sm btn-danger">إلغاء</button>
                                        @else
                                            <span class="text-muted small">مؤكد/منتهي</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($editingId === $matched->id)
                                    <tr>
                                        <td colspan="10" class="bg-light text-right p-3">
                                            <div class="row align-items-end">
                                                <div class="col-md-3 mb-2">
                                                    <label class="font-weight-bold">التاريخ الجديد</label>
                                                    <input type="date" wire:model="editDate" class="form-control">
                                                    @error('editDate')<small class="text-danger">{{ $message }}</small>@enderror
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <label class="font-weight-bold">الميعاد الجديد</label>
                                                    <select wire:model="editTime" class="form-control">
                                                        <option value="">اختر الميعاد</option>
                                                        @foreach($timeSlots as $slotValue => $slotLabel)
                                                            <option value="{{ $slotValue }}">{{ $slotLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <label class="font-weight-bold">ملاحظات</label>
                                                    <input type="text" wire:model="editNotes" class="form-control" placeholder="ملاحظات">
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <button type="button" wire:click="updateAppointment" class="btn btn-success btn-sm">حفظ</button>
                                                    <button type="button" wire:click="cancelEdit" class="btn btn-secondary btn-sm">إلغاء</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    @endif
</div>
