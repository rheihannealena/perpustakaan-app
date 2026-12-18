@extends('layouts.adminlte')

@section('title', 'Daftar Buku')
@section('header', 'Data Buku Perpustakaan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Buku</h3>
        <div class="card-tools">
            <a href="{{ route('buku.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Buku
            </a>
        </div>
    </div>
    <div class="card-body">
        <table id="tabel-buku" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Tahun Terbit</th>
                    <th>Kategori</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bukus as $buku)
                <tr>
                    <td>{{ $buku->kd_buku }}</td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->tahun_terbit }}</td>
                    <td>{{ $buku->kategori->nama_kategori ?? '-' }}</td>
                    <td>
                        <a href="{{ route('buku.edit', $buku->kd_buku) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('buku.destroy', $buku->kd_buku) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tabel-buku').DataTable({
            responsive: true,
            autoWidth: false
        });
    });
</script>
@endpush