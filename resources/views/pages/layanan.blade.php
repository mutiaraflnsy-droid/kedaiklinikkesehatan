@extends('layouts.app')

@section('content')
<div class="text-center mb-5">
    <h2 class="fw-bold">🏥 Layanan Kami</h2>
    <p class="text-muted">Berbagai layanan kesehatan tersedia untuk Anda</p>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <div class="d-flex align-items-center mb-3">
                <div style="font-size:2.5rem" class="me-3">🩺</div>
                <div>
                    <h5 class="fw-bold mb-0">Pemeriksaan Umum</h5>
                    <span class="badge bg-primary">Tersedia</span>
                </div>
            </div>
            <p class="text-muted">Pemeriksaan kesehatan umum meliputi tekanan darah, gula darah, dan konsultasi dokter umum.</p>
            <p class="mb-0 fw-bold text-primary">Rp 50.000 / kunjungan</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <div class="d-flex align-items-center mb-3">
                <div style="font-size:2.5rem" class="me-3">👶</div>
                <div>
                    <h5 class="fw-bold mb-0">Kesehatan Anak</h5>
                    <span class="badge bg-success">Tersedia</span>
                </div>
            </div>
            <p class="text-muted">Layanan imunisasi, tumbuh kembang anak, dan konsultasi kesehatan bayi dan anak.</p>
            <p class="mb-0 fw-bold text-success">Rp 75.000 / kunjungan</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <div class="d-flex align-items-center mb-3">
                <div style="font-size:2.5rem" class="me-3">💉</div>
                <div>
                    <h5 class="fw-bold mb-0">Laboratorium</h5>
                    <span class="badge bg-warning text-dark">Tersedia</span>
                </div>
            </div>
            <p class="text-muted">Pemeriksaan darah lengkap, urine, kolesterol, asam urat, dan berbagai tes laboratorium lainnya.</p>
            <p class="mb-0 fw-bold text-warning">Mulai Rp 80.000</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <div class="d-flex align-items-center mb-3">
                <div style="font-size:2.5rem" class="me-3">💊</div>
                <div>
                    <h5 class="fw-bold mb-0">Apotek</h5>
                    <span class="badge bg-danger">Tersedia</span>
                </div>
            </div>
            <p class="text-muted">Tersedia berbagai obat resep dan obat bebas dengan harga terjangkau langsung di klinik.</p>
            <p class="mb-0 fw-bold text-danger">Harga Terjangkau</p>
        </div>
    </div>
</div>

<div class="text-center mt-5">
    <a href="{{ route('antrian.create') }}" class="btn btn-primary btn-lg px-5">
        <i class="bi bi-calendar-check me-2"></i>Daftar Sekarang
    </a>
</div>
@endsection