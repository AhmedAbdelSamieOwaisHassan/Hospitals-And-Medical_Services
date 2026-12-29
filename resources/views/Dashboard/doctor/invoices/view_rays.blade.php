@extends('Dashboard.layouts.master')
@section('title')
   الكشوفات
@stop
@section('css')

@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">صور الاشعة</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{$rays->Patient->name}}</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')

    <div class="form-group">
        <label for="exampleFormControlTextarea1">ملاحظات دكتور الاشعة</label>
        <textarea readonly class="form-control" id="exampleFormControlTextarea1" rows="3">{{$rays->description_employee}}</textarea>
    </div>

    <!-- Gallery -->
    <div class="demo-gallery">
        <ul id="lightgallery" class="list-unstyled row row-sm pr-0">
{{-- models/Ray العلاقة الي موجودة في ال images --}}
            @foreach($rays->images as $image)
                @php
                    $imageFilename = basename($image->filename);
                    $imageFile = public_path('Dashboard/img/Rays/' . $imageFilename);
                    $imageUrl = asset('Dashboard/img/Rays/' . rawurlencode($imageFilename));
                @endphp
                @if(is_file($imageFile))
                    <li class="col-sm-6 col-lg-4" data-responsive="{{ $imageUrl }}" data-src="{{ $imageUrl }}">
                        <a href="{{ $imageUrl }}">
                            <img width="50px" height="350px" class="img-responsive" src="{{ $imageUrl }}" alt="X-ray result">
                        </a>
                    </li>
                @else
                    <li class="col-sm-6 col-lg-4"><span class="text-muted">Image unavailable</span></li>
                @endif
            @endforeach
        </ul>
        <!-- /Gallery -->

    </div>
    <!-- row closed -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->

@endsection
@section('js')


@endsection
