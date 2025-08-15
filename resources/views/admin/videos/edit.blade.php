@extends('layouts.app')

@section('title', 'Edit Video')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Edit Video</h1>
            <div>
                <a href="{{ route('admin.videos.show', $video) }}" class="btn btn-info me-2">
                    <i class="fas fa-eye"></i> Lihat Detail
                </a>
                <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <h6>Terjadi kesalahan:</h6>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Form Edit Video</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.videos.update', $video) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Title -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Video <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title', $video->title) }}" 
                                       placeholder="Masukkan judul video" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="4" 
                                          placeholder="Masukkan deskripsi video (opsional)">{{ old('description', $video->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Poli -->
                            <div class="mb-3">
                                <label for="poli" class="form-label">Poli/Spesialisasi</label>
                                <select class="form-select @error('poli') is-invalid @enderror" id="poli" name="poli">
                                    <option value="">Pilih Poli (Opsional)</option>
                                    <option value="Umum" {{ old('poli', $video->poli) == 'Umum' ? 'selected' : '' }}>Umum</option>
                                    <option value="Anak" {{ old('poli', $video->poli) == 'Anak' ? 'selected' : '' }}>Anak</option>
                                    <option value="Kandungan" {{ old('poli', $video->poli) == 'Kandungan' ? 'selected' : '' }}>Kandungan</option>
                                    <option value="Bedah" {{ old('poli', $video->poli) == 'Bedah' ? 'selected' : '' }}>Bedah</option>
                                    <option value="Mata" {{ old('poli', $video->poli) == 'Mata' ? 'selected' : '' }}>Mata</option>
                                    <option value="THT" {{ old('poli', $video->poli) == 'THT' ? 'selected' : '' }}>THT</option>
                                    <option value="Kulit" {{ old('poli', $video->poli) == 'Kulit' ? 'selected' : '' }}>Kulit</option>
                                    <option value="Jantung" {{ old('poli', $video->poli) == 'Jantung' ? 'selected' : '' }}>Jantung</option>
                                    <option value="Paru" {{ old('poli', $video->poli) == 'Paru' ? 'selected' : '' }}>Paru</option>
                                    <option value="Saraf" {{ old('poli', $video->poli) == 'Saraf' ? 'selected' : '' }}>Saraf</option>
                                    <option value="Gigi" {{ old('poli', $video->poli) == 'Gigi' ? 'selected' : '' }}>Gigi</option>
                                    <option value="Psikiatri" {{ old('poli', $video->poli) == 'Psikiatri' ? 'selected' : '' }}>Psikiatri</option>
                                </select>
                                @error('poli')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Duration -->
                            <div class="mb-3">
                                <label for="duration" class="form-label">Durasi (menit)</label>
                                <input type="number" class="form-control @error('duration') is-invalid @enderror" 
                                       id="duration" name="duration" value="{{ old('duration', $video->duration) }}" 
                                       placeholder="Contoh: 15" min="1" max="999">
                                @error('duration')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Durasi video dalam menit (opsional)</div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <!-- Current Video Info -->
                            @if($video->file_path)
                                <div class="mb-3">
                                    <label class="form-label">Video Saat Ini</label>
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-video fa-3x text-primary mb-2"></i>
                                            <p class="mb-1"><strong>{{ basename($video->file_path) }}</strong></p>
                                            @if(file_exists(storage_path('app/public/' . $video->file_path)))
                                                <small class="text-muted">
                                                    {{ number_format(filesize(storage_path('app/public/' . $video->file_path)) / 1024 / 1024, 1) }} MB
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Video File -->
                            <div class="mb-3">
                                <label for="video_file" class="form-label">Ganti File Video</label>
                                <input type="file" class="form-control @error('video_file') is-invalid @enderror" 
                                       id="video_file" name="video_file" accept="video/*">
                                @error('video_file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Format yang didukung: MP4, AVI, MOV, WMV<br>
                                    Maksimal ukuran: 1GB<br>
                                    <small class="text-warning">Kosongkan jika tidak ingin mengganti video</small>
                                </div>
                                
                                <!-- Progress Bar untuk Upload -->
                                <div id="upload-progress" class="mt-3" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-muted">Mengupload video...</small>
                                        <small id="upload-percentage" class="text-primary fw-bold">0%</small>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div id="upload-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" 
                                             role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small id="upload-speed" class="text-muted"></small>
                                        <small id="upload-time" class="text-muted"></small>
                                    </div>
                                </div>
                                
                                <!-- File Info -->
                                <div id="file-info" class="mt-2" style="display: none;">
                                    <small class="text-info">
                                        <i class="fas fa-info-circle"></i> 
                                        <span id="file-name"></span> - 
                                        <span id="file-size"></span>
                                    </small>
                                </div>
                            </div>
                            
                            <!-- Current Thumbnail -->
                            @if($video->thumbnail)
                                <div class="mb-3">
                                    <label class="form-label">Thumbnail Saat Ini</label>
                                    <div class="card">
                                        <img src="{{ asset('storage/' . $video->thumbnail) }}" class="card-img-top" alt="Current thumbnail" style="height: 150px; object-fit: cover;">
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Thumbnail -->
                            <div class="mb-3">
                                <label for="thumbnail" class="form-label">{{ $video->thumbnail ? 'Ganti Thumbnail' : 'Thumbnail' }}</label>
                                <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" 
                                       id="thumbnail" name="thumbnail" accept="image/*">
                                @error('thumbnail')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Format: JPG, PNG, GIF<br>
                                    Maksimal: 5MB<br>
                                    @if($video->thumbnail)
                                        <small class="text-warning">Kosongkan jika tidak ingin mengganti thumbnail</small>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Preview Area -->
                            <div class="mb-3">
                                <label class="form-label">Preview Thumbnail Baru</label>
                                <div id="thumbnail-preview" class="border rounded p-3 text-center" style="min-height: 150px; display: none;">
                                    <img id="preview-image" src="" alt="Preview" class="img-fluid" style="max-height: 140px;">
                                </div>
                                <div id="no-preview" class="border rounded p-3 text-center text-muted" style="min-height: 150px; display: flex; align-items: center; justify-content: center;">
                                    <div>
                                        <i class="fas fa-image fa-2x mb-2"></i><br>
                                        <small>Preview thumbnail baru akan muncul di sini</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Status -->
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                           {{ old('is_active', $video->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Video Aktif
                                    </label>
                                </div>
                                <div class="form-text">Video aktif akan ditampilkan di aplikasi</div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Video
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Video Info Card -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Video</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Dibuat:</strong></td>
                                <td>{{ $video->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Diupdate:</strong></td>
                                <td>{{ $video->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @if($video->views)
                                <tr>
                                    <td><strong>Total Views:</strong></td>
                                    <td>{{ number_format($video->views) }}</td>
                                </tr>
                            @endif
                        </table>
                    </div>
                    <div class="col-md-6">
                        @if($video->file_path && file_exists(storage_path('app/public/' . $video->file_path)))
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Ukuran File:</strong></td>
                                    <td>{{ number_format(filesize(storage_path('app/public/' . $video->file_path)) / 1024 / 1024, 1) }} MB</td>
                                </tr>
                                <tr>
                                    <td><strong>Format:</strong></td>
                                    <td>{{ strtoupper(pathinfo($video->file_path, PATHINFO_EXTENSION)) }}</td>
                                </tr>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Preview thumbnail
document.getElementById('thumbnail').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const previewContainer = document.getElementById('thumbnail-preview');
    const noPreview = document.getElementById('no-preview');
    const previewImage = document.getElementById('preview-image');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewContainer.style.display = 'block';
            noPreview.style.display = 'none';
        };
        reader.readAsDataURL(file);
    } else {
        previewContainer.style.display = 'none';
        noPreview.style.display = 'flex';
    }
});

// File size validation
document.getElementById('video_file').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const maxSize = 1024 * 1024 * 1024; // 1GB
        if (file.size > maxSize) {
            alert('Ukuran file video terlalu besar. Maksimal 1GB.');
            this.value = '';
        }
    }
});

document.getElementById('thumbnail').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const maxSize = 5 * 1024 * 1024; // 5MB
        if (file.size > maxSize) {
            alert('Ukuran file thumbnail terlalu besar. Maksimal 5MB.');
            this.value = '';
            document.getElementById('thumbnail-preview').style.display = 'none';
            document.getElementById('no-preview').style.display = 'flex';
        }
    }
});
</script>
@endpush