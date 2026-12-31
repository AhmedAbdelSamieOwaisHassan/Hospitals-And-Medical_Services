
<!-- Add Section Modal -->
<div class="modal fade" id="add" tabindex="-1" role="dialog"
     aria-labelledby="addSectionModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="addSectionModalLabel">
                    {{ trans('Dashboard/sections_trans.add_sections') }}
                </h5>

                <button type="button" class="close"
                        data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ route('Sections.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  autocomplete="off">

                @csrf

                <div class="modal-body">

                    @if ($errors->any() && !old('_section_id'))
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="add_hospital_id">المستشفى</label>

                        <select name="hospital_id" id="add_hospital_id"
                                class="form-control" required>

                            <option value="">اختر المستشفى</option>

                            @foreach ($hospitals as $hospital)
                                <option value="{{ $hospital->id }}"
                                    {{ old('hospital_id') == $hospital->id ? 'selected' : '' }}>
                                    {{ $hospital->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="section_name">
                            {{ trans('Dashboard/sections_trans.name_sections') }}
                        </label>

                        <input type="text"
                               name="name"
                               id="section_name"
                               class="form-control"
                               value="{{ old('name') }}"
                               required>
                    </div>
  <div class="col-md-11 mg-t-5 mg-md-t-0">
                                    {{-- accept="image/*"   يعني مثلا اول ماالمستحدم يضغط علي اضافة ملفات يفتحلو الصور بس علشان يختار منها  --}}
                                    <input type="file" accept="image/*" name="photo"  onchange="loadFile(event)">
                                    <img style="border-radius:50%" width="150px" height="150px" id="output"/>
                                </div>
                    <div class="form-group">
                        <label for="section_description">
                            {{ trans('Dashboard/sections_trans.description') }}
                        </label>

                        <textarea name="description"
                                  id="section_description"
                                  class="form-control"
                                  rows="3">{{ old('description') }}</textarea>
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
{{-- دة علشان لما اختار صورة يظهرلي الصورة في الفورم  --}}
{{-- ويعرضها في الصورة الي هنا <img style="border-radius:50%" width="150px" height="150px" id="output"/> --}}
    <script>
        var loadFile = function(event) {
            var output = document.getElementById('output');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src) // free memory
            }
        };
    </script>
@if ($errors->any() && !old('_section_id'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('#add').modal('show');
        });
    </script>
@endif
