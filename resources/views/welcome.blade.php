@extends('layouts.app')

@section('content')

<!-- Hero -->
<div class="text-center py-5 rounded-3 mb-4" style="background: linear-gradient(135deg, #0d6efd, #0a58ca); color:white;">
    <div style="font-size:5rem">🏥</div>
    <h1 class="fw-bold">Selamat Datang di Klinik Sehat</h1>
    <p class="fs-5 opacity-75">Layanan kesehatan terpercaya untuk Anda dan keluarga</p>
    <a href="{{ route('antrian.create') }}" class="btn btn-warning btn-lg px-5 me-2">
        <i class="bi bi-plus-circle me-2"></i>Daftar Antrian
    </a>
    <a href="{{ route('antrian.index') }}" class="btn btn-outline-light btn-lg px-5">
        <i class="bi bi-list-ul me-2"></i>Cek Antrian
    </a>
</div>

<!-- Fitur -->
<h4 class="fw-bold text-center mb-4">Kenapa Pilih Kami?</h4>
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card text-center p-4 h-100">
            <div style="font-size:3rem">⚡</div>
            <h5 class="fw-bold mt-2">Antrian Online</h5>
            <p class="text-muted">Daftar dari rumah, tidak perlu mengantri lama di klinik.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4 h-100">
            <div style="font-size:3rem">👨‍⚕️</div>
            <h5 class="fw-bold mt-2">Dokter Berpengalaman</h5>
            <p class="text-muted">Tim dokter kami siap memberikan pelayanan terbaik.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4 h-100">
            <div style="font-size:3rem">🕐</div>
            <h5 class="fw-bold mt-2">Jadwal Fleksibel</h5>
            <p class="text-muted">Pilih jadwal kunjungan sesuai waktu Anda.</p>
        </div>
    </div>
</div>

<!-- CTA -->
<div class="text-center py-4 rounded-3" style="background: linear-gradient(135deg, #0d6efd, #0a58ca); color:white;">
    <h4 class="fw-bold">Siap Periksa Kesehatan Anda?</h4>
    <p class="opacity-75">Daftar antrian sekarang dan dapatkan pelayanan terbaik!</p>
    <a href="{{ route('antrian.create') }}" class="btn btn-warning btn-lg px-5">
        <i class="bi bi-calendar-check me-2"></i>Daftar Sekarang
    </a>
</div>

@endsection