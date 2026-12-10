@extends('layouts.app')
@section('title', 'Tambah Buku Baru')

@section('content')
<div class="card card-primary">
    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label>Kode Buku</label>
                <input type="text" name="kd_buku" class="form-control @error('kd_buku') is-invalid @enderror" value="{{ old('kd_buku') }}" placeholder="Contoh: B01" required>
                @error('kd_buku') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul_buku" class="form-control @error('judul_buku') is-invalid @enderror" value="{{ old('judul_buku') }}" placeholder="Masukkan judul buku" required>
                @error('judul_buku') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="form-control @error('tahun_terbit') is-invalid @enderror" value="{{ old('tahun_terbit') }}" placeholder="Contoh: 2024" required>
                @error('tahun_terbit') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kd_kategori" class="form-control @error('kd_kategori') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->kd_kategori }}" {{ old('kd_kategori') == $kat->kd_kategori ? 'selected' : '' }}>
                            {{ $kat->kd_kategori }} - {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kd_kategori') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection