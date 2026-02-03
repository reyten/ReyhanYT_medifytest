<table id="table" class="table table-striped table-bordered" style="width:100%">
    <thead class="table-light">
        <tr class="text-center">
            <th>Kode</th>
            <th>Nama</th>
            <th>Jenis</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Supplier</th>
            <th>View</th>
            <th>Foto</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $item)
        <tr class="align-middle text-center">

            {{-- Kode --}}
            <td>{{ $item->kode }}</td>

            {{-- Nama --}}
            <td>{{ $item->nama }}</td>

            {{-- Jenis --}}
            <td>{{ $item->jenis }}</td>

            {{-- Harga Beli --}}
            <td>Rp {{ number_format($item->harga_beli,0,',','.') }}</td>

            {{-- Harga Jual --}}
            <td>
                Rp {{ number_format($item->harga_beli + ($item->harga_beli * $item->laba / 100),0,',','.') }}
            </td>

            {{-- Supplier --}}
            <td>{{ $item->supplier }}</td>

            {{-- View --}}
            <td>
                <a href="{{ url('master-items/single/'.$item->kode) }}"
                   class="btn btn-sm btn-info">
                    View
                </a>
            </td>

            {{-- Foto --}}
            <td>
                @if(!empty($item->foto) && file_exists(public_path('storage/foto/'.$item->foto)))

                    <img src="{{ asset('storage/foto/'.$item->foto) }}"
                         alt="Foto {{ $item->nama }}"
                         width="60"
                         height="60"
                         class="img-thumbnail"
                         style="object-fit:cover;">

                @else

                    <span class="text-muted">Tidak ada</span>

                @endif
            </td>

        </tr>
        @endforeach
    </tbody>
</table>
