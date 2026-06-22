@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h2 class="mb-4">✏️ Edit Antrian</h2>
    <form action="{{ route('antrian.update', $antrian) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-bold">Nama Pasien</label>
            <input type="text" name="nama_pasien" class="form-control @error('nama_pasien') is-invalid @enderror" value="{{ old('nama_pasien', $antrian->nama_pasien) }}">
            @error('nama_pasien') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">No HP</label>
            <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $antrian->no_hp) }}">
            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $antrian->tanggal) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Jam</label>
                <input type="time" name="jam" class="form-control" value="{{ old('jam', $antrian->jam) }}">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Keluhan</label>
            <textarea name="keluhan" class="form-control" rows="3">{{ old('keluhan', $antrian->keluhan) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Status</label>
            <select name="status" class="form-select">
                <option value="menunggu" {{ $antrian->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="dipanggil" {{ $antrian->status == 'dipanggil' ? 'selected' : '' }}>Dipanggil</option>
                <option value="selesai" {{ $antrian->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
        <a href="{{ route('antrian.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection