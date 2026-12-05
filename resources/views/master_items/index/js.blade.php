<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    var filters = {};

    // Filters take effect when applied, so paging and sorting ignore values typed afterwards.
    function applyFilters() {
        filters = {
            kode: $('#filter-kode').val(),
            nama: $('#filter-nama').val(),
            hargamin: $('#filter-harga-min').val(),
            hargamax: $('#filter-harga-max').val(),
        }
        // The download uses the same filters as the table.
        $('#btn-export').attr('href', $('#btn-export').data('url') + '?' + $.param(filters))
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
                order: [[0, 'desc']],
                ajax: {
                    url: '{{ url("master-items/search") }}',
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
                    { data: 'jenis', render: text },
                    { data: 'harga_beli' },
                    { data: 'harga_jual' },
                    { data: 'supplier', render: text },
                    {
                        data: 'kode',
                        orderable: false,
                        render: function(kode) {
                            return `<a href="{{ url('master-items/view') }}/` + encodeURIComponent(kode) + `" class="btn btn-primary">View</a>`
                        },
                    },
                ],
            })

        $('.btn-get-data').click(function() {
            applyFilters()
            table.ajax.reload()
        })

        $('.btn-clear-filter').click(function() {
            $('#filter-kode, #filter-nama, #filter-harga-min, #filter-harga-max').val('')
            applyFilters()
            table.ajax.reload()
        })
    });
</script>
