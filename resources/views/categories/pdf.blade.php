<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Kategori {{ $category->kode }}</title>
    <style>
        @page { margin: 30px 30px 60px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 16px; margin: 0 0 12px; }
        table { width: 100%; border-collapse: collapse; }
        .info { width: auto; margin-bottom: 14px; }
        .info td { padding: 2px 6px 2px 0; }
        .items th, .items td { border: 1px solid #999; padding: 5px; vertical-align: top; word-wrap: break-word; }
        .items th { background: #eee; text-align: left; }
        .items tr { page-break-inside: avoid; }
        .items .number { text-align: right; white-space: nowrap; }
        .items .empty { text-align: center; }
        /* A fixed element is repeated by dompdf on every page. */
        footer { position: fixed; bottom: -40px; left: 0; right: 0; border-top: 1px solid #999; padding-top: 6px; font-size: 9px; }
        footer .page { float: right; }
        footer .page:after { content: "Halaman " counter(page); }
    </style>
</head>

<body>
    <footer>
        Dicetak pada: {{ $printedAt->format('d/m/Y H:i:s') }} WIB
        <span class="page"></span>
    </footer>

    <h1>Data Kategori</h1>

    <table class="info">
        <tr>
            <td><strong>Nama Kategori</strong></td>
            <td>:</td>
            <td>{{ $category->nama }}</td>
        </tr>
        <tr>
            <td><strong>Kode Kategori</strong></td>
            <td>:</td>
            <td>{{ $category->kode }}</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Supplier</th>
                <th>Harga Beli</th>
                <th>Laba</th>
                <th>Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @forelse($category->items as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->jenis }}</td>
                <td>{{ $item->supplier }}</td>
                <td class="number">{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                <td class="number">{{ $item->laba }}%</td>
                <td class="number">{{ number_format($item->harga_beli + $item->harga_beli * $item->laba / 100, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty">Belum ada item.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
