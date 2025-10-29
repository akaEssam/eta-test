<link rel="stylesheet" href="{{ asset('css/jquery-ui.min.css') }}">
<script src="{{ asset('js/jquery-ui.min.js') }}"></script>

<script>
    $(function() {
        var names = {!! json_encode($names) !!};
        $('#name').autocomplete({
            source: names
        });
    });
</script>
