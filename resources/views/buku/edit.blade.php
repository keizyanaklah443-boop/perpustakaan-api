@extends('layouts.app')
@section('title', 'Edit Data Buku')

@section('content')
<div class="card card-warning">
    <form action="{{ route('buku.update', $buku->kd_buku) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label>Kode Buku</label>
                <input type="text" class="form-control" value="{{ $buku->kd_buku }}" readonly>
            </div>
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul_buku" class="form-control" value="{{ old('judul_buku', $buku->judul_buku) }}" required>
            </div>
            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="form-control" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kd_kategori" class="form-control" required>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->kd_kategori }}" {{ $buku->kd_kategori == $kat->kd_kategori ? 'selected' : '' }}>
                            {{ $kat->kd_kategori }} - {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-warning">Update</button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection