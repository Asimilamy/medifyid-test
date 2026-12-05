<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    var filters = {};

    // Filters take effect when applied, so paging and sorting ignore values typed afterwards.
    function applyFilters() {
        filters = { kode: $('#filter-kode').val(), nama: $('#filter-nama').val() }
    }

    $(document).ready(function() {
        applyFilters()

        // render.text() escapes the value, so user input is never treated as HTML.
        var text = $.fn.dataTable.render.text()

        var table = $('#table')
            .on('processing.dt', function(event, settings, processing) {
                $('#loading-filter').toggle(processing)
            })
            .DataTable({
                searching: false,
                processing: false,
                serverSide: true,
                order: [[0, 'asc']],
                ajax: {
                    url: '{{ route("categories.search") }}',
                    data: function(params) {
                        return $.extend(params, filters)
                    },
                    error: function() {
                        $('#loading-filter').hide()
                        alert('Terjadi kesalahan server, tidak dapat mengambil data')
                    },
                },
                columns: [
                    { data: 'kode', render: text },
                    { data: 'nama', render: text },
                    { data: 'items_count' },
                    {
                        data: 'id',
                        orderable: false,
                        render: function(id) {
                            return `<a href="{{ url('categories') }}/` + id + `" class="btn btn-primary">View</a>`
                        },
                    },
                ],
            })

        $('.btn-get-data').click(function() {
            applyFilters()
            table.ajax.reload()
        })

        $('.btn-clear-filter').click(function() {
            $('#filter-kode, #filter-nama').val('')
            applyFilters()
            table.ajax.reload()
        })
    });
</script>
