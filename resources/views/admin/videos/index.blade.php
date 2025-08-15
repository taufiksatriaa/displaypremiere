@extends('layouts.app')

@section('title', 'Manajemen Video')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Manajemen Video</h1>
            <a href="{{ route('admin.videos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Video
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
                <h5 class="mb-0">Daftar Video</h5>
            </div>
            <div class="card-body">
                @if($videos->count() > 0)
                    <div class="row">
                        @foreach($videos as $video)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100">
                                    <div class="position-relative">
                                        @if($video->thumbnail)
                                            <img src="{{ asset('storage/' . $video->thumbnail) }}" class="card-img-top" alt="{{ $video->title }}" style="height: 200px; object-fit: cover;">
                                        @elseif($video->file_path)
                                            <div class="card-img-top bg-dark d-flex align-items-center justify-content-center" style="height: 200px;">
                                                <i class="fas fa-play-circle fa-3x text-white opacity-75"></i>
                                            </div>
                                        @else
                                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                                <i class="fas fa-video fa-3x text-muted"></i>
                                            </div>
                                        @endif
                                        
                                        <!-- Status Badge -->
                                        <div class="position-absolute top-0 end-0 m-2">
                                            @if($video->is_active)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-danger">Tidak Aktif</span>
                                            @endif
                                        </div>
                                        
                                        <!-- Duration Badge -->
                                        @if($video->duration)
                                            <div class="position-absolute bottom-0 end-0 m-2">
                                                <span class="badge bg-dark">{{ $video->duration }} menit</span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title">{{ Str::limit($video->title, 50) }}</h6>
                                        
                                        @if($video->description)
                                            <p class="card-text text-muted small">{{ Str::limit($video->description, 100) }}</p>
                                        @endif
                                        
                                        <div class="mt-auto">
                                            @if($video->poli)
                                                <div class="mb-2">
                                                    <span class="badge bg-info">{{ $video->poli }}</span>
                                                </div>
                                            @endif
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    {{ $video->created_at->format('d/m/Y') }}
                                                </small>
                                                
                                                @if($video->file_path && file_exists(storage_path('app/public/' . $video->file_path)))
                                                    <small class="text-muted">
                                                        {{ number_format(filesize(storage_path('app/public/' . $video->file_path)) / 1024 / 1024, 1) }} MB
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="card-footer bg-transparent">
                                        <div class="btn-group w-100" role="group">
                                            <a href="{{ route('admin.videos.show', $video) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.videos.edit', $video) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus video ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $videos->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-video fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada video</h5>
                        <p class="text-muted">Klik tombol "Tambah Video" untuk menambahkan video baru.</p>
                        <a href="{{ route('admin.videos.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Video Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Video</h6>
                        <h3 class="mb-0">{{ $videos->total() }}</h3>
                    </div>
                    <i class="fas fa-video fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Video Aktif</h6>
                        <h3 class="mb-0">{{ $videos->where('is_active', true)->count() }}</h3>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Durasi</h6>
                        <h3 class="mb-0">{{ $videos->sum('duration') ?? 0 }} min</h3>
                    </div>
                    <i class="fas fa-clock fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Views</h6>
                        <h3 class="mb-0">{{ $videos->sum('views') ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-eye fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter and Search (Optional Enhancement) -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Filter Video</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.videos.index') }}">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="poli" class="form-label">Poli</label>
                            <select class="form-select" id="poli" name="poli">
                                <option value="">Semua Poli</option>
                                @foreach($videos->pluck('poli')->unique()->filter() as $poli)
                                    <option value="{{ $poli }}" {{ request('poli') == $poli ? 'selected' : '' }}>{{ $poli }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Semua Status</option>
                                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="search" class="form-label">Cari Video</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan judul...">
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection