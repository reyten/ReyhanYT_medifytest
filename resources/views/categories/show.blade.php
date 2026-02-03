@extends('layouts.app')

@section('content')
<div class="container">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4>Detail Kategori</h4>

        <a href="{{ route('categories.index') }}"
           class="btn btn-secondary">
            ← Kembali
        </a>

    </div>


    {{-- CARD DETAIL --}}
    <div class="card mb-4">

        <div class="card-body">

            <table class="table table-borderless mb-0">

                <tr>
                    <th width="150">Kode</th>
                    <td>:</td>
                    <td>{{ $category->kode }}</td>
                </tr>

                <tr>
                    <th>Nama</th>
                    <td>:</td>
                    <td>{{ $category->nama }}</td>
                </tr>

                <tr>
                    <th>Dibuat</th>
                    <td>:</td>
                    <td>{{ $category->created_at->format('d M Y') }}</td>
                </tr>

                <tr>
                    <th>Update</th>
                    <td>:</td>
                    <td>{{ $category->updated_at->format('d M Y') }}</td>
                </tr>

            </table>

        </div>
    </div>


    {{-- LIST ITEM --}}
    <div class="card">

        <div class="card-header">
            <strong>Daftar Item dalam Kategori Ini</strong>
        </div>

        <div class="card-body">

            @if($category->masterItems->count() > 0)

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-light">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Harga Beli</th>
                            <th>Supplier</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($category->masterItems as $item)

                        <tr class="text-center">

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->kode }}</td>

                            <td>{{ $item->nama }}</td>

                            <td>{{ $item->jenis }}</td>

                            <td>
                                Rp {{ number_format($item->harga_beli,0,',','.') }}
                            </td>

                            <td>{{ $item->supplier }}</td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            @else

                <div class="alert alert-warning text-center mb-0">
                    Belum ada item pada kategori ini.
                </div>

            @endif

        </div>
    </div>

</div>
@endsection
<a href="{{ route('categories.pdf',$category->id) }}"
   class="btn btn-danger mb-3"
   target="_blank">

   Download PDF
</a>
