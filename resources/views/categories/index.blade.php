@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h4>Daftar Kategori</h4>

        <a href="{{ route('categories.create') }}"
           class="btn btn-primary">
            + Tambah Kategori
        </a>
    </div>


    {{-- FILTER --}}
    <form method="GET" action="{{ route('categories.index') }}"
          class="row g-2 mb-3">

        <div class="col-md-4">
            <input type="text"
                   name="kode"
                   class="form-control"
                   placeholder="Filter Kode"
                   value="{{ request('kode') }}">
        </div>

        <div class="col-md-4">
            <input type="text"
                   name="nama"
                   class="form-control"
                   placeholder="Filter Nama"
                   value="{{ request('nama') }}">
        </div>

        <div class="col-md-4">
            <button class="btn btn-success">
                Filter
            </button>

            <a href="{{ route('categories.index') }}"
               class="btn btn-secondary">
                Reset
            </a>
        </div>

    </form>


    {{-- TABLE --}}
    <div class="card">
        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-light">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($data as $row)

                    <tr class="text-center">

                        <td>
                            {{ $loop->iteration + ($data->currentPage()-1)*$data->perPage() }}
                        </td>

                        <td>{{ $row->kode }}</td>
                        <td>{{ $row->nama }}</td>

                        <td>

                            <a href="{{ route('categories.show',$row->id) }}"
                               class="btn btn-info btn-sm">
                                View
                            </a>

                            <a href="{{ route('categories.edit',$row->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('categories.destroy',$row->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin hapus?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="4"
                            class="text-center text-muted">
                            Data belum ada
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>


            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $data->withQueryString()->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
