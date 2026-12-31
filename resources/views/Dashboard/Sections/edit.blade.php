
<!-- Edit Section Modal -->
<div class="modal fade" id="edit{{ $section->id }}" tabindex="-1"
     role="dialog"
     aria-labelledby="editSectionModalLabel{{ $section->id }}"
     aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title"
                    id="editSectionModalLabel{{ $section->id }}">
                    {{ trans('Dashboard/sections_trans.edit_sections') }}
                </h5>

                <button type="button" class="close"
                        data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ route('Sections.update', $section->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PATCH')

                <input type="hidden" name="_section_id"
                       value="{{ $section->id }}">

                @if ($errors->any() && (string) old('_section_id') === (string) $section->id)
                    <div class="m-3 alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <p class="mb-0">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="modal-body">

                    {{-- المستشفى --}}
                    <div class="form-group">
                        <label for="hospital_id{{ $section->id }}">
                            المستشفى
                        </label>

                        <select name="hospital_id"
                                id="hospital_id{{ $section->id }}"
                                class="form-control" required>

                            <option value="">اختر المستشفى</option>

                            @foreach ($hospitals as $hospital)
                                <option value="{{ $hospital->id }}"
                                    {{ old('_section_id') == $section->id
                                        ? (old('hospital_id') == $hospital->id ? 'selected' : '')
                                        : ($section->hospital_id == $hospital->id ? 'selected' : '') }}>

                                    {{ $hospital->name }}

                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- اسم القسم --}}
                    <div class="form-group">
                        <label for="section_name{{ $section->id }}">
                            {{ trans('Dashboard/sections_trans.name_sections') }}
                        </label>

                        <input type="text"
                               name="name"
                               id="section_name{{ $section->id }}"
                               value="{{ old('_section_id') == $section->id
                                   ? old('name')
                                   : $section->name }}"
                               class="form-control"
                               required>
                    </div>

                    {{-- صورة القسم --}}
                    <div class="form-group">

                        <label for="photo{{ $section->id }}">
                            صورة القسم
                        </label>

                        <div class="mb-3">

                            @if($section->image)
                                <img
                                    src="{{ asset('storage/' . $section->image->filename) }}"
                                    id="output{{ $section->id }}"
                                    width="120"
                                    height="120"
                                    style="object-fit: cover; border-radius: 10px;"
                                    alt="صورة القسم">
                            @else
                                <img
                                    id="output{{ $section->id }}"
                                    width="120"
                                    height="120"
                                    style="object-fit: cover; border-radius: 10px;"
                                    alt="معاينة صورة القسم"
                                    hidden>
                            @endif

                        </div>

                        <input type="file"
                               name="photo"
                               id="photo{{ $section->id }}"
                               class="form-control"
                               accept="image/*"
                               onchange="loadSectionImage{{ $section->id }}(event)">

                        <small class="text-muted">
                            اترك الحقل فارغاً للاحتفاظ بالصورة الحالية.
                        </small>

                    </div>

                    {{-- وصف القسم --}}
                    <div class="form-group">
                        <label for="section_description{{ $section->id }}">
                            {{ trans('Dashboard/sections_trans.description') }}
                        </label>

                        <textarea name="description"
                                  id="section_description{{ $section->id }}"
                                  class="form-control"
                                  rows="3">{{ old('_section_id') == $section->id ? old('description') : $section->description }}</textarea>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">
                        {{ trans('Dashboard/sections_trans.Close') }}
                    </button>

                    <button type="submit" class="btn btn-primary">
                        {{ trans('Dashboard/sections_trans.submit') }}
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

{{-- معاينة الصورة الجديدة --}}
<script>
    function loadSectionImage{{ $section->id }}(event) {

        var output = document.getElementById('output{{ $section->id }}');

        if (event.target.files && event.target.files[0]) {

            output.src = URL.createObjectURL(event.target.files[0]);

            output.hidden = false;
        }
    }
</script>

{{-- فتح مودال التعديل عند وجود أخطاء --}}
@if ($errors->any() && (string) old('_section_id') === (string) $section->id)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('#edit{{ $section->id }}').modal('show');
        });
    </script>
@endif

