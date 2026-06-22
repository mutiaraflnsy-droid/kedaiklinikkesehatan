@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h2 class="mb-4">🔍 Detail Antrian</h2>
    <table class="table table-bordered">
        <tr><th width="200">Nama Pasien</th><td>{{ $antrian->nama_pasien }}</td></tr>
        <tr><th>No HP</th><td>{{ $antrian->no_hp }}</td></tr>
        <tr><th>Tanggal</th><td>{{ \Carbon\Carbon::parse($antrian->tanggal)->format('d/m/Y') }}</td></tr>
        <tr><th>Jam</th><td>{{ $antrian->jam }}</td></tr>
        <tr><th>Keluhan</th><td>{{ $antrian->keluhan }}</td></tr>
        <tr>
            <th>Status</th>
            <td>
                @if($antrian->status == 'menunggu')
                    <span class="badge bg-warning text-dark">Menunggu</span>
                @elseif($antrian->status == 'dipanggil')
                    <span class="badge bg-info">Dipanggil</span>
                @else
                    <span class="badge bg-success">Selesai</span>
                @endif
            </td>
        </tr>
    </table>
    <div class="mt-3">
        <a href="{{ route('antrian.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('antrian.edit', $antrian) }}" class="btn btn-warning">Edit</a>
    </div>
</div>
@endsection