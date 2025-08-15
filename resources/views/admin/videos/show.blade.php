@extends('layouts.app')

@section('title', 'Detail Video')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Detail Video</h1>
            <div>
                <a href="{{ route('admin.videos.edit', $video) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Video Player</h5>
            </div>
            <div class="card-body">
                @if($video->video_path)
                    <div class="ratio ratio-16x9">
                        <video controls class="w-100">
                            <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                            Browser Anda tidak mendukung tag video.
                        </video>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-video fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Video tidak tersedia</p>
                    </div>
                @endif
            </div>
        </div>
        
        @if($video->description)
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Deskripsi</h5>
            </div>
            <div class="card-body">
                <p>{{ $video->description }}</p>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Video</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>ID:</strong></td>
                        <td>{{ $video->id }}</td>
                    </tr>
                    <tr>
                        <td><strong>Judul:</strong></td>
                        <td>{{ $video->title }}</td>
                    </tr>
                    <tr>
                        <td><strong>Kategori:</strong></td>
                        <td>{{ $video->category ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Durasi:</strong></td>
                        <td>{{ $video->duration ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            @if($video->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Ukuran File:</strong></td>
                        <td>
                            @if($video->video_path && file_exists(storage_path('app/public/' . $video->video_path)))
                                {{ number_format(filesize(storage_path('app/public/' . $video->video_path)) / 1024 / 1024, 2) }} MB
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        @if($video->thumbnail)
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Thumbnail</h5>
            </div>
            <div class="card-body text-center">
                <img src="{{ asset('storage/' . $video->thumbnail) }}" alt="{{ $video->title }}" class="img-fluid rounded" style="max-height: 200px;">
            </div>
        </div>
        @endif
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
                                <td>{{ $video->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Diupdate:</strong></td>
                                <td>{{ $video->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Format:</strong></td>
                                <td>
                                    @if($video->video_path)
                                        {{ strtoupper(pathinfo($video->video_path, PATHINFO_EXTENSION)) }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Views:</strong></td>
                                <td>{{ $video->views ?? 0 }}</td>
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
                    <a href="{{ route('admin.videos.edit', $video) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Video
                    </a>
                    <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus video ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Hapus Video
                        </button>
                    </form>
                    @if($video->video_path)
                    <a href="{{ asset('storage/' . $video->video_path) }}" class="btn btn-info" download>
                        <i class="fas fa-download"></i> Download Video
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection