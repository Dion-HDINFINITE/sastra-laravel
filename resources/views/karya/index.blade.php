@extends('layouts.app')

@section('content')
<h2 class="text-center mb-4">Manajemen Karya Sastra</h2>

<div class="card p-4 mb-4">
    <h5>Tambah Karya Baru</h5>
    <form action="{{ route('karya.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><input type="text" name="judul" class="form-control" placeholder="Judul" required></div>
            <div class="col-md-6"><input type="text" name="pengarang" class="form-control" placeholder="Pengarang"></div>
            <div class="col-md-4"><input type="number" name="tahun_terbit" class="form-control" placeholder="Tahun"></div>
            <div class="col-md-4"><input type="text" name="kategori" class="form-control" placeholder="Kategori"></div>
            <div class="col-md-12"><textarea name="ringkasan" class="form-control" placeholder="Ringkasan"></textarea></div>
        </div>
        <button class="btn btn-success mt-3">Tambah</button>
    </form>
</div>

<table class="table table-hover bg-white rounded shadow-sm">
    <thead class="table-dark">
        <tr><th>Judul</th><th>Pengarang</th><th>Tahun</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($works as $work)
        <tr>
            <td>{{ $work->judul }}</td>
            <td>{{ $work->pengarang }}</td>
            <td>{{ $work->tahun_terbit }}</td>
            <td>
                <form action="{{ route('karya.destroy', $work->id) }}" method="POST" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection