@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>📋 Daftar Antrian</h2>
    <a href="{{ route('antrian.create') }}" class="btn btn-primary">+ Daftar Antrian</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Nama Pasien</th>
                    <th>No HP</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($antrians as $antrian)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $antrian->nama_pasien }}</td>
                    <td>{{ $antrian->no_hp }}</td>
                    <td>{{ \Carbon\Carbon::parse($antrian->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $antrian->jam }}</td>
                    <td>{{ Str::limit($antrian->keluhan, 30) }}</td>
                    <td>
                        @if($antrian->status == 'menunggu')
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        @elseif($antrian->status == 'dipanggil')
                            <span class="badge bg-info">Dipanggil</span>
                        @else
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('antrian.show', $antrian) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('antrian.edit', $antrian) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('antrian.destroy', $antrian) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus antrian ini?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Belum ada antrian hari ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $antrians->links() }}
    </div>
</div>
@endsection