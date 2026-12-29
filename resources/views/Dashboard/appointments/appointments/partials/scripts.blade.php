<script src="{{ URL::asset('Dashboard/js/select2.js') }}"></script>
<script src="{{ URL::asset('Dashboard/plugins/sumoselect/jquery.sumoselect.js') }}"></script>
<script src="{{ URL::asset('Dashboard/plugins/notify/js/notifIt.js') }}"></script>
<script src="{{ URL::asset('Dashboard/plugins/notify/js/notifit-custom.js') }}"></script>
<script src="{{ URL::asset('Dashboard/plugins/jquery-ui/ui/widgets/datepicker.js') }}"></script>
<script src="{{ URL::asset('Dashboard/plugins/amazeui-datetimepicker/js/amazeui.datetimepicker.min.js') }}"></script>
<script src="{{ URL::asset('Dashboard/plugins/jquery-simple-datetimepicker/jquery.simple-dtpicker.js') }}"></script>
@include('Dashboard.partials.section_doctors_script')
<script>
    (function () {
        if ($.fn.datetimepicker) {
            $('.js-appointment-datetimepicker').datetimepicker({
                format: 'yyyy-mm-dd hh:ii',
                autoclose: true
            });
        }

        $(document).on('change', '.js-patient-autofill', function () {
            var selected = $(this).find('option:selected');
            var prefix = $(this).data('prefix');
            if (!selected.val()) {
                return;
            }
            $('#' + prefix + '-appointment-name').val(selected.data('name') || '');
            $('#' + prefix + '-appointment-email').val(selected.data('email') || '');
            $('#' + prefix + '-appointment-phone').val(selected.data('phone') || '');
        });
    })();
</script>
