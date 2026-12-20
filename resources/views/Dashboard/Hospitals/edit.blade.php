
@extends('Dashboard.layouts.master')

@section('title')
    تعديل بيانات المستشفى
@stop

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <h1>تعديل بيانات المستشفى</h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('hospitals.index') }}">المستشفيات</a></li>
            <li class="active">تعديل المستشفى</li>
        </ol>
    </section>

    <section class="content">
        @include('Dashboard.messages_alert')

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">بيانات المستشفى</h3>
            </div>

            <form action="{{ route('hospitals.update', $hospital->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="box-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>اسم المستشفى بالعربية</label>
                                <input type="text" name="name_ar" class="form-control"
                                       value="{{ old('name_ar', optional($hospital->translate('ar'))->name) }}"
                                       required>
                                @error('name_ar')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>اسم المستشفى بالإنجليزية</label>
                                <input type="text" name="name_en" class="form-control"
                                       value="{{ old('name_en', optional($hospital->translate('en'))->name) }}"
                                       required>
                                @error('name_en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>الوصف بالعربية</label>
                                <textarea name="description_ar" class="form-control" rows="4">{{ old('description_ar', optional($hospital->translate('ar'))->description) }}</textarea>
                                @error('description_ar')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>الوصف بالإنجليزية</label>
                                <textarea name="description_en" class="form-control" rows="4">{{ old('description_en', optional($hospital->translate('en'))->description) }}</textarea>
                                @error('description_en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>رقم الهاتف</label>
                                <input type="text" name="phone" class="form-control"
                                       value="{{ old('phone', $hospital->phone) }}">
                                @error('phone')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>البريد الإلكتروني</label>
                                <input type="email" name="email" class="form-control"
                                       value="{{ old('email', $hospital->email) }}">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>العنوان</label>
                        <input type="text" name="address" class="form-control"
                               value="{{ old('address', $hospital->address) }}">
                        @error('address')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>حالة المستشفى</label>
                        <select name="status" class="form-control" required>
                            <option value="1" {{ old('status', (string) $hospital->status) == '1' ? 'selected' : '' }}>
                                نشطة
                            </option>
                            <option value="0" {{ old('status', (string) $hospital->status) == '0' ? 'selected' : '' }}>
                                غير نشطة
                            </option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>صورة المستشفى الحالية</label>

                        @if($hospital->image)
                            <div>
                                <img src="{{ asset('Dashboard/img/hospitals/' . $hospital->image->filename) }}"
                                     alt="صورة المستشفى"
                                     style="max-width:200px; max-height:200px; margin-bottom:10px;">
                            </div>
                        @else
                            <p class="text-muted">لا توجد صورة حالية</p>
                        @endif
                    </div>

                    <div class="form-group">
                        <label>تغيير صورة المستشفى (اختياري)</label>
                        <input type="file" name="photo" class="form-control"
                               accept="image/*" id="hospital-photo">
                        @error('photo')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                        <div>
                            <img id="photo-preview" src="#" alt="معاينة الصورة الجديدة"
                                 style="display:none; max-width:200px; max-height:200px; margin-top:10px;">
                        </div>
                    </div>
                </div>

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                    <a href="{{ route('hospitals.index') }}" class="btn btn-default">إلغاء</a>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('hospital-photo').addEventListener('change', function (event) {
        const file = event.target.files[0];
        const preview = document.getElementById('photo-preview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.src = '#';
            preview.style.display = 'none';
        }
    });
</script>
@endsection
