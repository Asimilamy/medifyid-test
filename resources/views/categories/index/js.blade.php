<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#table').DataTable({
            searching: false,
            order: [[0, 'asc']],
        });
        getData()
    });

    $('.btn-get-data').click(function() {
        getData()
    })

    $('.btn-clear-filter').click(function() {
        $('#filter-kode, #filter-nama').val('')
        getData()
    })

    // DataTables renders cell values as HTML, so user input has to be escaped.
    function escapeHtml(value) {
        return $('<div>').text(value).html()
    }

    function getData(){
        $('#loading-filter').show();
        var dataTableObj = $('#table').DataTable();
        dataTableObj.clear().draw();

        $.ajax({
            url: '{{ route("categories.search") }}',
            dataType: 'json',
            tryCount: 0,
            retryLimit: 3,
            data: { kode: $('#filter-kode').val(), nama: $('#filter-nama').val() },
            success: function(results) {
                var rows = results.data.map(function(category) {
                    var html = `<a href="{{ url('categories') }}/` + category.id + `" class="btn btn-primary">View</a>`

                    return [escapeHtml(category.kode), escapeHtml(category.nama), category.items_count, html]
                });

                dataTableObj.rows.add(rows).draw();
                $('#loading-filter').hide();
            },
            error: function() {
                this.tryCount++;
                if (this.tryCount <= this.retryLimit) {
                    $.ajax(this);
                    return;
                }
                alert('Terjadi kesalahan server, tidak dapat mengambil data')
                $('#loading-filter').hide();
            }
        })
    }
</script>
