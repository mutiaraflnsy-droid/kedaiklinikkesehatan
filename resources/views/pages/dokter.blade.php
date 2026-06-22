@extends('layouts.app')

@section('content')
<div class="text-center mb-5">
    <h2 class="fw-bold">👨‍⚕️ Dokter Kami</h2>
    <p class="text-muted">Tim dokter berpengalaman siap melayani kesehatan Anda</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center p-4 h-100">
            <div style="font-size:4rem">👨‍⚕️</div>
            <h5 class="fw-bold mt-3">dr. Ahmad Fauzi, Sp.U</h5>
            <span class="badge bg-primary mb-2">Dokter Umum</span>
            <p class="text-muted small">Berpengalaman 10 tahun dalam penanganan penyakit umum dan pemeriksaan kesehatan rutin.</p>
            <hr>
            <p class="mb-1"><i class="bi bi-clock me-2 text-primary"></i>Senin - Rabu</p>
            <p class="mb-0"><i class="bi bi-alarm me-2 text-primary"></i>08.00 - 14.00 WIB</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4 h-100">
            <div style="font-size:4rem">👩‍⚕️</div>
            <h5 class="fw-bold mt-3">dr. Siti Rahayu, Sp.A</h5>
            <span class="badge bg-success mb-2">Dokter Anak</span>
            <p class="text-muted small">Spesialis anak dengan pengalaman 8 tahun dalam penanganan kesehatan bayi dan anak-anak.</p>
            <hr>
            <p class="mb-1"><i class="bi bi-clock me-2 text-success"></i>Selasa - Kamis</p>
            <p class="mb-0"><i class="bi bi-alarm me-2 text-success"></i>09.00 - 15.00 WIB</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4 h-100">
            <div style="font-size:4rem">👨‍⚕️</div>
            <h5 class="fw-bold mt-3">dr. Budi Santoso, Sp.PD</h5>
            <span class="badge bg-warning text-dark mb-2">Dokter Penyakit Dalam</span>
            <p class="text-muted small">Spesialis penyakit dalam dengan keahlian menangani diabetes, hipertensi, dan penyakit kronis.</p>
            <hr>
            <p class="mb-1"><i class="bi bi-clock me-2 text-warning"></i>Kamis - Sabtu</p>
            <p class="mb-0"><i class="bi bi-alarm me-2 text-warning"></i>10.00 - 16.00 WIB</p>
        </div>
    </div>
</div>

<div class="text-center mt-5">
    <a href="{{ route('antrian.create') }}" class="btn btn-primary btn-lg px-5">
        <i class="bi bi-calendar-check me-2"></i>Buat Janji Sekarang
    </a>
</div>
@endsection