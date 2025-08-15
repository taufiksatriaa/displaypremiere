@extends('layouts.app')

@section('title', 'Manajemen Ruang')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Manajemen Ruang</h1>
            <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Ruang
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Ruang</h5>
            </div>
            <div class="card-body">
                @if($rooms->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Ruang</th>
                                    <th>Lantai</th>
                                    <th>Gedung</th>
                                    <th>Status</th>
                                    <th>Jadwal Hari Ini</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rooms as $room)
                                <tr>
                                    <td>{{ $room->id }}</td>
                                    <td>
                                        <strong>{{ $room->name }}</strong>
                                        @if($room->description)
                                            <br><small class="text-muted">{{ Str::limit($room->description, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $room->floor ?? '-' }}</td>
                                    <td>{{ $room->building ?? '-' }}</td>
                                    <td>
                                        @if($room->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $room->todaySchedules()->count() }} jadwal</span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.rooms.show', $room) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus ruang ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center">
                        {{ $rooms->links() }}
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-door-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada ruang</h5>
                        <p class="text-muted">Silakan tambah ruang baru untuk memulai.</p>
                        <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Ruang Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection