<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid black;
            padding: 6px;
        }

        th {
            background: #eee;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
        }
    </style>

</head>
<body>

    <h3>Detail Kategori</h3>

    <p><b>Kode :</b> {{ $category->kode }}</p>
    <p><b>Nama :</b> {{ $category->nama }}</p>


    <h4>Daftar Items</h4>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Item</th>
                <th>Harga</th>
            </tr>
        </thead>

        <tbody>
        @foreach($category->items as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ number_format($item->harga_beli) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>


    <div class="footer">
        Dicetak: {{ date('d-m-Y H:i:s') }}
    </div>

</body>
</html>
