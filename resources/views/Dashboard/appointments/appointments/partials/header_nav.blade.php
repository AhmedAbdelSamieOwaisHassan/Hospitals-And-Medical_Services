<div class="card-header pb-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div class="btn-group mb-2" role="group" aria-label="تصفية المواعيد">
            <a href="{{ route('appointments.index') }}" class="btn btn-sm {{ request()->routeIs('appointments.index') ? 'btn-primary' : 'btn-outline-primary' }}">
                المواعيد غير المؤكدة
            </a>
            <a href="{{ route('appointments.index2') }}" class="btn btn-sm {{ request()->routeIs('appointments.index2') ? 'btn-success' : 'btn-outline-success' }}">
                المواعيد المؤكدة
            </a>
            <a href="{{ route('appointments.index3') }}" class="btn btn-sm {{ request()->routeIs('appointments.index3') ? 'btn-secondary' : 'btn-outline-secondary' }}">
                المواعيد المنتهية
            </a>
        </div>
        <button type="button" class="btn btn-primary btn-sm mb-2" data-toggle="modal" data-target="#createAppointmentModal">
            <i class="fas fa-plus ml-1"></i> حجز موعد جديد
        </button>
    </div>
</div>
