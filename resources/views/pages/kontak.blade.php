@extends('layouts.app')

@section('content')
<div class="text-center mb-5">
    <h2 class="fw-bold">📞 Hubungi Kami</h2>
    <p class="text-muted">Kami siap membantu Anda 24 jam</p>
</div>

<div class="row g-4 justify-content-center">
    <div class="col-md-4">
        <div class="card text-center p-4 h-100">
            <div style="font-size:3rem">📍</div>
            <h5 class="fw-bold mt-3">Alamat</h5>
            <p class="text-muted">Jl. Kesehatan No. 123<br>Pangkalpinang, Bangka Belitung<br>Indonesia 33684</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4 h-100">
            <div style="font-size:3rem">📱</div>
            <h5 class="fw-bold mt-3">Telepon & WhatsApp</h5>
            <p class="text-muted mb-2">Telepon: (0717) 123-456</p>
            <p class="text-muted mb-3">WhatsApp: 0812-3456-7890</p>
            <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success btn-sm">
                <i class="bi bi-whatsapp me-1"></i>Chat WhatsApp
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4 h-100">
            <div style="font-size:3rem">🕐</div>
            <h5 class="fw-bold mt-3">Jam Operasional</h5>
            <p class="text-muted mb-1">Senin - Jumat: 08.00 - 20.00</p>
            <p class="text-muted mb-1">Sabtu: 08.00 - 17.00</p>
            <p class="text-muted mb-0">Minggu: 09.00 - 14.00</p>
        </div>
    </div>
</div>

<div class="card mt-4 p-4">
    <h5 class="fw-bold mb-4 text-center">📧 Kirim Pesan</h5>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="mb-3">
                <label class="form-label fw-bold">Nama</label>
                <input type="text" class="form-control" placeholder="Nama lengkap Anda">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" class="form-control" placeholder="email@anda.com">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Pesan</label>
                <textarea class="form-control" rows="4" placeholder="Tulis pesan Anda..."></textarea>
            </div>
            <button class="btn btn-primary w-100">
                <i class="bi bi-send me-2"></i>Kirim Pesan
            </button>
        </div>
    </div>
</div>
@endsection