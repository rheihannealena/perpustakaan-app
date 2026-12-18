@extends('layouts.adminlte')

@section('title', 'Tambah Buku')
@section('header', 'Tambah Buku Baru')

@section('content')
<div class="card">
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('buku.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="kd_buku">Kode Buku</label>
                <input type="text" name="kd_buku" id="kd_buku" class="form-control" value="{{ old('kd_buku') }}" placeholder="Contoh: B001" required>
            </div>
            <div class="form-group">
                <label for="judul_buku">Judul Buku</label>
                <input type="text" name="judul_buku" id="judul_buku" class="form-control" value="{{ old('judul_buku') }}" required>
            </div>
            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" value="{{ old('tahun_terbit') }}" min="1900" max="{{ date('Y') }}" required>
            </div>
            <div class="form-group">
                <label for="kd_kategori">Kategori</label>
                <select name="kd_kategori" id="kd_kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->kd_kategori }}" {{ old('kd_kategori') == $kategori->kd_kategori ? 'selected' : '' }}>
                            {{ $kategori->kd_kategori }} - {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection