<div>
    @if($messages2 === true)
    <script>
        alert('لا توجد مواعيد  اليوم لهاذا الدكتور برجاء اختيار يوم اخر')
        location.reload()
    </script>
    @endif
    <div x-data x-on:appointment-created.window="$refs.appointmentSuccess.showPopover()">
        <div
            id="appointment-success"
            x-ref="appointmentSuccess"
            popover
            role="status"
            aria-labelledby="appointment-success-title"
            style="width: min(90vw, 32rem); margin: auto; padding: 1.5rem; border: 0; border-radius: 0.75rem; box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.2); text-align: center;"
        >
            <h2 id="appointment-success-title">تم تأكيد طلب الموعد</h2>
            <p>تم إرسال تفاصيل الحجز إلى المستشفى، وسيتم إرسال معلومات الموعد عبر الهاتف والبريد الإلكتروني.</p>
            <button type="button" class="theme-btn btn-style-two" popovertarget="appointment-success" popovertargetaction="hide">
                <span class="txt">حسنًا</span>
            </button>
        </div>
    </div>

    <form wire:submit.prevent="store">
        <div class="row clearfix">
            <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                <label for="appointment-name">الاسم</label>
                <input id="appointment-name" type="text" name="username" wire:model="name" placeholder="اكتب اسمك الكامل" autocomplete="name" required="">
                <span class="icon fa fa-user"></span>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                <label for="appointment-email">البريد الإلكتروني</label>
                <input id="appointment-email" type="email" name="email" wire:model="email" placeholder="name@example.com" autocomplete="email" required="">
                <span class="icon fa fa-envelope"></span>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                <label for="appointment-section">القسم</label>
                <select id="appointment-section" name="section" wire:model.live="section" class="form-select" required>
                    <option value="">اختر القسم</option>
                    @foreach($sections as $availableSection)
                        <option value="{{ $availableSection->id }}">{{ $availableSection->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                <label for="appointment-doctor">الطبيب</label>
                <select id="appointment-doctor" name="doctor" wire:model="doctor" class="form-select" required @disabled($doctors->isEmpty())>
                    <option value="">اختر القسم أولاً</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-12 col-md-6 col-sm-12 form-group">
                <label for="appointment-phone">رقم الهاتف</label>
                <input id="appointment-phone" type="tel" name="phone" wire:model="phone" placeholder="أدخل رقم هاتفك" autocomplete="tel" required="">
                <span class="icon fas fa-phone"></span>
            </div>

            {{-- <div class="col-lg-12 col-md-6 col-sm-12 form-group">
                <label for="appointment-patient"> تاريخ الموعد</label>
                <input id="appointment-patient" type="date" name="date" wire:model="date"  autocomplete="date" required="">
                <span class="icon fas fa-patient"></span>
            </div> --}}
            <div class="col-lg-12 col-md-6 col-sm-12 form-group">
    <label for="appointment_patient">تاريخ الموعد</label>

    <input
        id="appointment_patient"
        type="date"
        class="form-control"
        name="appointment_patient"
        wire:model="appointment_patient"
        autocomplete="off"
        required
    >

    {{-- <span class="icon fas fa-calendar"></span> --}}
</div>

            <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                <label for="appointment-notes">ملاحظات إضافية <span>(اختياري)</span></label>
                <textarea id="appointment-notes" name="notes" wire:model="notes" placeholder="اكتب أي تفاصيل تساعدنا في خدمتك"></textarea>
            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 form-group text-center">
                <button class="theme-btn btn-style-two" type="submit" name="submit-form">
                    <span class="txt">تاكيد</span></button>
            </div>
        </div>
    </form>
</div>
