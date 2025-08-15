@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Dashboard Admin</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $doctorsCount }}</h4>
                        <p class="mb-0">Total Dokter</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-md fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.doctors.index') }}" class="text-white text-decoration-none">
                    <small>Lihat Detail <i class="fas fa-arrow-right"></i></small>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $schedulesCount }}</h4>
                        <p class="mb-0">Total Jadwal</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.schedules.index') }}" class="text-white text-decoration-none">
                    <small>Lihat Detail <i class="fas fa-arrow-right"></i></small>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $videosCount }}</h4>
                        <p class="mb-0">Total Video</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-video fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.videos.index') }}" class="text-white text-decoration-none">
                    <small>Lihat Detail <i class="fas fa-arrow-right"></i></small>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $todaySchedulesCount }}</h4>
                        <p class="mb-0">Jadwal Hari Ini</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('display.index') }}" target="_blank" class="text-white text-decoration-none">
                    <small>Lihat Display <i class="fas fa-external-link-alt"></i></small>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Jadwal Hari Ini</h5>
            </div>
            <div class="card-body">
                @if($todaySchedules->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Dokter</th>
                                    <th>Poli</th>
                                    <th>Waktu</th>
                                    <th>Ruang</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todaySchedules as $schedule)
                                <tr>
                                    <td>{{ $schedule->doctor->name }}</td>
                                    <td>{{ ucfirst($schedule->doctor->poli) }}</td>
                                    <td>{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                                    <td>{{ $schedule->room }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Tidak ada jadwal untuk hari ini.</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Video Aktif</h5>
            </div>
            <div class="card-body">
                @if($activeVideos->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Poli</th>
                                    <th>Durasi</th>
                                    <th>Urutan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activeVideos as $video)
                                <tr>
                                    <td>{{ $video->title }}</td>
                                    <td>{{ $video->poli ? ucfirst($video->poli) : 'Semua' }}</td>
                                    <td>{{ $video->duration }}s</td>
                                    <td>{{ $video->order }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Tidak ada video aktif.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary btn-block w-100 mb-2">
                            <i class="fas fa-plus"></i> Tambah Dokter
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.schedules.create') }}" class="btn btn-success btn-block w-100 mb-2">
                            <i class="fas fa-plus"></i> Tambah Jadwal
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.videos.create') }}" class="btn btn-info btn-block w-100 mb-2">
                            <i class="fas fa-plus"></i> Tambah Video
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('display.index') }}" target="_blank" class="btn btn-warning btn-block w-100 mb-2">
                            <i class="fas fa-tv"></i> Lihat Display
                        </a>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <a href="{{ route('excel.import.form') }}" class="btn btn-secondary btn-block w-100 mb-2">
                            <i class="fas fa-file-excel"></i> Import Data Excel
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('excel.template') }}" class="btn btn-outline-secondary btn-block w-100 mb-2">
                            <i class="fas fa-download"></i> Download Template
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection