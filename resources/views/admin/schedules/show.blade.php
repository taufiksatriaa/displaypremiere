@extends('layouts.app')

@section('title', 'Detail Jadwal')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Detail Jadwal</h1>
            <div>
                <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Jadwal</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>ID:</strong></td>
                        <td>{{ $schedule->id }}</td>
                    </tr>
                    <tr>
                        <td><strong>Hari:</strong></td>
                        <td>{{ $schedule->day }}</td>
                    </tr>
                    <tr>
                        <td><strong>Waktu Mulai:</strong></td>
                        <td>{{ $schedule->start_time }}</td>
                    </tr>
                    <tr>
                        <td><strong>Waktu Selesai:</strong></td>
                        <td>{{ $schedule->end_time }}</td>
                    </tr>
                    <tr>
                        <td><strong>Ruang:</strong></td>
                        <td>{{ $schedule->room ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Catatan:</strong></td>
                        <td>{{ $schedule->notes ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            @if($schedule->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Dokter</h5>
            </div>
            <div class="card-body text-center">
                @if($schedule->doctor->photo)
                    <img src="{{ asset('storage/' . $schedule->doctor->photo) }}" alt="{{ $schedule->doctor->name }}" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                @else
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3 mx-auto" style="width: 150px; height: 150px;">
                        <i class="fas fa-user-md fa-3x text-muted"></i>
                    </div>
                @endif
                <h5>{{ $schedule->doctor->name }}</h5>
                <p class="text-muted">{{ $schedule->doctor->specialization }}</p>
                <span class="badge bg-info">{{ ucfirst($schedule->doctor->poli) }}</span>
                @if($schedule->doctor->is_active)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-danger">Tidak Aktif</span>
                @endif
                <div class="mt-3">
                    <a href="{{ route('admin.doctors.show', $schedule->doctor) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-eye"></i> Lihat Detail Dokter
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Tambahan</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Dibuat:</strong></td>
                                <td>{{ $schedule->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Diupdate:</strong></td>
                                <td>{{ $schedule->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Durasi:</strong></td>
                                <td>
                                    @php
                                        $start = \Carbon\Carbon::parse($schedule->start_time);
                                        $end = \Carbon\Carbon::parse($schedule->end_time);
                                        $duration = $start->diffInMinutes($end);
                                    @endphp
                                    {{ $duration }} menit
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Aksi</h5>
            </div>
            <div class="card-body">
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Jadwal
                    </a>
                    <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Hapus Jadwal
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection