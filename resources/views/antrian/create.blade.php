@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h2 class="mb-4">📝 Daftar Antrian Baru</h2>
    <form action="{{ route('antrian.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold">Nama Pasien</label>
            <input type="text" name="nama_pasien" class="form-control @error('nama_pasien') is-invalid @enderror" value="{{ old('nama_pasien') }}" placeholder="Masukkan nama lengkap">
            @error('nama_pasien') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">No HP</label>
            <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Tanggal</label>
                <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal') }}">
                @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Jam</label>
                <input type="time" name="jam" class="form-control @error('jam') is-invalid @enderror" value="{{ old('jam') }}">
                @error('jam') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Keluhan</label>
            <textarea name="keluhan" class="form-control @error('keluhan') is-invalid @enderror" rows="3" placeholder="Ceritakan keluhan Anda...">{{ old('keluhan') }}</textarea>
            @error('keluhan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Status</label>
            <select name="status" class="form-select">
                <option value="menunggu">Menunggu</option>
                <option value="dipanggil">Dipanggil</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>
        <a href="{{ route('antrian.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection