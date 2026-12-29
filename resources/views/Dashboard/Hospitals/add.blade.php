
@extends('Dashboard.layouts.master')

@section('title')
    إضافة مستشفى
@stop

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <h1>إضافة مستشفى جديدة</h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('hospitals.index') }}">المستشفيات</a></li>
            <li class="active">إضافة مستشفى</li>
        </ol>
    </section>

    <section class="content">
        @include('Dashboard.messages_alert')

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">بيانات المستشفى</h3>
            </div>

            <form action="{{ route('hospitals.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="box-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>اسم المستشفى بالعربية</label>
                                <input type="text" name="name_ar" class="form-control"
                                       value="{{ old('name_ar') }}" required>
                                @error('name_ar')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>اسم المستشفى بالإنجليزية</label>
                                <input type="text" name="name_en" class="form-control"
                                       value="{{ old('name_en') }}" required>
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
                                <textarea name="description_ar" class="form-control" rows="4">{{ old('description_ar') }}</textarea>
                                @error('description_ar')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>الوصف بالإنجليزية</label>
                                <textarea name="description_en" class="form-control" rows="4">{{ old('description_en') }}</textarea>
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
                                       value="{{ old('phone') }}">
                                @error('phone')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>البريد الإلكتروني</label>
                                <input type="email" name="email" class="form-control"
                                       value="{{ old('email') }}">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>العنوان</label>
                        <input type="text" name="address" class="form-control"
                               value="{{ old('address') }}">
                        @error('address')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>حالة المستشفى</label>
                        <select name="status" class="form-control" required>
                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>نشطة</option>
                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>غير نشطة</option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>صورة المستشفى</label>
                        <input type="file" name="photo" class="form-control"
                               accept="image/*" id="hospital-photo">
                        @error('photo')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                        <div class="mt-3">
                            <img id="photo-preview" src="#" alt="معاينة الصورة"
                                 style="display:none; max-width:200px; max-height:200px; margin-top:10px;">
                        </div>
                    </div>
                </div>

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">حفظ المستشفى</button>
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
