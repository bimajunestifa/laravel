@extends('layout.template')

@section('konten')
<div class="my-3 p-3 bg-body rounded shadow-sm">

    <!-- Form Pencarian -->
    <div class="pb-3">
        <form class="d-flex" action="{{ url('mahasiswa') }}" method="get">
            <input class="form-control me-1" 
                   type="search" 
                   name="katakunci" 
                   value="{{ Request::get('katakunci') }}" 
                   placeholder="Masukkan kata kunci" 
                   aria-label="Search">
            <button class="btn btn-secondary" type="submit">Cari</button>
        </form>
    </div>
    
    <!-- Tombol Tambah Data -->
    <div class="pb-3">
        <a href="{{ url('mahasiswa/create') }}" class="btn btn-primary">
            + Tambah Data
        </a>
    </div>

    <!-- Tabel Data Mahasiswa -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th class="col-md-1">No</th>
                <th class="col-md-3">NIM</th>
                <th class="col-md-4">Nama</th>
                <th class="col-md-2">Jurusan</th>
                <th class="col-md-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nim }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jurusan }}</td>
                    <td>
                        <!-- Tombol Edit -->
                        <a href="{{ url('mahasiswa/'.$item->nim.'/edit') }}" 
                           class="btn btn-warning btn-sm">
                           Edit
                        </a>

                        <!-- Tombol Delete -->
                        <form onsubmit="return " 
                              action="{{ route('mahasiswa.destroy', $item->nim) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item {{$item->nama }}?');">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Pagination -->
    {{ $data->withQueryString()->links() }}
</div>
@endsection
